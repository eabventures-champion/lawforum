<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Subscription;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of subscriptions separated by user role (Students, Researchers, Lawyers).
     */
    public function index(Request $request)
    {
        $roleMeta = Subscription::roleMeta();
        $validRoles = Subscription::validRoles();
        $allSubscriptions = Subscription::orderBy('price', 'asc')->get();

        $unassignedPlans = $allSubscriptions->whereNull('target_role')->values();
        $unassignedCount = $unassignedPlans->count();

        $requestedRole = strtolower(trim((string) $request->query('role', Subscription::ROLE_STUDENT)));
        if ($requestedRole === 'unassigned' && $unassignedCount > 0) {
            $activeRole = 'unassigned';
        } elseif (in_array($requestedRole, $validRoles, true)) {
            $activeRole = $requestedRole;
        } else {
            $activeRole = Subscription::ROLE_STUDENT;
        }

        $roleSummaries = [];
        foreach ($validRoles as $rKey) {
            $plansForRole = $allSubscriptions->where('target_role', $rKey)->values();
            $activeCount = $plansForRole->where('is_active', true)->count();
            $minPrice = $plansForRole->min('price');
            $maxPrice = $plansForRole->max('price');
            $currency = $plansForRole->first()->currency ?? 'GHS';

            $roleSummaries[$rKey] = [
                'meta' => $roleMeta[$rKey],
                'total' => $plansForRole->count(),
                'active' => $activeCount,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'currency' => $currency,
                'plans' => $plansForRole,
            ];
        }

        $activeSubscriptions = $activeRole === 'unassigned'
            ? $unassignedPlans
            : ($roleSummaries[$activeRole]['plans'] ?? collect());

        return view('admin.subscriptions.index', compact(
            'activeRole',
            'roleMeta',
            'roleSummaries',
            'activeSubscriptions',
            'unassignedCount'
        ));
    }

    /**
     * Show the form for creating a new subscription plan.
     */
    public function create(Request $request)
    {
        $requestedRole = strtolower(trim((string) $request->query('role', Subscription::ROLE_STUDENT)));
        $selectedRole = in_array($requestedRole, Subscription::validRoles(), true)
            ? $requestedRole
            : Subscription::ROLE_STUDENT;
        $roleMeta = Subscription::roleMeta();

        return view('admin.subscriptions.create', compact('selectedRole', 'roleMeta'));
    }

    /**
     * Store a newly created subscription plan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:191',
            'target_role' => 'required|in:student,researcher,lawyer',
            'currency' => 'nullable|string|max:10',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'duration_text' => 'nullable|string|max:100',
            'no_downloads' => 'required|integer|min:0',
            'max_users' => 'required|integer|min:1',
            'highlight_text' => 'nullable|string|max:191',
            'badge' => 'nullable|string|max:50',
            'button_text' => 'nullable|string|max:100',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string',
            'general_notes' => 'nullable|string',
            'specific_notes' => 'nullable|string',
            'is_popular' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'is_button_disabled' => 'nullable|boolean',
        ]);

        $validated['target_role'] = !empty($validated['target_role']) ? $validated['target_role'] : null;
        $validated['currency'] = !empty($validated['currency']) ? trim($validated['currency']) : 'GHS';
        $validated['button_text'] = !empty($validated['button_text']) ? trim($validated['button_text']) : 'Subscribe Now';
        $validated['is_active'] = $request->has('is_active');
        $validated['is_popular'] = $request->has('is_popular');
        $validated['is_button_disabled'] = $request->has('is_button_disabled');

        // Clean features array
        $rawFeatures = $request->input('features', []);
        if (is_array($rawFeatures)) {
            $cleaned = array_values(array_filter(array_map('trim', $rawFeatures), function ($item) {
                return $item !== '' && $item !== null;
            }));
            $validated['features'] = $cleaned;
            
            // Keep legacy fields populated for backward compatibility
            if (empty($validated['general_notes']) && isset($cleaned[0])) {
                $validated['general_notes'] = $cleaned[0];
            }
            if (empty($validated['specific_notes']) && isset($cleaned[1])) {
                $validated['specific_notes'] = $cleaned[1];
            }
        }

        // If this plan is marked as popular, clear is_popular on other plans in the same role group
        if ($validated['is_popular']) {
            $popularQuery = Subscription::where('is_popular', true);
            if ($validated['target_role'] !== null) {
                $popularQuery->where('target_role', $validated['target_role']);
            } else {
                $popularQuery->whereNull('target_role');
            }
            $popularQuery->update(['is_popular' => false]);
        }

        Subscription::create($validated);

        $roleLabel = Subscription::roleMeta($validated['target_role'])['label'];

        return redirect()->route('admin.subscriptions.index', ['role' => $validated['target_role']])
            ->with('success', "{$roleLabel} subscription plan created successfully.");
    }

    /**
     * Show the form for editing the specified subscription plan.
     */
    public function edit(Subscription $subscription)
    {
        $roleMeta = Subscription::roleMeta();
        return view('admin.subscriptions.edit', compact('subscription', 'roleMeta'));
    }

    /**
     * Update the specified subscription plan.
     */
    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'type' => 'required|string|max:191',
            'target_role' => 'required|in:student,researcher,lawyer',
            'currency' => 'nullable|string|max:10',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'duration_text' => 'nullable|string|max:100',
            'no_downloads' => 'required|integer|min:0',
            'max_users' => 'required|integer|min:1',
            'highlight_text' => 'nullable|string|max:191',
            'badge' => 'nullable|string|max:50',
            'button_text' => 'nullable|string|max:100',
            'features' => 'nullable|array',
            'features.*' => 'nullable|string',
            'general_notes' => 'nullable|string',
            'specific_notes' => 'nullable|string',
            'is_popular' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'is_button_disabled' => 'nullable|boolean',
        ]);

        $validated['target_role'] = !empty($validated['target_role']) ? $validated['target_role'] : null;
        $validated['currency'] = !empty($validated['currency']) ? trim($validated['currency']) : 'GHS';
        $validated['button_text'] = !empty($validated['button_text']) ? trim($validated['button_text']) : 'Subscribe Now';
        $validated['is_active'] = $request->has('is_active');
        $validated['is_popular'] = $request->has('is_popular');
        $validated['is_button_disabled'] = $request->has('is_button_disabled');

        // Clean features array
        $rawFeatures = $request->input('features', []);
        if (is_array($rawFeatures)) {
            $cleaned = array_values(array_filter(array_map('trim', $rawFeatures), function ($item) {
                return $item !== '' && $item !== null;
            }));
            $validated['features'] = $cleaned;

            // Keep legacy fields populated for backward compatibility
            if (isset($cleaned[0])) {
                $validated['general_notes'] = $cleaned[0];
            }
            if (isset($cleaned[1])) {
                $validated['specific_notes'] = $cleaned[1];
            }
        }

        if ($validated['is_popular']) {
            $popularQuery = Subscription::where('id', '!=', $subscription->id)
                ->where('is_popular', true);
            if ($validated['target_role'] !== null) {
                $popularQuery->where('target_role', $validated['target_role']);
            } else {
                $popularQuery->whereNull('target_role');
            }
            $popularQuery->update(['is_popular' => false]);
        }

        $subscription->update($validated);

        $roleLabel = Subscription::roleMeta($validated['target_role'])['label'];

        return redirect()->route('admin.subscriptions.index', ['role' => $validated['target_role']])
            ->with('success', "{$roleLabel} subscription plan updated successfully.");
    }

    /**
     * Toggle active status.
     */
    public function toggleStatus(Subscription $subscription)
    {
        $subscription->is_active = !$subscription->is_active;
        $subscription->save();

        return redirect()->back()
            ->with('success', 'Plan status updated to ' . ($subscription->is_active ? 'Active' : 'Inactive') . '.');
    }

    /**
     * Toggle individual Subscribe Now button disabled status.
     */
    public function toggleButton(Subscription $subscription)
    {
        $subscription->is_button_disabled = !$subscription->is_button_disabled;
        $subscription->save();

        return redirect()->back()
            ->with('success', 'Subscribe button for "' . $subscription->type . '" is now ' . ($subscription->is_button_disabled ? 'Disabled' : 'Enabled') . '.');
    }

    /**
     * Batch toggle Subscribe Now buttons (role-scoped when target_role is given).
     */
    public function toggleAllButtons(Request $request)
    {
        $disable = $request->input('action') === 'disable';
        $targetRole = strtolower(trim((string) $request->input('target_role', '')));

        if (in_array($targetRole, Subscription::validRoles(), true)) {
            Subscription::where('target_role', $targetRole)->update(['is_button_disabled' => $disable]);
            $roleLabel = Subscription::roleMeta($targetRole)['label'];
            $msg = $disable
                ? "All {$roleLabel} \"Subscribe Now\" buttons have been disabled."
                : "All {$roleLabel} \"Subscribe Now\" buttons have been enabled.";
        } else {
            Subscription::query()->update(['is_button_disabled' => $disable]);
            $msg = $disable
                ? 'All "Subscribe Now" buttons have been disabled.'
                : 'All "Subscribe Now" buttons have been enabled.';
        }

        return redirect()->back()->with('success', $msg);
    }

    /**
     * Remove the specified subscription plan.
     */
    public function destroy(Subscription $subscription)
    {
        $role = $subscription->target_role ?: Subscription::ROLE_STUDENT;
        $subscription->delete();

        return redirect()->route('admin.subscriptions.index', ['role' => $role])
            ->with('success', 'Subscription plan deleted successfully.');
    }
}
