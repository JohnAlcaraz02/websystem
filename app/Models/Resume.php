<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_picture',
        'name',
        'address',
        'phone',
        'email',
        'objective',
        'skills',
        'university',
        'degree',
        'graduation',
        'projects',
        'workshops',
        'organizations',
    ];

    protected $casts = [
        'skills' => 'array',
        'projects' => 'array',
        'workshops' => 'array',
        'organizations' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the profile picture URL
     */
    public function getProfilePictureUrlAttribute()
    {
        if ($this->profile_picture) {
            return Storage::url($this->profile_picture);
        }
        // Return default avatar if no picture
        return asset('images/default-avatar.png');
    }
}