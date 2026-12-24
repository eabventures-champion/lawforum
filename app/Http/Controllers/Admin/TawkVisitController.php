<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\TawkWeeklyVisit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class TawkVisitController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeSuperAdmin();

        $hasTable = Schema::hasTable('tawk_weekly_visits');

        $yearParam = $request->query('year');
        $selectedYear = null;
        if ($yearParam === 'all') {
            $selectedYear = null;
        } elseif ($yearParam !== null && is_numeric($yearParam)) {
            $selectedYear = max(2020, min(2100, (int) $yearParam));
        } else {
            // Default to the latest year that has records, or current year
            if ($hasTable) {
                $latestDbYear = TawkWeeklyVisit::max('report_year');
                $selectedYear = $latestDbYear ? (int) $latestDbYear : (int) now()->year;
            } else {
                $selectedYear = (int) now()->year;
            }
        }

        $monthParam = $request->query('month');
        $selectedMonth = null;
        if ($monthParam !== null && is_numeric($monthParam)) {
            $m = (int) $monthParam;
            if ($m >= 1 && $m <= 12) {
                $selectedMonth = $m;
            }
        }

        $analytics = TawkWeeklyVisit::buildAnalytics($selectedYear, $selectedMonth);
        $batchYear = $analytics['active_year'];

        $entryMonthParam = $request->query('entry_month');
        if ($entryMonthParam !== null && is_numeric($entryMonthParam)) {
            $candidate = (int) $entryMonthParam;
            $batchMonth = ($candidate >= 1 && $candidate <= 12) ? $candidate : (int) now()->month;
        } elseif ($selectedMonth !== null) {
            $batchMonth = $selectedMonth;
        } elseif (!empty($analytics['summary']['first_missing_month'])) {
            $batchMonth = (int) $analytics['summary']['first_missing_month'];
        } else {
            $batchMonth = (int) now()->month;
        }

        return view('admin.tawk_visits.index', [
            'hasTable' => $hasTable,
            'analytics' => $analytics,
            'selectedYear' => $selectedYear,
            'selectedMonth' => $selectedMonth,
            'batchYear' => $batchYear,
            'batchMonth' => $batchMonth,
            'isAllYears' => ($yearParam === 'all'),
            'monthNames' => TawkWeeklyVisit::MONTH_NAMES,
            'monthShort' => TawkWeeklyVisit::MONTH_SHORT,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'week_start' => 'required|date',
            'week_end' => 'required|date|after_or_equal:week_start',
            'visits' => 'required|integer|min:0|max:10000000',
            'report_year' => 'nullable|integer|min:2020|max:2100',
            'report_month' => 'nullable|integer|min:1|max:12',
            'notes' => 'nullable|string|max:255',
        ]);

        $startDate = Carbon::parse($validated['week_start']);
        $endDate = Carbon::parse($validated['week_end']);
        $weekStart = $startDate->format('Y-m-d');
        $weekEnd = $endDate->format('Y-m-d');

        $reportYear = !empty($validated['report_year']) ? (int) $validated['report_year'] : (int) $startDate->year;
        $reportMonth = !empty($validated['report_month']) ? (int) $validated['report_month'] : (int) $startDate->month;
        $notes = isset($validated['notes']) && trim($validated['notes']) !== '' ? trim($validated['notes']) : null;

        $existing = TawkWeeklyVisit::whereDate('week_start', $weekStart)->first();
        if ($existing) {
            $existing->update([
                'report_year' => $reportYear,
                'report_month' => $reportMonth,
                'week_end' => $weekEnd,
                'visits' => (int) $validated['visits'],
                'notes' => $notes,
                'updated_by' => Auth::id(),
            ]);
            $actionVerb = 'updated';
        } else {
            TawkWeeklyVisit::create([
                'report_year' => $reportYear,
                'report_month' => $reportMonth,
                'week_start' => $weekStart,
                'week_end' => $weekEnd,
                'visits' => (int) $validated['visits'],
                'notes' => $notes,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);
            $actionVerb = 'saved';
        }

        $rangeLabel = TawkWeeklyVisit::formatFullRange($startDate, $endDate);
        $message = "Weekly report for {$rangeLabel} ({$validated['visits']} visits) has been {$actionVerb}.";

        if ($request->input('redirect_to') === 'dashboard') {
            return redirect()->route('admin.dashboard')->with('success', $message);
        }

        return redirect()
            ->route('admin.tawk-visits.index', ['year' => $reportYear, 'entry_month' => $reportMonth])
            ->with('success', $message);
    }

    public function storeBatch(Request $request)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'report_year' => 'required|integer|min:2020|max:2100',
            'report_month' => 'required|integer|min:1|max:12',
            'entries' => 'required|array|min:1',
            'entries.*.week_start' => 'required|date',
            'entries.*.week_end' => 'required|date|after_or_equal:entries.*.week_start',
            'entries.*.visits' => 'nullable|integer|min:0|max:10000000',
            'entries.*.notes' => 'nullable|string|max:255',
        ]);

        $reportYear = (int) $validated['report_year'];
        $reportMonth = (int) $validated['report_month'];
        $savedCount = 0;

        foreach ($validated['entries'] as $entry) {
            if (!array_key_exists('visits', $entry) || $entry['visits'] === null || $entry['visits'] === '') {
                continue;
            }

            $weekStart = Carbon::parse($entry['week_start'])->format('Y-m-d');
            $weekEnd = Carbon::parse($entry['week_end'])->format('Y-m-d');
            $visits = (int) $entry['visits'];
            $notes = isset($entry['notes']) && trim((string) $entry['notes']) !== '' ? trim((string) $entry['notes']) : null;

            $existing = TawkWeeklyVisit::whereDate('week_start', $weekStart)->first();
            if ($existing) {
                $existing->update([
                    'report_year' => $reportYear,
                    'report_month' => $reportMonth,
                    'week_end' => $weekEnd,
                    'visits' => $visits,
                    'notes' => $notes,
                    'updated_by' => Auth::id(),
                ]);
            } else {
                TawkWeeklyVisit::create([
                    'report_year' => $reportYear,
                    'report_month' => $reportMonth,
                    'week_start' => $weekStart,
                    'week_end' => $weekEnd,
                    'visits' => $visits,
                    'notes' => $notes,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);
            }

            $savedCount++;
        }

        $monthLabel = (TawkWeeklyVisit::MONTH_NAMES[$reportMonth] ?? "Month {$reportMonth}") . ' ' . $reportYear;

        if ($savedCount === 0) {
            return redirect()
                ->route('admin.tawk-visits.index', ['year' => $reportYear, 'entry_month' => $reportMonth])
                ->with('error', "No visit counts were entered for {$monthLabel}. Enter at least one week's visits (use 0 for zero visits).");
        }

        return redirect()
            ->route('admin.tawk-visits.index', ['year' => $reportYear, 'entry_month' => $reportMonth])
            ->with('success', "Saved {$savedCount} weekly report(s) for {$monthLabel}.");
    }

    public function update(Request $request, TawkWeeklyVisit $visit)
    {
        $this->authorizeSuperAdmin();

        $validated = $request->validate([
            'week_start' => 'required|date|unique:tawk_weekly_visits,week_start,' . $visit->id,
            'week_end' => 'required|date|after_or_equal:week_start',
            'visits' => 'required|integer|min:0|max:10000000',
            'report_year' => 'nullable|integer|min:2020|max:2100',
            'report_month' => 'nullable|integer|min:1|max:12',
            'notes' => 'nullable|string|max:255',
        ]);

        $startDate = Carbon::parse($validated['week_start']);
        $endDate = Carbon::parse($validated['week_end']);
        $reportYear = !empty($validated['report_year']) ? (int) $validated['report_year'] : (int) $startDate->year;
        $reportMonth = !empty($validated['report_month']) ? (int) $validated['report_month'] : (int) $startDate->month;
        $notes = isset($validated['notes']) && trim($validated['notes']) !== '' ? trim($validated['notes']) : null;

        $visit->update([
            'report_year' => $reportYear,
            'report_month' => $reportMonth,
            'week_start' => $startDate->format('Y-m-d'),
            'week_end' => $endDate->format('Y-m-d'),
            'visits' => (int) $validated['visits'],
            'notes' => $notes,
            'updated_by' => Auth::id(),
        ]);

        $rangeLabel = TawkWeeklyVisit::formatFullRange($startDate, $endDate);

        return redirect()
            ->route('admin.tawk-visits.index', ['year' => $reportYear, 'entry_month' => $reportMonth])
            ->with('success', "Updated weekly report for {$rangeLabel}.");
    }

    public function destroy(TawkWeeklyVisit $visit)
    {
        $this->authorizeSuperAdmin();

        $rangeLabel = $visit->full_range ?: $visit->week_start;
        $year = (int) $visit->report_year;
        $month = (int) $visit->report_month;
        $visit->delete();

        return redirect()
            ->route('admin.tawk-visits.index', ['year' => $year, 'entry_month' => $month])
            ->with('success', "Deleted weekly report for {$rangeLabel}.");
    }

    public function export(Request $request)
    {
        $this->authorizeSuperAdmin();

        $yearParam = $request->query('year');
        $selectedYear = ($yearParam !== null && $yearParam !== 'all' && is_numeric($yearParam))
            ? (int) $yearParam
            : null;

        $monthParam = $request->query('month');
        $selectedMonth = ($monthParam !== null && is_numeric($monthParam) && (int) $monthParam >= 1 && (int) $monthParam <= 12)
            ? (int) $monthParam
            : null;

        $analytics = TawkWeeklyVisit::buildAnalytics($selectedYear, $selectedMonth);
        $filename = 'tawk-weekly-visits-' . Carbon::now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($analytics) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Year',
                'Month',
                'Week Start',
                'Week End',
                'Date Range',
                'Visits',
                '3-Wk Moving Avg',
                'WoW Change',
                'WoW %',
                'Share of Month %',
                'Notes',
            ]);

            foreach ($analytics['weekly_series'] as $row) {
                fputcsv($handle, [
                    $row['report_year'],
                    $this->sanitizeCsvCell($row['month_name']),
                    $row['week_start'],
                    $row['week_end'],
                    $this->sanitizeCsvCell($row['full_label']),
                    $row['visits'],
                    $row['moving_avg'],
                    $row['wow_diff'] !== null ? $row['wow_diff'] : '',
                    $row['wow_pct'] !== null ? $row['wow_pct'] . '%' : '',
                    $row['month_share_pct'] . '%',
                    $this->sanitizeCsvCell((string) ($row['notes'] ?? '')),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function authorizeSuperAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->isSuperAdmin(),
            403,
            'Only the Main Super Admin can manage Tawk.to weekly visit reports.'
        );
    }

    protected function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
