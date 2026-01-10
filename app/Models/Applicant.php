<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Applicant extends Model implements HasMedia
{
    use SoftDeletes, HasFactory, InteractsWithMedia, LogsActivity;

    protected $fillable = ['full_name_en', 'full_name_np', 'srn', 'sex', 'age', 'phone_number', 'dob_eng', 'dob_nep', 'citizenship_number', 'IdNumber', 'blood_group', 'disability_description', 'daily_effected_description', 'disability_cause', 'material_used', 'material_used_description', 'already_material_used', 'material_used_name', 'daily_work_without_other_help', 'daily_work_with_other_help', 'education_level', 'current_work', 'applied_date', 'disability_type_id', 'incapacitated_base_disability_type_id', 'status', 'approved_by', 'approved_date', 'created_by', 'customer_id', 'citizenship_issue_date', 'card_number'];

    protected $casts = [
        'disability_cause' => 'array',
        'daily_work_without_other_help' => 'array',
        'daily_work_with_other_help' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($applicant) {
            if (!$applicant->customer_id && auth()->check()) {
                $applicant->customer_id = auth()->user()->customer_id;
            }
        });

        static::addGlobalScope('customer', function (Builder $builder) {
            if (!auth()->check()) {
                $builder->whereRaw('1 = 0');
                return;
            }

            $user = auth()->user();

            if ($user->hasRole('Super Admin')) {
                return;
            }

            if ($user->customer_id) {
                $builder->where('customer_id', $user->customer_id);
            } else {
                $builder->whereRaw('1 = 0');
            }
        });
    }

    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function permanentAddress()
    {
        return $this->addresses()->where('type', 'permanent');
    }

    public function temporaryAddress()
    {
        return $this->addresses()->where('type', 'temporary');
    }

    // Trainings
    public function trainings()
    {
        return $this->hasMany(Training::class);
    }

    // Guardians
    public function guardians()
    {
        return $this->hasMany(Guardian::class);
    }

    // Disability types
    public function disabilityType()
    {
        return $this->belongsTo(DisabilityType::class, 'disability_type_id');
    }

    public function incapacitatedBaseDisabilityType()
    {
        return $this->belongsTo(DisabilityType::class, 'incapacitated_base_disability_type_id');
    }

    // Users
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // MEDIA COLLECTIONS (Spatie)
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->singleFile();
        $this->addMediaCollection('citizenship')->singleFile();
        $this->addMediaCollection('ward_recommendation')->singleFile();
        $this->addMediaCollection('health_report')->singleFile();
        $this->addMediaCollection('decision_image')->singleFile();
        $this->addMediaCollection('video')->singleFile();
    }

    // Enable automatic activity logging
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll() // log all attributes
            ->useLogName('applicant') // optional: set a custom log name
            ->logOnlyDirty() // only log changed attributes
            ->setDescriptionForEvent(fn(string $eventName) => "Applicant has been {$eventName}");
    }
}
