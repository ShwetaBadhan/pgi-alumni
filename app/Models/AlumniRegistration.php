<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AlumniRegistration extends Authenticatable
{
    use HasFactory, SoftDeletes;

    protected $table = 'alumni_registrations';

    protected $fillable = [
        'email',
        'password',
        'last_password',
        'registration_type_id',
        'status',
        'membership_id',
        'comment',
        'is_senior_citizen',
        'amount_paid',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relationships
    public function profile()
    {
        return $this->hasOne(AlumniProfile::class);
    }

    public function documents()
    {
        return $this->hasOne(AlumniDocument::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'registration_id');
    }

    public function accompanyingPersons()
    {
        return $this->hasMany(AccompanyingPerson::class, 'registration_id');
    }

    public function registrationType()
    {
        return $this->belongsTo(RegistrationType::class);
    }
  protected static function boot()
{
    parent::boot();

    static::creating(function ($model) {
        // If membership_id is already set (e.g., in the claim flow for old PCAAS IDs), do nothing
        if (!empty($model->membership_id)) {
            return;
        }

        if ($model->is_senior_citizen) {
            // ✅ NEW SENIOR CITIZEN → PCASF
            $lastNumber = static::withTrashed()
                ->where('membership_id', 'LIKE', 'PCASF%')
                ->selectRaw("MAX(CAST(SUBSTRING(membership_id, 6) AS UNSIGNED)) as max_number")
                ->value('max_number');

            $nextNumber = ((int) $lastNumber) + 1;
            $model->membership_id = 'PCASF' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT); // e.g., PCASF0001
            
        } else {
            // ✅ STUDENT → PCAPG
            $lastPcapgNumber = static::withTrashed()
                ->where('membership_id', 'LIKE', 'PCAPG%')
                ->selectRaw("MAX(CAST(SUBSTRING(membership_id, 6) AS UNSIGNED)) as max_number")
                ->value('max_number');

            // Keeping PGAAS check for backward compatibility with any legacy data
            $lastPgaasNumber = static::withTrashed()
                ->where('membership_id', 'LIKE', 'PGAAS%')
                ->selectRaw("MAX(CAST(SUBSTRING(membership_id, 6) AS UNSIGNED)) as max_number")
                ->value('max_number');

            $maxNumber = max((int) $lastPcapgNumber, (int) $lastPgaasNumber);
            $model->membership_id = 'PCAPG' . str_pad($maxNumber + 1, 4, '0', STR_PAD_LEFT); // e.g., PCAPG0001
        }
    });
}

    // Accessor
    public function getFullNameAttribute()
    {
        return trim(
            ($this->profile->title ?? '') . ' ' .
                ($this->profile->firstname ?? '') . ' ' .
                ($this->profile->lastname ?? '')
        );
    }
}
