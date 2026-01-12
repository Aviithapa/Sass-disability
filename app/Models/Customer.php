<?php

namespace App\Models;

use App\Enums\CustomerStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Customer extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, LogsActivity;

    /**
     * Mass assignable attributes
     */
    protected $fillable = ['name', 'email', 'phone', 'website', 'address', 'province_id', 'district_id', 'municipality_id', 'status'];

    /**
     * Casts
     */
    protected $casts = [
        'status' => CustomerStatus::class,
    ];

    /**
     * Relationships
     */

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }

    public function addressNp(): string
    {
        return $this->municipality->name_np . ' <br> नगर कार्यपालिकाको कार्यालय <br> ' . $this->district->name_np;
    }

    public function addressEn(): string
    {
        return $this->municipality->name_en . ' <br> Office of Executive Municipal <br> ' . $this->district->name_en;
    }
    /**
     * Users assigned to this customer
     */
    public function users()
    {
        return $this->hasMany(User::class, 'customer_id');
    }

    public function firstActiveAdmin()
    {
        return $this->hasOne(User::class, 'customer_id')
            ->where('status', 'active')
            ->whereHas('roles', function ($query) {
                $query->where('name', 'Admin');
            })
            ->orderBy('id'); // or created_at
    }

    /**
     * Customers applicants to this customer
     */
    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }

    /**
     * Check if customer is active
     */
    public function isActive(): bool
    {
        return $this->status === CustomerStatus::ACTIVE;
    }

    /**
     * Check if customer is suspended
     */
    public function isSuspended(): bool
    {
        return $this->status === CustomerStatus::SUSPENDED;
    }

    // Enable automatic activity logging
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll()->useLogName('customer')->logOnlyDirty()->setDescriptionForEvent(fn(string $eventName) => "Customer has been {$eventName}");
    }
}
