<?php

namespace App\Models;

use App\Enums\DisabilityTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DisabilityType extends Model
{
    use SoftDeletes, HasFactory;

    protected $guarded = [];

    protected $casts = [
        'type'       => DisabilityTypeEnum::class,
        'points'     => 'integer',
        'deleted_at' => 'datetime',
    ];

    /**
     * Parent disability (self relation)
     * Include soft-deleted parents
     */
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_disability_type_id');
    }

    /**
     * Child disabilities
     */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_disability_type_id');
    }

    /**
     * Base disability (for incapacitated classification)
     * Include soft-deleted records
     */
    public function baseDisability()
    {
        return $this->belongsTo(self::class, 'base_disability_type_id');
    }

    /**
     * Scope: Nature of disability
     */
    public function scopeNature($query)
    {
        return $query->where('type', DisabilityTypeEnum::NATURE_OF_DISABILITY);
    }

    /**
     * Scope: Severity of disability
     */
    public function scopeSeverity($query)
    {
        return $query->where('type', DisabilityTypeEnum::SEVERITY_OF_DISABILITY);
    }

    public function applicantDetails()
    {
        return $this->hasMany(Applicant::class, 'disability_type_id', 'id')->where('type', 'severity_of_disability');
    }

    public function applicantDetailsBasedOnNatureOfDisability()
    {
        return $this->hasMany(Applicant::class, 'incapacitated_base_disability_type_id', 'id')->where('type', 'nature_of_disability');
    }
}
