<?php

namespace App\Models\Service;

use App\Models;
use Illuminate\Database\Eloquent\Model;

class Pricing extends Model
{
    protected $table = 'service_pricing';
    protected $fillable = [
        'for_service',
        'commission',
    ];

    public static function getDefaultPrice($for_service)
    {
        return Service::all()
            ->where('service', '=', $for_service)
            ->first()
            ->pricing;
    }
}
