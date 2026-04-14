<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApplianceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// EMAIL 2FA VERIFICATION ROUTES
Route::middleware('auth')->group(function () {
    
    // Shows the input form
    Route::get('/verify-2fa', function () {
        // If they don't have a code pending, send them straight to the dashboard
        if (!auth()->user()->two_factor_code) {
            return redirect()->route('dashboard');
        }
        return view('profile.two-factor'); 
    })->name('2fa.verify');

    // Checks the code they typed
    Route::post('/verify-2fa', function (Illuminate\Http\Request $request) {
        $request->validate(['code' => 'required|numeric']);
        $user = auth()->user();

        // If code matches AND isn't expired
        if ($request->code == $user->two_factor_code && now()->lessThanOrEqualTo($user->two_factor_expires_at)) {
            $user->resetTwoFactorCode(); // Wipe it from DB
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['code' => 'The code is invalid or has expired.']);
    })->name('2fa.check');
});

// 2. THE PROTECTED DASHBOARD & APPLIANCE ROUTES
// We added '2fa' here to enforce the check!
Route::middleware(['auth', 'verified', 'email.2fa'])->group(function () {
    Route::get('/', function () {
        return view('welcome');
    })->name('dashboard');

    Route::post('/device1/on', [ApplianceController::class, 'turnOn1'])->name('d1.on');
    Route::post('/device1/off', [ApplianceController::class, 'turnOff1'])->name('d1.off');
    
    Route::post('/device2/on', [ApplianceController::class, 'turnOn2'])->name('d2.on');
    Route::post('/device2/off', [ApplianceController::class, 'turnOff2'])->name('d2.off');
});

// 3. Default Breeze Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\AdminController;

// THE SECURE ADMIN VAULT
Route::middleware(['auth', 'verified', 'email.2fa'])->group(function () {
    
    Route::get('/admin', function () {
        // Hard Bouncer: If you aren't the admin, you get a 403 Forbidden error.
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }
        return app(AdminController::class)->index();
    })->name('admin.dashboard');

    Route::post('/admin/users/{user}/permissions', function (Illuminate\Http\Request $request, App\Models\User $user) {
        if (!auth()->user()->is_admin) {
            abort(403, 'Unauthorized action.');
        }
        return app(AdminController::class)->updatePermissions($request, $user);
    })->name('admin.permissions.update');

});

require __DIR__.'/auth.php';