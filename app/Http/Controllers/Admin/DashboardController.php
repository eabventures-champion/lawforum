<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;
use App\NewsContent;
use App\Post1992Act;
use App\Pre1992LegislationAct;
use App\ConstitutionalAct;
use App\ExecutiveAct;
use App\RegistrationSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;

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

        return view('admin.dashboard', compact(
            'totalUsers', 
            'activeSubscriptions', 
            'activeSubscribers',
            'totalNews', 
            'totalLaws', 
            'recentUsers',
            'recentNews',
            'systemMode'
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
