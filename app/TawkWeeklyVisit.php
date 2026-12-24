<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class TawkWeeklyVisit extends Model
{
    protected $table = 'tawk_weekly_visits';

    protected $fillable = [
        'report_year',
        'report_month',
        'week_start',
        'week_end',
        'visits',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'report_year' => 'integer',
        'report_month' => 'integer',
        'week_start' => 'date',
        'week_end' => 'date',
        'visits' => 'integer',
    ];

    public function setWeekStartAttribute($value): void
    {
        $this->attributes['week_start'] = $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    public function setWeekEndAttribute($value): void
    {
        $this->attributes['week_end'] = $value ? Carbon::parse($value)->format('Y-m-d') : null;
    }

    public const MONTH_NAMES = [
        1 => 'January',
        2 => 'February',
        3 => 'March',
        4 => 'April',
        5 => 'May',
        6 => 'June',
        7 => 'July',
        8 => 'August',
        9 => 'September',
        10 => 'October',
        11 => 'November',
        12 => 'December',
    ];

    public const MONTH_SHORT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'May',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Aug',
        9 => 'Sep',
        10 => 'Oct',
        11 => 'Nov',
        12 => 'Dec',
    ];

    public function getMonthNameAttribute(): string
    {
        return self::MONTH_NAMES[$this->report_month] ?? '';
    }

    public function getShortRangeAttribute(): string
    {
        if (!$this->week_start || !$this->week_end) {
            return '';
        }

        return self::formatShortRange($this->week_start, $this->week_end);
    }

    public function getFullRangeAttribute(): string
    {
        if (!$this->week_start || !$this->week_end) {
            return '';
        }

        return self::formatFullRange($this->week_start, $this->week_end);
    }

    public function getOrdinalRangeAttribute(): string
    {
        if (!$this->week_start || !$this->week_end) {
            return '';
        }

        return self::formatOrdinalRange($this->week_start, $this->week_end);
    }

    public static function formatShortRange(Carbon $start, Carbon $end): string
    {
        if ($start->year === $end->year && $start->month === $end->month) {
            return $start->format('M j') . '–' . $end->format('j');
        }

        return $start->format('M j') . '–' . $end->format('M j');
    }

    public static function formatFullRange(Carbon $start, Carbon $end): string
    {
        if ($start->year !== $end->year) {
            return $start->format('M j, Y') . ' – ' . $end->format('M j, Y');
        }

        return $start->format('M j') . ' – ' . $end->format('M j, Y');
    }

    public static function formatOrdinalRange(Carbon $start, Carbon $end): string
    {
        return $start->format('jS') . ' – ' . $end->format('jS');
    }

    /**
     * Generate all Monday–Sunday weeks whose Monday falls inside the given year & month.
     */
    public static function mondayWeeksForMonth(int $year, int $month): array
    {
        $cursor = Carbon::create($year, $month, 1)->startOfDay();
        while ($cursor->dayOfWeek !== Carbon::MONDAY) {
            $cursor->addDay();
        }

        $weeks = [];
        $index = 1;
        while ((int) $cursor->month === $month && (int) $cursor->year === $year) {
            $end = $cursor->copy()->addDays(6);
            $weeks[] = [
                'week_index' => $index,
                'week_start' => $cursor->format('Y-m-d'),
                'week_end' => $end->format('Y-m-d'),
                'short_range' => self::formatShortRange($cursor, $end),
                'full_range' => self::formatFullRange($cursor, $end),
                'ordinal_range' => self::formatOrdinalRange($cursor, $end),
            ];
            $cursor->addDays(7);
            $index++;
        }

        return $weeks;
    }

    /**
     * Build a complete analytics payload for charts, KPIs, batch fill grid, and grouped table.
     */
    public static function buildAnalytics(?int $year = null, ?int $month = null): array
    {
        $currentYear = (int) now()->year;

        if (!Schema::hasTable('tawk_weekly_visits')) {
            return [
                'available_years' => [$currentYear],
                'active_year' => $year ?? $currentYear,
                'summary' => [
                    'total_visits' => 0,
                    'weeks_count' => 0,
                    'weekly_avg' => 0.0,
                    'peak_week' => null,
                    'lowest_week' => null,
                    'latest_week' => null,
                    'latest_wow_diff' => null,
                    'latest_wow_pct' => null,
                    'months_tracked' => 0,
                    'date_span_label' => 'No records yet',
                    'missing_months' => [],
                    'first_missing_month' => null,
                ],
                'weekly_series' => [],
                'monthly_series' => [],
                'week_slot_comparison' => [],
                'batch_grid_by_month' => self::buildEmptyBatchGrid($year ?? $currentYear),
            ];
        }

        $dbYears = self::query()
            ->select('report_year')
            ->distinct()
            ->orderByDesc('report_year')
            ->pluck('report_year')
            ->map(fn ($y) => (int) $y)
            ->all();

        $availableYears = array_values(array_unique(array_merge($dbYears, [$currentYear])));
        rsort($availableYears);

        $query = self::query()->orderBy('week_start', 'asc');
        if ($year !== null) {
            $query->where('report_year', $year);
        }
        if ($month !== null) {
            $query->where('report_month', $month);
        }

        $records = $query->get();

        // Compute monthly totals lookup for share-of-month percentage
        $monthTotals = [];
        foreach ($records as $record) {
            $mKey = sprintf('%04d-%02d', $record->report_year, $record->report_month);
            $monthTotals[$mKey] = ($monthTotals[$mKey] ?? 0) + (int) $record->visits;
        }

        // Peak visit value across filtered records
        $maxVisits = $records->isNotEmpty() ? (int) $records->max('visits') : 0;

        $weeklySeries = [];
        $runningVisits = [];
        $prevVisits = null;
        $peakAssigned = false;

        foreach ($records as $record) {
            $visits = (int) $record->visits;
            $runningVisits[] = $visits;
            $window = array_slice($runningVisits, -3);
            $movingAvg = round(array_sum($window) / count($window), 1);

            $wowDiff = $prevVisits !== null ? $visits - $prevVisits : null;
            $wowPct = ($prevVisits !== null && $prevVisits > 0)
                ? round((($visits - $prevVisits) / $prevVisits) * 100, 1)
                : null;

            $mKey = sprintf('%04d-%02d', $record->report_year, $record->report_month);
            $mTotal = $monthTotals[$mKey] ?? 0;
            $monthSharePct = $mTotal > 0 ? round(($visits / $mTotal) * 100, 1) : 0.0;

            $isPeak = false;
            if ($maxVisits > 0 && $visits === $maxVisits && !$peakAssigned) {
                $isPeak = true;
                $peakAssigned = true;
            }

            $start = $record->week_start instanceof Carbon ? $record->week_start : Carbon::parse($record->week_start);
            $end = $record->week_end instanceof Carbon ? $record->week_end : Carbon::parse($record->week_end);

            $weeklySeries[] = [
                'id' => $record->id,
                'week_start' => $start->format('Y-m-d'),
                'week_end' => $end->format('Y-m-d'),
                'label' => self::formatShortRange($start, $end),
                'full_label' => self::formatFullRange($start, $end),
                'ordinal_range' => self::formatOrdinalRange($start, $end),
                'report_year' => (int) $record->report_year,
                'report_month' => (int) $record->report_month,
                'month_key' => $mKey,
                'month_name' => self::MONTH_NAMES[(int) $record->report_month] ?? '',
                'month_short' => self::MONTH_SHORT[(int) $record->report_month] ?? '',
                'visits' => $visits,
                'moving_avg' => $movingAvg,
                'wow_diff' => $wowDiff,
                'wow_pct' => $wowPct,
                'month_share_pct' => $monthSharePct,
                'is_peak' => $isPeak,
                'notes' => $record->notes,
            ];

            $prevVisits = $visits;
        }

        // Build monthly series grouped chronologically
        $groupedByMonth = [];
        foreach ($weeklySeries as $item) {
            $mKey = $item['month_key'];
            if (!isset($groupedByMonth[$mKey])) {
                $groupedByMonth[$mKey] = [
                    'month_key' => $mKey,
                    'year' => $item['report_year'],
                    'month' => $item['report_month'],
                    'label' => ($item['month_short'] ?: $item['month']) . ' ' . $item['report_year'],
                    'short_label' => $item['month_short'],
                    'month_name' => $item['month_name'],
                    'total_visits' => 0,
                    'weeks_logged' => 0,
                    'expected_weeks' => count(self::mondayWeeksForMonth($item['report_year'], $item['report_month'])),
                    'avg_visits' => 0.0,
                    'peak_week_visits' => 0,
                    'mom_total_pct' => null,
                    'mom_avg_pct' => null,
                    'bar_percent' => 0,
                    'weeks' => [],
                ];
            }
            $groupedByMonth[$mKey]['total_visits'] += $item['visits'];
            $groupedByMonth[$mKey]['weeks_logged']++;
            if ($item['visits'] > $groupedByMonth[$mKey]['peak_week_visits']) {
                $groupedByMonth[$mKey]['peak_week_visits'] = $item['visits'];
            }
            $groupedByMonth[$mKey]['weeks'][] = $item;
        }

        ksort($groupedByMonth);
        $monthlySeries = array_values($groupedByMonth);

        $maxMonthlyTotal = 0;
        $prevMonthTotal = null;
        $prevMonthAvg = null;

        foreach ($monthlySeries as &$mRow) {
            $mRow['avg_visits'] = $mRow['weeks_logged'] > 0
                ? round($mRow['total_visits'] / $mRow['weeks_logged'], 1)
                : 0.0;

            if ($mRow['total_visits'] > $maxMonthlyTotal) {
                $maxMonthlyTotal = $mRow['total_visits'];
            }

            if ($prevMonthTotal !== null && $prevMonthTotal > 0) {
                $mRow['mom_total_pct'] = round((($mRow['total_visits'] - $prevMonthTotal) / $prevMonthTotal) * 100, 1);
            }
            if ($prevMonthAvg !== null && $prevMonthAvg > 0) {
                $mRow['mom_avg_pct'] = round((($mRow['avg_visits'] - $prevMonthAvg) / $prevMonthAvg) * 100, 1);
            }

            $prevMonthTotal = $mRow['total_visits'];
            $prevMonthAvg = $mRow['avg_visits'];
        }
        unset($mRow);

        $monthlyDenominator = max(1, $maxMonthlyTotal);
        foreach ($monthlySeries as &$mRow) {
            $mRow['bar_percent'] = $mRow['total_visits'] > 0
                ? max(6, (int) round(($mRow['total_visits'] / $monthlyDenominator) * 100))
                : 0;
        }
        unset($mRow);

        // Week slot comparison (W1..W5 per month) aligned to Monday slots of that month
        $weekSlotComparison = [];
        foreach ($monthlySeries as $mRow) {
            $expectedSlots = self::mondayWeeksForMonth($mRow['year'], $mRow['month']);
            $byStart = [];
            foreach ($mRow['weeks'] as $w) {
                $byStart[$w['week_start']] = $w['visits'];
            }

            $slots = [];
            for ($slotIdx = 0; $slotIdx < 5; $slotIdx++) {
                if (isset($expectedSlots[$slotIdx])) {
                    $wStart = $expectedSlots[$slotIdx]['week_start'];
                    $slots[] = $byStart[$wStart] ?? null;
                } else {
                    $slots[] = null;
                }
            }

            // Fallback if records were custom non-Monday dates and no slots matched
            $hasAnySlot = false;
            foreach ($slots as $val) {
                if ($val !== null) {
                    $hasAnySlot = true;
                    break;
                }
            }
            if (!$hasAnySlot && !empty($mRow['weeks'])) {
                $slots = [null, null, null, null, null];
                foreach (array_slice($mRow['weeks'], 0, 5) as $idx => $w) {
                    $slots[$idx] = $w['visits'];
                }
            }

            $weekSlotComparison[] = [
                'month_key' => $mRow['month_key'],
                'label' => $mRow['label'],
                'short_label' => $mRow['short_label'],
                'data' => $slots,
            ];
        }

        // Summary KPIs
        $weeksCount = count($weeklySeries);
        $totalVisits = array_sum(array_column($weeklySeries, 'visits'));
        $weeklyAvg = $weeksCount > 0 ? round($totalVisits / $weeksCount, 1) : 0.0;

        $peakWeek = null;
        $lowestWeek = null;
        foreach ($weeklySeries as $item) {
            if ($peakWeek === null || $item['visits'] > $peakWeek['visits']) {
                $peakWeek = $item;
            }
            if ($lowestWeek === null || $item['visits'] < $lowestWeek['visits']) {
                $lowestWeek = $item;
            }
        }

        $latestWeek = $weeksCount > 0 ? $weeklySeries[$weeksCount - 1] : null;
        $latestWowDiff = $latestWeek ? $latestWeek['wow_diff'] : null;
        $latestWowPct = $latestWeek ? $latestWeek['wow_pct'] : null;

        $monthsTracked = count($monthlySeries);
        if ($monthsTracked === 1) {
            $dateSpanLabel = $monthlySeries[0]['month_name'] . ' ' . $monthlySeries[0]['year'];
        } elseif ($monthsTracked > 1) {
            $first = $monthlySeries[0];
            $last = $monthlySeries[$monthsTracked - 1];
            $dateSpanLabel = $first['short_label'] . ' ' . $first['year'] . ' – ' . $last['short_label'] . ' ' . $last['year'];
        } else {
            $dateSpanLabel = 'No records yet';
        }

        // Missing months between first and last logged month in the active year (when not filtering to a single month)
        $missingMonths = [];
        $firstMissingMonth = null;
        if ($month === null && $monthsTracked > 1) {
            $firstEntry = $monthlySeries[0];
            $lastEntry = $monthlySeries[$monthsTracked - 1];
            if ($firstEntry['year'] === $lastEntry['year']) {
                $loggedMonthNums = array_column($monthlySeries, 'month');
                for ($m = $firstEntry['month']; $m <= $lastEntry['month']; $m++) {
                    if (!in_array($m, $loggedMonthNums, true)) {
                        $missingMonths[] = self::MONTH_NAMES[$m];
                        if ($firstMissingMonth === null) {
                            $firstMissingMonth = $m;
                        }
                    }
                }
            }
        }

        // Batch grid for active year (all 12 months merged with existing records in that year)
        $activeYear = $year ?? ($availableYears[0] ?? $currentYear);
        $batchGridByMonth = self::buildBatchGridForYear($activeYear);

        return [
            'available_years' => $availableYears,
            'active_year' => $activeYear,
            'summary' => [
                'total_visits' => $totalVisits,
                'weeks_count' => $weeksCount,
                'weekly_avg' => $weeklyAvg,
                'peak_week' => $peakWeek,
                'lowest_week' => $lowestWeek,
                'latest_week' => $latestWeek,
                'latest_wow_diff' => $latestWowDiff,
                'latest_wow_pct' => $latestWowPct,
                'months_tracked' => $monthsTracked,
                'date_span_label' => $dateSpanLabel,
                'missing_months' => $missingMonths,
                'first_missing_month' => $firstMissingMonth,
            ],
            'weekly_series' => $weeklySeries,
            'monthly_series' => $monthlySeries,
            'week_slot_comparison' => $weekSlotComparison,
            'batch_grid_by_month' => $batchGridByMonth,
        ];
    }

    protected static function buildEmptyBatchGrid(int $year): array
    {
        $grid = [];
        for ($m = 1; $m <= 12; $m++) {
            $slots = self::mondayWeeksForMonth($year, $m);
            $rows = [];
            foreach ($slots as $slot) {
                $rows[] = array_merge($slot, [
                    'visits' => null,
                    'notes' => '',
                    'is_saved' => false,
                    'is_custom' => false,
                ]);
            }
            $grid[$m] = [
                'year' => $year,
                'month' => $m,
                'month_name' => self::MONTH_NAMES[$m],
                'month_short' => self::MONTH_SHORT[$m],
                'expected_weeks' => count($slots),
                'logged_weeks' => 0,
                'total_visits' => 0,
                'rows' => $rows,
            ];
        }

        return $grid;
    }

    protected static function buildBatchGridForYear(int $year): array
    {
        $existingRecords = self::query()
            ->where('report_year', $year)
            ->orderBy('week_start', 'asc')
            ->get();

        $byMonth = [];
        foreach ($existingRecords as $rec) {
            $byMonth[(int) $rec->report_month][] = $rec;
        }

        $grid = [];
        for ($m = 1; $m <= 12; $m++) {
            $slots = self::mondayWeeksForMonth($year, $m);
            $monthRecords = $byMonth[$m] ?? [];
            $recordsByStart = [];
            foreach ($monthRecords as $rec) {
                $startKey = $rec->week_start instanceof Carbon ? $rec->week_start->format('Y-m-d') : (string) $rec->week_start;
                $recordsByStart[$startKey] = $rec;
            }

            $rows = [];
            $usedStarts = [];
            $loggedCount = 0;
            $totalVisits = 0;

            foreach ($slots as $slot) {
                $wStart = $slot['week_start'];
                $saved = $recordsByStart[$wStart] ?? null;
                if ($saved) {
                    $usedStarts[$wStart] = true;
                    $loggedCount++;
                    $totalVisits += (int) $saved->visits;
                }
                $rows[] = array_merge($slot, [
                    'id' => $saved ? $saved->id : null,
                    'visits' => $saved ? (int) $saved->visits : null,
                    'notes' => $saved ? (string) ($saved->notes ?? '') : '',
                    'is_saved' => (bool) $saved,
                    'is_custom' => false,
                ]);
            }

            // Append any custom non-Monday saved records assigned to this month
            $nextIndex = count($rows) + 1;
            foreach ($recordsByStart as $startKey => $saved) {
                if (isset($usedStarts[$startKey])) {
                    continue;
                }
                $start = $saved->week_start instanceof Carbon ? $saved->week_start : Carbon::parse($saved->week_start);
                $end = $saved->week_end instanceof Carbon ? $saved->week_end : Carbon::parse($saved->week_end);
                $loggedCount++;
                $totalVisits += (int) $saved->visits;
                $rows[] = [
                    'id' => $saved->id,
                    'week_index' => $nextIndex++,
                    'week_start' => $start->format('Y-m-d'),
                    'week_end' => $end->format('Y-m-d'),
                    'short_range' => self::formatShortRange($start, $end),
                    'full_range' => self::formatFullRange($start, $end),
                    'ordinal_range' => self::formatOrdinalRange($start, $end),
                    'visits' => (int) $saved->visits,
                    'notes' => (string) ($saved->notes ?? ''),
                    'is_saved' => true,
                    'is_custom' => true,
                ];
            }

            $grid[$m] = [
                'year' => $year,
                'month' => $m,
                'month_name' => self::MONTH_NAMES[$m],
                'month_short' => self::MONTH_SHORT[$m],
                'expected_weeks' => count($slots),
                'logged_weeks' => $loggedCount,
                'total_visits' => $totalVisits,
                'rows' => $rows,
            ];
        }

        return $grid;
    }
}
