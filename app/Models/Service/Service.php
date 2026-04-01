<?php

namespace App\Models\Service;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // use HasFactory;

    // Table associated with the model
    protected $table = 'services';

    // Allow mass assignment for the following fields
    protected $fillable = [
        'service_name',
        'link',
        'service',
        'roles',
        'permissions',
        'commission',
        'pricing',
        'extras',
        'status',
    ];

    // Specify that the 'roles', 'headers', and 'request_params' fields are JSON columns
    protected $casts = [
        'roles' => 'array',
        'commission' => 'array',
        'permissions' => 'array',
        'pricing' => 'array',
        'extras' => 'array',
    ];

    public static function getsinglePriceByServiceName(string $serviceName)
    {
        $role = auth()->user()->getRoleNames()->first();

        return self::where('service', '=', $serviceName)
            ->first()
            ->pricing;
    }
    public static function getsingleCommissionByServiceName(string $serviceName)
    {
        $role = auth()->user()->getRoleNames()->first();

        return self::where('service', '=', $serviceName)
            ->first()
            ->commission[$role] ?? 0;
    }
    public static function getsingleAmountByServiceName(string $serviceName)
    {
        return self::getsinglePriceByServiceName($serviceName) - self::getsingleCommissionByServiceName($serviceName);
    }

    public static function getServiceResponsesByName($serviceName)
    {
        $service = Service::where('service', '=', $serviceName)->first();

        if (!$service) {
            return collect(); // empty collection if service not found
        }

        return ServiceResponse::where('service_id', '=', $service->id)
            ->where('application_no', '!=', 'Failed')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
    }

}
