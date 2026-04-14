<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail 
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'two_factor_code',        // <--- Added for Email OTP
        'two_factor_expires_at',  // <--- Added for Email OTP
        'is_admin',
        'can_use_device1',
        'can_use_device2',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- EMAIL 2FA HELPER METHODS ---

    /**
     * Generates a new 6-digit code and sets a 10-minute expiration.
     */
    public function generateTwoFactorCode()
    {
        $this->timestamps = false; 
        $this->two_factor_code = rand(100000, 999999); 
        $this->two_factor_expires_at = now()->addMinutes(10); 
        $this->save();

        // THIS IS THE NEW LINE: Send the email!
        $this->notify(new \App\Notifications\SendTwoFactorCode());
    }

    /**
     * Wipes the code from the database once it has been used successfully.
     */
    public function resetTwoFactorCode()
    {
        $this->timestamps = false;
        $this->two_factor_code = null;
        $this->two_factor_expires_at = null;
        $this->save();
    }
}