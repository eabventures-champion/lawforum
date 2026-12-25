<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;
use App\NewsContent;
use App\Post1992Act;
use App\Pre1992LegislationAct;
use App\ConstitutionalAct;
use App\ExecutiveAct;
use App\AdwoaInteraction;
use App\GuestAccessClick;
use App\HomepageEvent;
use App\HomepageEventDownload;
use App\RegistrationSetting;
use App\TawkWeeklyVisit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        
        $activeSubscriptions = User::where('subscription_expiry', '>=', Carbon::today())->count();
        $activeSubscribers = User::where('subscription_expiry', '>=', Carbon::today())->with('subscription')->get();
        
        $totalNews = NewsContent::count();
        
        $totalLaws = Post1992Act::count() + 
                     Pre1992LegislationAct::count() + 
                     ConstitutionalAct::count() + 
                     ExecutiveAct::count();

        // Get recent signups
        $recentUsers = User::with('subscription')->orderBy('created_at', 'desc')->take(8)->get();
        
        // Get recent news
        $recentNews = NewsContent::orderBy('created_at', 'desc')->take(8)->get();

        // Current system operating mode ('standard' or 'researcher_event')
        $systemMode = RegistrationSetting::get('system_mode', 'standard') ?: 'standard';

        $totalGuestClicks = 0;
        $todayGuestClicks = 0;
        $uniqueGuestVisitors = 0;
        try {
            if (Schema::hasTable('guest_access_clicks')) {
                $totalGuestClicks = GuestAccessClick::count();
                $todayGuestClicks = GuestAccessClick::whereDate('created_at', Carbon::today())->count();
                $uniqueGuestVisitors = GuestAccessClick::whereNotNull('ip_address')
                    ->distinct('ip_address')
                    ->count('ip_address');
            }
        } catch (\Throwable $e) {
            // Keep dashboard resilient if analytics table is unavailable
        }

        $totalAdwoaQuestions = 0;
        $todayAdwoaQuestions = 0;
        $adwoaHelpfulRate = null;
        try {
            if (Schema::hasTable('adwoa_interactions')) {
                $totalAdwoaQuestions = AdwoaInteraction::count();
                $todayAdwoaQuestions = AdwoaInteraction::whereDate('created_at', Carbon::today())->count();
                $upVotes = AdwoaInteraction::where('feedback', 1)->count();
                $downVotes = AdwoaInteraction::where('feedback', -1)->count();
                $totalVotes = $upVotes + $downVotes;
                $adwoaHelpfulRate = $totalVotes > 0 ? round(($upVotes / $totalVotes) * 100, 1) : null;
            }
        } catch (\Throwable $e) {
            // Keep dashboard resilient if analytics table is unavailable
        }

        $tawkAnalytics = null;
        try {
            if (Auth::check() && Auth::user()->isSuperAdmin() && Schema::hasTable('tawk_weekly_visits')) {
                $tawkAnalytics = TawkWeeklyVisit::buildAnalytics();
            }
        } catch (\Throwable $e) {
            // Keep dashboard resilient if analytics table is unavailable
        }

        $totalEventDownloads = 0;
        $totalUniqueEventDownloads = 0;
        $activeHomepageEvent = null;
        try {
            if (Auth::check() && Auth::user()->isSuperAdmin() && Schema::hasTable('homepage_events')) {
                $totalEventDownloads = (int) HomepageEvent::sum('downloads_count');
                $activeHomepageEvent = HomepageEvent::activeForHomepage();
                if (Schema::hasTable('homepage_event_downloads')) {
                    $totalUniqueEventDownloads = HomepageEventDownload::query()
                        ->select('homepage_event_id', 'visitor_key')
                        ->groupBy('homepage_event_id', 'visitor_key')
                        ->get()
                        ->count();
                }
            }
        } catch (\Throwable $e) {
            // Keep dashboard resilient if analytics table is unavailable
        }

        return view('admin.dashboard', compact(
            'totalUsers', 
            'activeSubscriptions', 
            'activeSubscribers',
            'totalNews', 
            'totalLaws', 
            'recentUsers',
            'recentNews',
            'systemMode',
            'totalGuestClicks',
            'todayGuestClicks',
            'uniqueGuestVisitors',
            'totalAdwoaQuestions',
            'todayAdwoaQuestions',
            'adwoaHelpfulRate',
            'tawkAnalytics',
            'totalEventDownloads',
            'totalUniqueEventDownloads',
            'activeHomepageEvent'
        ));
    }

    public function updateSystemMode(Request $request)
    {
        $mode = $request->input('mode', 'standard');
        if (!in_array($mode, ['standard', 'researcher_event'])) {
            $mode = 'standard';
        }

        RegistrationSetting::set('system_mode', $mode);

        $message = $mode === 'researcher_event'
            ? 'Researcher Event Mode has been activated! Welcome modal, researcher-only registration, and streamlined payment are now live.'
            : 'Standard Mode has been restored! The platform is now performing in its default state.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'mode' => $mode,
                'message' => $message,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
}
