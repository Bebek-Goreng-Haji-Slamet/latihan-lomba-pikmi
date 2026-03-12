<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FoodDonation;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display user management page (admin only).
     */
    public function users(Request $request): View
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $query = User::withCount('foodDonations');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'donator' => User::where('role', 'donator')->count(),
            'total_donations' => FoodDonation::count(),
        ];

        return view('admin.users', compact('users', 'stats'));
    }

    /**
     * Update user role (admin only).
     */
    public function updateUserRole(Request $request, string $id): RedirectResponse
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk melakukan aksi ini.');
        }

        $user = User::findOrFail($id);

        // Prevent admin from changing their own role
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa mengubah role Anda sendiri.');
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,donator',
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('success', "Role user {$user->name} berhasil diubah menjadi {$validated['role']}.");
    }

    /**
     * Delete user (admin only).
     */
    public function deleteUser(string $id): RedirectResponse
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk melakukan aksi ini.');
        }

        $user = User::findOrFail($id);

        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $userName = $user->name;
        $user->delete();

        return back()->with('success', "User {$userName} berhasil dihapus.");
    }
}
