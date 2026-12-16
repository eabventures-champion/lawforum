<?php

namespace App\Http\Controllers\Admin;

use App\GuestAccessClick;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuestClickMonitorController extends Controller
{
    /**
     * Display the Guest Access Clicks analytics dashboard and filterable log.
     */
    public function index(Request $request)
    {
        $totalClicks = GuestAccessClick::count();
        $uniqueVisitors = GuestAccessClick::whereNotNull('ip_address')
            ->distinct('ip_address')
            ->count('ip_address');

        $todayClicks = GuestAccessClick::whereDate('created_at', Carbon::today())->count();
        $todayUniqueVisitors = GuestAccessClick::whereDate('created_at', Carbon::today())
            ->whereNotNull('ip_address')
            ->distinct('ip_address')
            ->count('ip_address');

        $last7DaysClicks = GuestAccessClick::where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())->count();
        $last30DaysClicks = GuestAccessClick::where('created_at', '>=', Carbon::now()->subDays(29)->startOfDay())->count();

        // 14-day daily trend (including zero-click days)
        $startDate = Carbon::today()->subDays(13);
        $rawDaily = GuestAccessClick::select(
            DB::raw('DATE(created_at) as click_date'),
            DB::raw('COUNT(*) as total'),
            DB::raw('COUNT(DISTINCT ip_address) as unique_ips')
        )
            ->where('created_at', '>=', $startDate->copy()->startOfDay())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get()
            ->keyBy('click_date');

        $dailyTrend = [];
        $maxDailyCount = 0;
        for ($i = 0; $i < 14; $i++) {
            $day = $startDate->copy()->addDays($i);
            $dateKey = $day->format('Y-m-d');
            $row = $rawDaily->get($dateKey);
            $count = $row ? (int) $row->total : 0;
            $uniqueIps = $row ? (int) $row->unique_ips : 0;

            if ($count > $maxDailyCount) {
                $maxDailyCount = $count;
            }

            $dailyTrend[] = [
                'date'       => $dateKey,
                'label'      => $day->format('M d'),
                'count'      => $count,
                'unique_ips' => $uniqueIps,
            ];
        }

        $dailyDenominator = max(1, $maxDailyCount);
        foreach ($dailyTrend as &$item) {
            $item['percent'] = $item['count'] > 0
                ? max(8, (int) round(($item['count'] / $dailyDenominator) * 100))
                : 0;
        }
        unset($item);

        // Source breakdown
        $rawSources = GuestAccessClick::select('source', DB::raw('COUNT(*) as total'))
            ->groupBy('source')
            ->orderByDesc('total')
            ->get();

        $sourceBreakdown = $rawSources->map(function ($row) use ($totalClicks) {
            $count = (int) $row->total;
            return [
                'source'  => $row->source,
                'label'   => GuestAccessClick::labelForSource($row->source),
                'count'   => $count,
                'percent' => $totalClicks > 0 ? round(($count / $totalClicks) * 100, 1) : 0,
            ];
        })->values();

        // Device breakdown (fixed buckets)
        $rawDevices = GuestAccessClick::select('device_type', DB::raw('COUNT(*) as total'))
            ->groupBy('device_type')
            ->pluck('total', 'device_type');

        $deviceBuckets = [
            'mobile'  => 'Mobile',
            'desktop' => 'Desktop',
            'tablet'  => 'Tablet',
        ];
        $deviceBreakdown = [];
        foreach ($deviceBuckets as $key => $label) {
            $count = (int) ($rawDevices[$key] ?? 0);
            $deviceBreakdown[] = [
                'type'    => $key,
                'label'   => $label,
                'count'   => $count,
                'percent' => $totalClicks > 0 ? round(($count / $totalClicks) * 100, 1) : 0,
            ];
        }

        $clicks = $this->buildFilteredQuery($request)
            ->orderBy('created_at', 'desc')
            ->paginate(25)
            ->withQueryString();

        $pageDates = $clicks->getCollection()
            ->pluck('created_at')
            ->filter()
            ->map(fn ($dt) => $dt->format('Y-m-d'))
            ->unique()
            ->values()
            ->all();

        $dateTotals = collect();
        if (!empty($pageDates)) {
            $dateTotals = $this->buildFilteredQuery($request)
                ->select(
                    DB::raw('DATE(created_at) as click_date'),
                    DB::raw('COUNT(*) as total'),
                    DB::raw('COUNT(DISTINCT ip_address) as unique_ips')
                )
                ->whereIn(DB::raw('DATE(created_at)'), $pageDates)
                ->groupBy(DB::raw('DATE(created_at)'))
                ->get()
                ->keyBy('click_date');
        }

        $sourceLabels = GuestAccessClick::SOURCE_LABELS;

        return view('admin.guest_clicks.index', compact(
            'totalClicks',
            'uniqueVisitors',
            'todayClicks',
            'todayUniqueVisitors',
            'last7DaysClicks',
            'last30DaysClicks',
            'dailyTrend',
            'sourceBreakdown',
            'deviceBreakdown',
            'clicks',
            'dateTotals',
            'sourceLabels'
        ));
    }

    /**
     * Stream a filtered CSV export of guest access click logs.
     */
    public function export(Request $request)
    {
        $filename = 'guest-access-clicks-' . Carbon::now()->format('Y-m-d') . '.csv';
        $query = $this->buildFilteredQuery($request)->orderBy('created_at', 'desc');

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'ID',
                'Clicked At',
                'Source',
                'Device',
                'IP Address',
                'Destination URL',
                'Referer URL',
                'User Agent',
            ]);

            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $click) {
                    fputcsv($handle, [
                        $click->id,
                        $click->created_at ? $click->created_at->format('Y-m-d H:i:s') : '',
                        $this->sanitizeCsvCell(GuestAccessClick::labelForSource($click->source)),
                        $this->sanitizeCsvCell(ucfirst((string) $click->device_type)),
                        $this->sanitizeCsvCell((string) ($click->ip_address ?? '')),
                        $this->sanitizeCsvCell((string) ($click->redirect_to ?? '')),
                        $this->sanitizeCsvCell((string) ($click->referer_url ?? '')),
                        $this->sanitizeCsvCell((string) ($click->user_agent ?? '')),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Build a filtered Eloquent query shared by index() and export().
     */
    protected function buildFilteredQuery(Request $request): Builder
    {
        $query = GuestAccessClick::query();

        if ($request->filled('source')) {
            $query->where('source', $request->input('source'));
        }

        if ($request->filled('device_type')) {
            $query->where('device_type', $request->input('device_type'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function (Builder $q) use ($term) {
                $q->where('ip_address', 'like', '%' . $term . '%')
                    ->orWhere('referer_url', 'like', '%' . $term . '%')
                    ->orWhere('redirect_to', 'like', '%' . $term . '%')
                    ->orWhere('user_agent', 'like', '%' . $term . '%');
            });
        }

        return $query;
    }

    /**
     * Guard against CSV spreadsheet formula injection.
     */
    protected function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
