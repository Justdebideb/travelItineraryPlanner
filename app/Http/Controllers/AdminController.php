<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Itinerary;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    /**
     * Display a listing of users.
     *
     * @return \Illuminate\View\View
     */
    public function users(Request $request)
    {
        $query = User::query()
            ->when($request->search, function($q, $search) {
                return $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($request->role, function($q, $role) {
                return $q->where('role', $role);
            });

        $users = $query->latest()->paginate(20);

        return view('admin.users', compact('users'));
    }

    /**
     * Display admin dashboard with statistics.
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_itineraries' => Itinerary::count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'traveler_users' => User::where('role', 'traveler')->count(),
            'viewer_users' => User::where('role', 'viewer')->count(),
            'active_users' => User::where('is_active', true)->count(),
            'inactive_users' => User::where('is_active', false)->count(),
        ];

        $recentUsers = User::latest()->limit(5)->get();
        $recentItineraries = Itinerary::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentItineraries'));
    }

    /**
     * Toggle user active status.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function toggleUserStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', "User status updated successfully.");
    }

    /**
     * Change user role.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function changeUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,traveler,viewer',
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', "User role updated successfully.");
    }

    /**
     * Delete a user.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }
}
