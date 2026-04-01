<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Model;

class Announcements extends Model
{
    // Table associated with the model
    protected $table = 'announcements';

    // Allow mass assignment for the following fields
    protected $fillable = [
        'type',
        'description',
        'status',
        'created_at',
        'updated_at',
    ];

    // Specify that the 'roles', 'headers', and 'request_params' fields are JSON columns
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
