<?php

namespace App\Models\Service;

use App\Models\Api\Api;
use App\Models\User;
use Bavix\Wallet\Models\Transaction;
use Illuminate\Database\Eloquent\Model;

class ServiceResponse extends Model
{
    // use HasFactory;

    // Table associated with the model
    protected $table = 'services_responses';

    // Allow mass assignment for the following fields
    protected $fillable = [
        'user_id',         // Foreign key to the APIs table
        'service_id',        // Slusg of the API
        'parameter', // Parameters used in the API request
        'response_data',  // Stores the response from the API
        'extras',  // Stores the response from the API
        'metadata',  // Stores the response from the API
        'application_no', // Application number
        'status_code',    // HTTP status code of the response
    ];

    // Specify that the 'response_data', 'headers', and 'request_params' fields are JSON columns
    protected $casts = [
        'parameter' => 'array',
        'response_data' => 'array',
        'extras' => 'array',
        'metadata' => 'array',
        'status_code' => 'integer',
    ];

    /**
     * Get the API associated with the response.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');  // Define the relationship with the User model
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'meta->order_id', 'application_no');  // Define the relationship with the Transaction model
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }
}
