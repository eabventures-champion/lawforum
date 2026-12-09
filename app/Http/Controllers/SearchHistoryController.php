<?php

namespace App\Http\Controllers;

use App\SearchHistory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchHistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the isolated, comprehensive Search History dashboard for the signed-in user.
     */
    public function index(Request $request)
    {
        $userId = auth()->id();
        $categoryLabels = SearchHistory::categoryLabels();

        $filters = [
            'q'          => trim((string) $request->get('q', '')),
            'category'   => (string) $request->get('category', 'all_filter'),
            'date_range' => (string) $request->get('date_range', 'all'),
            'scope'      => (string) $request->get('scope', 'all'),
            'sort'       => (string) $request->get('sort', 'newest'),
        ];

        $hasActiveFilters = $filters['q'] !== ''
            || $filters['category'] !== 'all_filter'
            || $filters['date_range'] !== 'all'
            || $filters['scope'] === 'pinned'
            || $filters['sort'] !== 'newest';

        $stats = $this->computeStats($userId);

        $pinnedSearches = SearchHistory::where('user_id', $userId)
            ->where('is_pinned', true)
            ->orderBy('searched_at', 'desc')
            ->limit(12)
            ->get();

        $topQueries = DB::table('search_histories')
            ->selectRaw('LOWER(TRIM(search_text)) as normalized_query, MAX(search_text) as search_text, COUNT(*) as hit_count, MAX(searched_at) as last_searched')
            ->where('user_id', $userId)
            ->groupBy(DB::raw('LOWER(TRIM(search_text))'))
            ->orderBy('hit_count', 'desc')
            ->orderBy('last_searched', 'desc')
            ->limit(6)
            ->get();

        $query = SearchHistory::where('user_id', $userId);
        $this->applyFilters($query, $request);

        switch ($filters['sort']) {
            case 'oldest':
                $query->orderBy('searched_at', 'asc')->orderBy('id', 'asc');
                break;
            case 'results_desc':
                $query->orderByRaw('COALESCE(results_count, -1) DESC')->orderBy('searched_at', 'desc');
                break;
            case 'alpha':
                $query->orderBy('search_text', 'asc')->orderBy('searched_at', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('searched_at', 'desc')->orderBy('id', 'desc');
                break;
        }

        $searches = $query->paginate(20)->appends($request->query());

        $groupedSearches = $this->groupSearchesForTimeline($searches->getCollection(), $filters['sort']);

        return view('user_dashboard.search_history', compact(
            'searches',
            'groupedSearches',
            'stats',
            'pinnedSearches',
            'topQueries',
            'categoryLabels',
            'filters',
            'hasActiveFilters'
        ));
    }

    /**
     * Toggle the pinned state for one of the current user's search entries.
     */
    public function togglePin($id)
    {
        $userId = auth()->id();
        $entry = SearchHistory::where('user_id', $userId)->where('id', $id)->first();

        if (!$entry) {
            return response()->json(['success' => false, 'message' => 'Search entry not found.'], 404);
        }

        $entry->is_pinned = !$entry->is_pinned;
        $entry->save();

        $pinnedCount = SearchHistory::where('user_id', $userId)->where('is_pinned', true)->count();

        return response()->json([
            'success'      => true,
            'is_pinned'    => (bool) $entry->is_pinned,
            'pinned_count' => $pinnedCount,
        ]);
    }

    /**
     * Delete a single search entry owned by the current user.
     */
    public function destroy($id)
    {
        $userId = auth()->id();
        $entry = SearchHistory::where('user_id', $userId)->where('id', $id)->first();

        if (!$entry) {
            return response()->json(['success' => false, 'message' => 'Search entry not found.'], 404);
        }

        $entry->delete();

        return response()->json([
            'success' => true,
            'stats'   => $this->computeStats($userId),
        ]);
    }

    /**
     * Bulk delete selected search entries owned by the current user.
     */
    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $userId = auth()->id();
        $deleted = SearchHistory::where('user_id', $userId)
            ->whereIn('id', $data['ids'])
            ->delete();

        return response()->json([
            'success' => true,
            'deleted' => $deleted,
            'stats'   => $this->computeStats($userId),
        ]);
    }

    /**
     * Clear user search history using one of: unpinned, older_30d, all.
     */
    public function clearAll(Request $request)
    {
        $mode = (string) $request->input('mode', 'unpinned');
        if (!in_array($mode, ['unpinned', 'older_30d', 'all'], true)) {
            $mode = 'unpinned';
        }

        $userId = auth()->id();
        $query = SearchHistory::where('user_id', $userId);

        if ($mode === 'unpinned') {
            $query->where(function ($q) {
                $q->where('is_pinned', false)->orWhereNull('is_pinned');
            });
        } elseif ($mode === 'older_30d') {
            $query->where('searched_at', '<', now()->subDays(30))
                ->where(function ($q) {
                    $q->where('is_pinned', false)->orWhereNull('is_pinned');
                });
        }

        $deleted = $query->delete();

        return response()->json([
            'success' => true,
            'mode'    => $mode,
            'deleted' => $deleted,
            'stats'   => $this->computeStats($userId),
        ]);
    }

    /**
     * Export filtered search history for the current user as CSV.
     */
    public function exportCsv(Request $request)
    {
        $userId = auth()->id();
        $query = SearchHistory::where('user_id', $userId);
        $this->applyFilters($query, $request);
        $rows = $query->orderBy('searched_at', 'desc')->get();

        $filename = 'legals-forum-search-history-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Query', 'Category', 'Results Count', 'Pinned', 'Searched At']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $this->escapeCsvCell((string) $row->search_text),
                    $this->escapeCsvCell((string) $row->category_label),
                    $row->results_count !== null ? (string) $row->results_count : '',
                    $row->is_pinned ? 'Yes' : 'No',
                    $row->searched_at ? Carbon::parse($row->searched_at)->format('Y-m-d H:i:s') : '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Apply search, category, date range, and pinned filters consistently.
     */
    private function applyFilters($query, Request $request): void
    {
        $q = trim((string) $request->get('q', ''));
        if ($q !== '') {
            $query->where('search_text', 'LIKE', '%' . $q . '%');
        }

        $category = (string) $request->get('category', 'all_filter');
        if ($category !== '' && $category !== 'all_filter') {
            if ($category === 'All') {
                $query->where(function ($sub) {
                    $sub->whereNull('category')
                        ->orWhere('category', '')
                        ->orWhere('category', 'All');
                });
            } else {
                $query->where('category', $category);
            }
        }

        $dateRange = (string) $request->get('date_range', 'all');
        if ($dateRange === 'today') {
            $query->where('searched_at', '>=', now()->startOfDay());
        } elseif ($dateRange === '7d') {
            $query->where('searched_at', '>=', now()->subDays(7));
        } elseif ($dateRange === '30d') {
            $query->where('searched_at', '>=', now()->subDays(30));
        } elseif ($dateRange === '90d') {
            $query->where('searched_at', '>=', now()->subDays(90));
        }

        if ($request->get('scope') === 'pinned') {
            $query->where('is_pinned', true);
        }
    }

    /**
     * Compute overview insight metrics for the current user.
     */
    private function computeStats(int $userId): array
    {
        $total = SearchHistory::where('user_id', $userId)->count();
        $unique = (int) DB::table('search_histories')
            ->where('user_id', $userId)
            ->selectRaw('COUNT(DISTINCT LOWER(TRIM(search_text))) as cnt')
            ->value('cnt');
        $thisWeek = SearchHistory::where('user_id', $userId)
            ->where('searched_at', '>=', now()->subDays(7))
            ->count();
        $pinned = SearchHistory::where('user_id', $userId)
            ->where('is_pinned', true)
            ->count();

        return [
            'total'          => $total,
            'unique_queries' => $unique,
            'this_week'      => $thisWeek,
            'pinned'         => $pinned,
        ];
    }

    /**
     * Group paginated search items by date bucket for chronological timeline views.
     */
    private function groupSearchesForTimeline($collection, string $sort): array
    {
        if ($collection->isEmpty()) {
            return [];
        }

        if (!in_array($sort, ['newest', 'oldest'], true)) {
            return ['Sorted Results' => $collection];
        }

        $todayStart = now()->startOfDay();
        $yesterdayStart = now()->subDay()->startOfDay();
        $weekStart = now()->subDays(7)->startOfDay();
        $monthStart = now()->startOfMonth();

        $groups = [];
        foreach ($collection as $item) {
            $dt = $item->searched_at ? Carbon::parse($item->searched_at) : now();
            if ($dt->gte($todayStart)) {
                $bucket = 'Today';
            } elseif ($dt->gte($yesterdayStart)) {
                $bucket = 'Yesterday';
            } elseif ($dt->gte($weekStart)) {
                $bucket = 'This Week';
            } elseif ($dt->gte($monthStart)) {
                $bucket = 'This Month';
            } else {
                $bucket = 'Earlier';
            }

            if (!isset($groups[$bucket])) {
                $groups[$bucket] = collect();
            }
            $groups[$bucket]->push($item);
        }

        return $groups;
    }

    /**
     * Prevent spreadsheet formula execution when exporting untrusted query strings.
     */
    private function escapeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
