<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'addressable_id',
        'addressable_type',
        'type',
        'province_id',
        'district_id',
        'municipality_id',
        'ward_id',
        'tole',
        'street',
    ];

    // Polymorphic relation
    public function addressable()
    {
        return $this->morphTo();
    }

    // Relations to location tables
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

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }
}
