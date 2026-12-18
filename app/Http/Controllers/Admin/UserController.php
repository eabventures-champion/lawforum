<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\User;
use App\Subscription;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UserController extends Controller
{
    public static $countryToContinent = [
        'Ghana' => 'Africa',
        'Nigeria' => 'Africa',
        'Kenya' => 'Africa',
        'South Africa' => 'Africa',
        'Uganda' => 'Africa',
        'Botswana' => 'Africa',
        'Egypt' => 'Africa',
        'Sierra Leone' => 'Africa',
        'Zambia' => 'Africa',
        'Swaziland' => 'Africa',
        'Gambia' => 'Africa',
        'Ethiopia' => 'Africa',
        'Mauritius' => 'Africa',
        'Tunisia' => 'Africa',
        'Tanzania' => 'Africa',
        'Madagascar' => 'Africa',
        'Cape Verde' => 'Africa',
        'Malawi' => 'Africa',
        'Cote DIvoire' => 'Africa',
        'Zaire' => 'Africa',
        'Zimbabwe' => 'Africa',
        'Burkina Faso' => 'Africa',
        'Equatorial Guinea' => 'Africa',

        'Macau' => 'Asia',
        'Uzbekistan' => 'Asia',
        'Japan' => 'Asia',
        'Kyrgyzstan' => 'Asia',
        'Maldives' => 'Asia',
        'Taiwan' => 'Asia',
        'Yemen' => 'Asia',
        'India' => 'Asia',
        'China' => 'Asia',
        'Cyprus' => 'Asia',
        'Cambodia' => 'Asia',
        'Armenia' => 'Asia',
        'Iran' => 'Asia',
        'Israel' => 'Asia',
        'Bahrain' => 'Asia',
        'Korea Sout' => 'Asia',
        'Mongolia' => 'Asia',
        'Malaysia' => 'Asia',
        'Hong Kong' => 'Asia',
        'Singapore' => 'Asia',
        'Turkey' => 'Asia',

        'United Kingdom' => 'Europe',
        'Spain' => 'Europe',
        'Sweden' => 'Europe',
        'Netherlands' => 'Europe',
        'France' => 'Europe',
        'Belgium' => 'Europe',
        'San Marino' => 'Europe',
        'Italy' => 'Europe',
        'Belarus' => 'Europe',
        'Great Britain' => 'Europe',
        'Germany' => 'Europe',
        'Switzerland' => 'Europe',
        'Moldova' => 'Europe',
        'Lithuania' => 'Europe',
        'Albania' => 'Europe',
        'Russia' => 'Europe',
        'Bulgaria' => 'Europe',
        'Ukraine' => 'Europe',

        'Canada' => 'North America',
        'United States of America' => 'North America',
        'Mexico' => 'North America',
        'Greenland' => 'North America',
        'Anguilla' => 'North America',
        'Belize' => 'North America',

        'Brazil' => 'South America',
        'Ecuador' => 'South America',
        'Paraguay' => 'South America',
        'Peru' => 'South America',
        'Trinidad & Tobago' => 'South America',

        'Papua New Guinea' => 'Oceania',
        'Kiribati' => 'Oceania',
        'British Indian Ocean Ter' => 'Oceania',
        'Fiji' => 'Oceania',
        'Australia' => 'Oceania',
        'Midway Islands' => 'Oceania',
        'Guam' => 'Oceania',
    ];
    public function index(Request $request)
    {
        User::ensureRegistrationLockColumn();
        User::ensureDirectoryPartitionColumn();
        User::ensureAdminRbacColumns();
        User::ensureDemoOverrideColumns();

        // 1. Base query with search filter
        $baseQuery = User::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $baseQuery->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('lname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // 2. Get country counts based on current search & tab filter context (BEFORE applying the country filter)
        $countryQuery = clone $baseQuery;
        if ($request->filled('filter')) {
            $filter = $request->input('filter');
            if ($filter === 'with_phone') {
                $countryQuery->whereNotNull('phone')
                             ->where('phone', '<>', '')
                             ->where('phone', '<>', 'N/A');
            } elseif ($filter === 'email_only') {
                $countryQuery->where(function($q) {
                    $q->whereNull('phone')
                      ->orWhere('phone', '')
                      ->orWhere('phone', 'N/A');
                });
            } elseif ($filter === 'admins') {
                $countryQuery->admins();
            } elseif ($filter === 'data' || $filter === 'welcome_back') {
                $countryQuery->dataArchive();
            }
        } else {
            $countryQuery->activeDirectory();
        }
        
        $countryCounts = $countryQuery->whereNotNull('country')
                                      ->where('country', '<>', '')
                                      ->where('country', '<>', 'N/A')
                                      ->groupBy('country')
                                      ->selectRaw('country, count(*) as total')
                                      ->pluck('total', 'country');
        $rawCountries = $countryCounts->sortKeys()->all();
        $countries = [];
        foreach ($rawCountries as $name => $count) {
            $continent = self::$countryToContinent[$name] ?? 'Others';
            $countries[$continent][$name] = $count;
        }
        ksort($countries);

        // 3. Get tab counts based on current search & country filter context (BEFORE applying the tab filter)
        $tabCountsQuery = clone $baseQuery;
        if ($request->filled('country')) {
            $tabCountsQuery->where('country', $request->input('country'));
        }

        $allCountQuery = clone $tabCountsQuery;
        $totalAll = $allCountQuery->activeDirectory()->count();

        $adminsQuery = clone $tabCountsQuery;
        $totalAdmins = $adminsQuery->admins()->count();

        $dataQuery = clone $tabCountsQuery;
        $totalData = $dataQuery->dataArchive()->count();

        $withPhoneQuery = clone $tabCountsQuery;
        $totalWithPhone = $withPhoneQuery->whereNotNull('phone')
                                         ->where('phone', '<>', '')
                                         ->where('phone', '<>', 'N/A')
                                         ->count();

        $emailOnlyQuery = clone $tabCountsQuery;
        $totalEmailOnly = $emailOnlyQuery->where(function($q) {
            $q->whereNull('phone')
              ->orWhere('phone', '')
              ->orWhere('phone', 'N/A');
        })->count();

        // Calculate Account Holders, Collaborators, and Teams counts
        $teamMemberIds = \App\SubscriptionTeamMember::where('status', 'accepted')->pluck('member_id')->filter()->unique()->all();
        $teamOwnerIds = User::where('check_subscription', 1)
            ->whereHas('subscription', function($q) {
                $q->where('max_users', '>', 1);
            })->pluck('id')->unique()->all();
        $allTeamUserIds = array_unique(array_merge($teamMemberIds, $teamOwnerIds));

        $accountHoldersQuery = clone $tabCountsQuery;
        $totalAccountHolders = $accountHoldersQuery->whereIn('id', $teamOwnerIds)->count();

        $collaboratorsQuery = clone $tabCountsQuery;
        $totalCollaborators = $collaboratorsQuery->whereIn('id', $teamMemberIds)->count();

        $teamsQuery = clone $tabCountsQuery;
        $totalTeams = $teamsQuery->whereIn('id', $allTeamUserIds)->count();

        // Calculate Ghana tab count
        $ghanaQuery = clone $tabCountsQuery;
        $totalGhana = $ghanaQuery->where('country', 'Ghana')->count();

        // Calculate continent tab counts in a single group-by query
        $continentCountsQuery = clone $tabCountsQuery;
        $dbCountryCounts = $continentCountsQuery->whereNotNull('country')
                                                ->groupBy('country')
                                                ->selectRaw('COALESCE(country, "Unknown") as country_name, count(*) as total')
                                                ->pluck('total', 'country_name')
                                                ->all();

        $continentCounts = [
            'Africa' => 0,
            'Asia' => 0,
            'Europe' => 0,
            'North America' => 0,
            'South America' => 0,
            'Oceania' => 0,
            'Others' => 0
        ];

        foreach ($dbCountryCounts as $cName => $cCount) {
            if ($cName === 'Unknown' || $cName === 'N/A' || $cName === '') {
                $continentCounts['Others'] += $cCount;
            } else {
                $continent = self::$countryToContinent[$cName] ?? 'Others';
                $continentCounts[$continent] += $cCount;
            }
        }

        // 4. Build final query for retrieving paginated users
        $query = clone $tabCountsQuery;
        if ($request->filled('filter')) {
            $filter = $request->input('filter');
            if ($filter === 'admins') {
                $query->admins();
            } elseif ($filter === 'data' || $filter === 'welcome_back') {
                $query->dataArchive();
            } elseif ($filter === 'with_phone') {
                $query->whereNotNull('phone')
                      ->where('phone', '<>', '')
                      ->where('phone', '<>', 'N/A');
            } elseif ($filter === 'email_only') {
                $query->where(function($q) {
                    $q->whereNull('phone')
                      ->orWhere('phone', '')
                      ->orWhere('phone', 'N/A');
                });
            } elseif ($filter === 'account_holders') {
                $query->whereIn('id', $teamOwnerIds);
            } elseif ($filter === 'collaborators') {
                $query->whereIn('id', $teamMemberIds);
            } elseif ($filter === 'teams') {
                $query->whereIn('id', $allTeamUserIds);
            } elseif ($filter === 'Ghana') {
                $query->where('country', 'Ghana');
            } else {
                // Check if it's a continent filter
                $continents = ['Africa', 'Asia', 'Europe', 'North America', 'South America', 'Oceania', 'Others'];
                if (in_array($filter, $continents)) {
                    if ($filter === 'Others') {
                        $knownCountries = array_keys(self::$countryToContinent);
                        $query->where(function($q) use ($knownCountries) {
                            $q->whereNotIn('country', $knownCountries)
                              ->orWhereNull('country')
                              ->orWhere('country', '')
                              ->orWhere('country', 'N/A');
                        });
                    } else {
                        $countriesInContinent = array_keys(array_filter(self::$countryToContinent, function($c) use ($filter) {
                            return $c === $filter;
                        }));
                        $query->whereIn('country', $countriesInContinent);
                    }
                }
            }
        } else {
            $query->activeDirectory();
        }

        $usersQuery = $query->with(['subscription', 'teamMembership.owner', 'teamMembers.member']);
        if (!$request->filled('filter')) {
            $usersQuery->orderByRaw(
                "COALESCE((SELECT COALESCE(owner.reclaimed_at, owner.created_at) FROM subscription_team_members stm JOIN users owner ON owner.id = stm.owner_id WHERE stm.member_id = users.id AND stm.status = 'accepted' LIMIT 1), COALESCE(users.reclaimed_at, users.created_at)) DESC"
            );
        }
        $users = $usersQuery
            ->orderByRaw("COALESCE((SELECT owner_id FROM subscription_team_members WHERE member_id = users.id AND status = 'accepted' LIMIT 1), users.id) DESC")
            ->orderByRaw("CASE WHEN (SELECT 1 FROM subscription_team_members WHERE member_id = users.id AND status = 'accepted' LIMIT 1) IS NULL THEN 0 ELSE 1 END ASC")
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.users.table_data', compact('users'))->render(),
                'totalAll' => $totalAll,
                'totalAdmins' => $totalAdmins,
                'totalData' => $totalData,
                'totalWithPhone' => $totalWithPhone,
                'totalEmailOnly' => $totalEmailOnly,
                'totalAccountHolders' => $totalAccountHolders,
                'totalCollaborators' => $totalCollaborators,
                'totalTeams' => $totalTeams,
                'totalGhana' => $totalGhana,
                'continentCounts' => $continentCounts,
                'countries' => $countries
            ]);
        }

        return view('admin.users.index', compact('users', 'totalAll', 'totalAdmins', 'totalData', 'totalWithPhone', 'totalEmailOnly', 'totalAccountHolders', 'totalCollaborators', 'totalTeams', 'totalGhana', 'continentCounts', 'countries'));
    }

    public function continentsPreview(Request $request)
    {
        // 1. Get all unique countries and their total user counts
        $countryCounts = User::groupBy('country')
                             ->selectRaw('COALESCE(country, "Unknown") as country_name, count(*) as total')
                             ->pluck('total', 'country_name')
                             ->all();

        // 2. Fetch users based on filters
        $query = User::query();

        // If "Show Flagged Only" is active (default)
        $showFlaggedOnly = $request->input('flagged_only', '1') === '1';
        
        if ($showFlaggedOnly) {
            $query->where(function($q) {
                // Heuristic for invalid emails: must not match '%_@_%._%'
                $q->where('email', 'not like', '%_@_%._%')
                  // Or match dummy domains
                  ->orWhere('email', 'like', '%@example.com')
                  ->orWhere('email', 'like', '%@test.com')
                  ->orWhere('email', 'like', '%@dummy.com')
                  ->orWhere('email', 'like', '%@domain.com')
                  ->orWhere('email', 'like', '%@mailinator.com');
            });
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('lname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Fetch filtered users
        $filteredUsers = $query->orderBy('name', 'asc')->get();

        // 3. Group the filtered users by Continent -> Country
        $groupedData = [];
        
        // Initialize continents
        $continents = ['Africa', 'Asia', 'Europe', 'North America', 'South America', 'Oceania', 'Others'];
        foreach ($continents as $c) {
            $groupedData[$c] = [];
        }

        foreach ($filteredUsers as $user) {
            $country = $user->country ?: 'Unknown';
            if ($country === 'N/A') {
                $country = 'Unknown';
            }
            $continent = self::$countryToContinent[$country] ?? 'Others';
            
            if (!isset($groupedData[$continent][$country])) {
                $groupedData[$continent][$country] = [
                    'total_count' => $countryCounts[$country] ?? 0,
                    'users' => []
                ];
            }
            
            // Add custom flag to user indicating why it's flagged
            $user->is_invalid_email = false;
            $email = $user->email;
            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                $user->is_invalid_email = true;
                $user->flag_reason = 'Invalid format';
            } else {
                $dummyDomains = ['example.com', 'test.com', 'dummy.com', 'domain.com', 'mailinator.com'];
                foreach ($dummyDomains as $domain) {
                    if (strpos($email, '@' . $domain) !== false) {
                        $user->is_invalid_email = true;
                        $user->flag_reason = 'Dummy domain';
                        break;
                    }
                }
            }

            $groupedData[$continent][$country]['users'][] = $user;
        }

        // Sort countries alphabetically within each continent and remove empty countries
        foreach ($groupedData as $continent => &$countriesList) {
            if (count($countriesList) > 0) {
                ksort($countriesList);
            } else {
                unset($groupedData[$continent]);
            }
        }

        // 4. Calculate total flagged count for stats card
        $totalFlaggedCount = User::where(function($q) {
                $q->where('email', 'not like', '%_@_%._%')
                  ->orWhere('email', 'like', '%@example.com')
                  ->orWhere('email', 'like', '%@test.com')
                  ->orWhere('email', 'like', '%@dummy.com')
                  ->orWhere('email', 'like', '%@domain.com')
                  ->orWhere('email', 'like', '%@mailinator.com');
            })->count();

        $totalUsersCount = User::count();

        return view('admin.users.continents_preview', compact(
            'groupedData', 
            'totalUsersCount', 
            'totalFlaggedCount', 
            'showFlaggedOnly'
        ));
    }

    public function export(Request $request)
    {
        $segment = $request->input('segment', 'all');
        $columns = $request->input('columns', ['name', 'email', 'phone', 'country', 'subscription_status', 'created_at']);

        $query = User::query();

        switch ($segment) {
            case 'admins':
                $query->admins();
                break;
            case 'data':
            case 'welcome_back':
                $query->dataArchive();
                break;
            case 'with_phone':
                $query->whereNotNull('phone')
                      ->where('phone', '<>', '')
                      ->where('phone', '<>', 'N/A');
                break;
            case 'email_only':
                $query->where(function($q) {
                    $q->whereNull('phone')
                      ->orWhere('phone', '')
                      ->orWhere('phone', 'N/A');
                });
                break;
            case 'ghana_all':
                $query->where('country', 'Ghana');
                break;
            case 'ghana_phone':
                $query->where('country', 'Ghana')
                      ->whereNotNull('phone')
                      ->where('phone', '<>', '')
                      ->where('phone', '<>', 'N/A');
                break;
            case 'ghana_email':
                $query->where('country', 'Ghana')
                      ->where(function($q) {
                          $q->whereNull('phone')
                            ->orWhere('phone', '')
                            ->orWhere('phone', 'N/A');
                      });
                break;
            case 'all':
            default:
                $query->activeDirectory();
                break;
        }

        $users = $query->with('subscription')->orderBy('created_at', 'desc')->get();

        $fileName = 'users_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($users, $columns) {
            $file = fopen('php://output', 'w');
            
            // CSV Header Row
            $csvHeader = [];
            foreach ($columns as $col) {
                $csvHeader[] = ucwords(str_replace('_', ' ', $col));
            }
            fputcsv($file, $csvHeader);

            // CSV Data Rows
            foreach ($users as $user) {
                $row = [];
                foreach ($columns as $col) {
                    if ($col === 'name') {
                        $row[] = $user->name . ' ' . $user->lname;
                    } elseif ($col === 'subscription_status') {
                        $planName = $user->getSubscriptionPlanName();
                        if ($user->subscription_expiry && Carbon::parse($user->subscription_expiry)->isFuture()) {
                            $row[] = $planName ? "Active ({$planName})" : 'Active';
                        } else {
                            $row[] = $planName ? "Inactive ({$planName})" : 'Inactive';
                        }
                    } elseif ($col === 'subscription_plan') {
                        $row[] = $user->getSubscriptionPlanName() ?? 'None';
                    } elseif ($col === 'created_at') {
                        $row[] = $user->created_at ? $user->created_at->format('Y-m-d H:i:s') : 'N/A';
                    } else {
                        $row[] = $user->{$col} ?? 'N/A';
                    }
                }
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function edit($id)
    {
        User::ensureAdminRbacColumns();
        $user = User::with('subscription')->findOrFail($id);

        if ($user->isAdmin() && !auth()->user()->isSuperAdmin()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Only the Main Super Admin can edit administrator accounts.');
        }

        $subscriptions = Subscription::orderBy('price', 'asc')->get();
        return view('admin.users.edit', compact('user', 'subscriptions'));
    }

    public function update(Request $request, $id)
    {
        User::ensureAdminRbacColumns();
        $user = User::findOrFail($id);
        $actorIsSuper = auth()->check() && auth()->user()->isSuperAdmin();

        if ($user->isAdmin() && !$actorIsSuper) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Only the Main Super Admin can update administrator accounts.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'institution' => 'nullable|string|max:255',
            'id_card_no' => 'nullable|string|max:100',
            'year_of_completion' => 'nullable|digits:4|integer|min:1950|max:2050',
            'role_id' => 'required|integer',
            'admin_role' => 'nullable|string|max:60',
            'admin_status' => 'nullable|in:active,suspended,blocked',
            'subscription_id' => 'nullable|exists:subscriptions,id',
            'subscription_expiry' => 'nullable|date',
        ]);

        $newRoleId = (int) $request->role_id;
        if (!$actorIsSuper && $newRoleId === 1) {
            $newRoleId = (int) ($user->role_id ?: 2);
        }
        if ($user->isSuperAdmin()) {
            $newRoleId = 1;
        }

        $updateData = [
            'name' => $request->name,
            'lname' => $request->lname,
            'email' => $request->email,
            'phone' => $request->phone,
            'country' => $request->country,
            'institution' => $request->has('institution') ? $request->institution : $user->institution,
            'id_card_no' => $request->has('id_card_no') ? $request->id_card_no : $user->id_card_no,
            'year_of_completion' => $request->has('year_of_completion') ? $request->year_of_completion : $user->year_of_completion,
            'role_id' => $newRoleId,
            'subscription_id' => $request->subscription_id ?: null,
            'check_subscription' => $request->has('check_subscription') ? 1 : 0,
            'subscription_expiry' => $request->filled('subscription_expiry') ? Carbon::parse($request->subscription_expiry) : null,
        ];

        if ($actorIsSuper && !$user->isSuperAdmin()) {
            if ($newRoleId === 1) {
                $requestedAdminRole = $request->input('admin_role', $user->admin_role ?: 'administrator');
                $updateData['admin_role'] = array_key_exists($requestedAdminRole, User::ADMIN_ROLE_PRESETS)
                    ? $requestedAdminRole
                    : 'administrator';
                $updateData['registration_locked'] = true;
            } else {
                $updateData['admin_role'] = null;
                $updateData['admin_permissions'] = null;
            }

            if ($request->filled('admin_status')) {
                $updateData['admin_status'] = $request->input('admin_status');
                if ($updateData['admin_status'] === User::ADMIN_STATUS_ACTIVE) {
                    $updateData['status_reason'] = null;
                }
            }
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $actor = auth()->user();

        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete your own account.');
        }

        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.users.index')->with('error', 'The Main Super Admin account is protected and cannot be deleted.');
        }

        if ($user->isAdmin() && (!$actor || !$actor->isSuperAdmin())) {
            return redirect()->route('admin.users.index')->with('error', 'Only the Main Super Admin can delete administrator accounts.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $idsJson = $request->input('ids');
        $ids = json_decode($idsJson, true);

        if (!is_array($ids) || empty($ids)) {
            return redirect()->route('admin.users.index')->with('error', 'No users selected for deletion.');
        }

        $actorIsSuper = auth()->check() && auth()->user()->isSuperAdmin();

        $protectedQuery = $actorIsSuper
            ? User::whereRaw('LOWER(TRIM(email)) = ?', [User::SUPER_ADMIN_EMAIL])
            : User::admins();

        $protectedIds = $protectedQuery->pluck('id')->toArray();
        $protectedIds[] = auth()->id();

        $safeIds = array_diff($ids, $protectedIds);
        if (empty($safeIds)) {
            return redirect()->route('admin.users.index')->with('error', 'Protected admin accounts cannot be deleted.');
        }

        User::whereIn('id', $safeIds)->delete();

        return redirect()->route('admin.users.index')->with('success', 'Selected users deleted successfully.');
    }

    /**
     * Impersonate a specific user (Admin logs in as user)
     */
    public function impersonate($id)
    {
        $targetUser = User::findOrFail($id);

        if ($targetUser->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot impersonate your own account.');
        }

        if ($targetUser->isSuperAdmin()) {
            return redirect()->back()->with('error', 'The Main Super Admin account cannot be impersonated.');
        }

        // Store original admin ID in session
        session()->put('impersonated_by', auth()->id());
        session()->put('impersonated_admin_name', auth()->user()->name);

        \Auth::loginUsingId($targetUser->id);

        return redirect('/home')->with('success', "You are now impersonating {$targetUser->name} {$targetUser->lname}.");
    }

    /**
     * Leave impersonation and return to Admin account
     */
    public function leaveImpersonation()
    {
        if (!session()->has('impersonated_by')) {
            return redirect('/home');
        }

        $adminId = session()->pull('impersonated_by');
        session()->forget('impersonated_admin_name');

        \Auth::loginUsingId($adminId);

        return redirect()->route('admin.users.index')->with('success', 'You have returned to your Admin session.');
    }

    /**
     * Super Admin quick demo duration override from Users Management.
     */
    public function updateDemoDuration(Request $request, $id)
    {
        User::ensureDemoOverrideColumns();

        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            abort(403, 'Only the Main Super Admin can modify user demo durations.');
        }

        $targetUser = User::findOrFail($id);
        if ($targetUser->isAdmin()) {
            return redirect()->back()->with('error', 'Administrator accounts already have unrestricted platform access.');
        }

        $message = $this->applyDemoDurationUpdate($targetUser, $request);

        return redirect()->back()->with('success', $message);
    }

    /**
     * Super Admin demo duration override from the impersonated user's dashboard banner.
     */
    public function updateImpersonatedDemoDuration(Request $request)
    {
        User::ensureDemoOverrideColumns();

        if (!session()->has('impersonated_by')) {
            abort(403, 'Impersonation session not found.');
        }

        $impersonator = User::find(session('impersonated_by'));
        if (!$impersonator || !$impersonator->isSuperAdmin()) {
            abort(403, 'Only the Main Super Admin can update demo durations from impersonation mode.');
        }

        $targetUser = auth()->user();
        if (!$targetUser || $targetUser->isAdmin()) {
            return redirect()->back()->with('error', 'Unable to modify demo duration for this account.');
        }

        $message = $this->applyDemoDurationUpdate($targetUser, $request);

        return redirect()->back()->with('success', $message);
    }

    /**
     * Validate request input and apply the demo duration update to the target user.
     */
    protected function applyDemoDurationUpdate(User $targetUser, Request $request): string
    {
        $request->validate([
            'mode' => 'required|in:add,set,expire',
            'days' => 'required_unless:mode,expire|nullable|integer|min:1|max:3650',
        ]);

        $mode = (string) $request->input('mode');
        $days = (int) $request->input('days', 0);

        $targetUser->grantOrUpdateDemoDays($days, $mode);
        $targetUser->refresh();

        $fullName = trim("{$targetUser->name} {$targetUser->lname}") ?: $targetUser->email;

        if ($mode === 'expire') {
            return "Demo access for {$fullName} has been marked as expired.";
        }

        $endDate = $targetUser->getDemoEndDate();
        $remaining = $targetUser->demoRemainingDays();
        $untilText = $endDate ? $endDate->format('M d, Y') : 'N/A';

        if ($mode === 'add') {
            return "Increased {$fullName}'s demo by {$days} day(s). Now active with {$remaining} day(s) remaining (until {$untilText}).";
        }

        return "Updated {$fullName}'s demo duration to {$remaining} day(s) remaining (until {$untilText}).";
    }

    /**
     * Resend the email verification link to an unconfirmed user.
     */
    public function resendVerification($id)
    {
        $targetUser = User::findOrFail($id);

        if ($targetUser->hasVerifiedEmail()) {
            return redirect()->back()->with('success', "{$targetUser->email} is already confirmed.");
        }

        if (!filter_var((string) $targetUser->email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'This user does not have a valid email address.');
        }

        try {
            $targetUser->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            logger()->warning("Failed to resend verification email to {$targetUser->email}: " . $e->getMessage());

            return redirect()->back()->with('error', "Failed to send confirmation link to {$targetUser->email}: " . $e->getMessage());
        }

        return redirect()->back()->with('success', "Confirmation link resent to {$targetUser->email}.");
    }
}
