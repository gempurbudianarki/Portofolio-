<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'full_name',
        'title',
        'bio',
        'short_bio',
        'avatar',
        'hero_image',
        'email',
        'phone',
        'location',
        'website_url',
        'github_url',
        'linkedin_url',
        'twitter_url',
        'cv_url',
        'available_status',
        'education',
        'organizations',
        'github_secondary_url',
    ];

    protected $casts = [
        'education' => 'array',
        'organizations' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
