<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Logged in successfully!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show admin register form
     */
    public function showRegisterForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.register');
    }

    /**
     * Handle admin registration
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
        ]);

        $admin = Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'status' => true,
        ]);

        Auth::guard('admin')->login($admin);
        return redirect()->route('admin.dashboard')->with('success', 'Registered successfully!');
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();
        $adminCount = Admin::count();
        $activeAdmins = Admin::where('status', true)->count();
        $inactiveAdmins = Admin::where('status', false)->count();

        return view('admin.dashboard', compact('admin', 'adminCount', 'activeAdmins', 'inactiveAdmins'));
    }

    /**
     * Show list of all admins
     */
    public function index()
    {
        $admins = Admin::paginate(10);
        return view('admin.list', compact('admins'));
    }

    /**
     * Show admin create form
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store new admin
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'status' => 'boolean',
        ]);

        Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'status' => $request->has('status'),
        ]);

        return redirect()->route('admin.list')->with('success', 'Admin created successfully!');
    }

    /**
     * Show admin edit form
     */
    public function edit(Admin $admin)
    {
        return view('admin.edit', compact('admin'));
    }

    /**
     * Update admin details
     */
    public function update(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'phone' => 'nullable|string|max:20',
            'status' => 'boolean',
        ]);

        $admin->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'status' => $request->has('status'),
        ]);

        return redirect()->route('admin.list')->with('success', 'Admin updated successfully!');
    }

    /**
     * Update admin password
     */
    public function updatePassword(Request $request, Admin $admin)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.list')->with('success', 'Password updated successfully!');
    }

    /**
     * Delete admin
     */
    public function destroy(Admin $admin)
    {
        // Prevent deleting the last admin
        if (Admin::count() <= 1) {
            return back()->with('error', 'Cannot delete the last admin!');
        }

        // Prevent deleting yourself
        if ($admin->id === Auth::guard('admin')->id()) {
            return back()->with('error', 'You cannot delete your own account!');
        }

        $admin->delete();
        return redirect()->route('admin.list')->with('success', 'Admin deleted successfully!');
    }

    /**
     * Toggle admin status
     */
    public function toggleStatus(Admin $admin)
    {
        $admin->update(['status' => !$admin->status]);
        return back()->with('success', 'Admin status updated successfully!');
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully!');
    }

    /**
     * Show admin profile
     */
    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Update admin profile
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($admin->image && Storage::disk('public')->exists($admin->image)) {
                Storage::disk('public')->delete($admin->image);
            }
            
            // Store new image
            $imagePath = $request->file('image')->store('admins', 'public');
            $validated['image'] = $imagePath;
        }

        $admin->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Upload admin image
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $admin = Auth::guard('admin')->user();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($admin->image && Storage::disk('public')->exists($admin->image)) {
                Storage::disk('public')->delete($admin->image);
            }
            
            // Store new image
            $imagePath = $request->file('image')->store('admins', 'public');
            $admin->update(['image' => $imagePath]);

            return back()->with('success', 'Profile image updated successfully!');
        }

        return back()->with('error', 'No image provided!');
    }
};
