<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    // Shows the list of users
    public function index()
    {
        // Fetch all users EXCEPT the currently logged-in Admin
        $users = User::where('id', '!=', auth()->id())->get();
        return view('admin.dashboard', compact('users'));
    }

    // Saves the checkbox changes
    public function updatePermissions(Request $request, User $user)
    {
        // Update the user's row in the database based on the checkboxes
        $user->update([
            'can_use_device1' => $request->has('can_use_device1'),
            'can_use_device2' => $request->has('can_use_device2'),
        ]);

        return back()->with('status', $user->name . '\'s permissions have been updated!');
    }
}