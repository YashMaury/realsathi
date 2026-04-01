<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Model;

class UserPricing extends Model
{
    // Table associated with the model
    protected $table = 'user_pricing';

    // Allow mass assignment for the following fields
    protected $fillable = [
        'by_role',
        'pricing',
        'created_at',
        'updated_at',
    ];

    // Specify that the 'roles', 'headers', and 'request_params' fields are JSON columns
    protected $casts = [
        'pricing' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

}
