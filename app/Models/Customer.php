<?php

namespace App\Models;

use App\Enums\CustomerStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'website',
        'address',
        'province_id',
        'district_id',
        'municipality_id',
        'status',
    ];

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

    /**
     * Users assigned to this customer
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'customer_user')
                    ->withPivot('role_id')
                    ->withTimestamps();
    }


    /**
     * Only admins of this customer
     */
    public function admins()
    {
        return $this->users()->wherePivotIn('role_id', function($query) {
            $query->select('id')->from('roles')->where('name', 'Admin');
        });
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
}
