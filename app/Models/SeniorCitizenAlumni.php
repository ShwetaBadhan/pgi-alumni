<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeniorCitizenAlumni extends Model
{
    protected $table = 'senior_citizen_alumni';
    protected $fillable = [
        'old_member_id', 'title', 'first_name', 'middle_name', 'last_name',
        'email', 'phone', 'whatsapp', 'dob', 'degree_completed', 'department',
        'year_of_passing', 'year_of_joining', 'residence_country', 'current_specialty'
    ];
    public function payments()
{
    return $this->hasMany(SeniorCitizenPayment::class, 'senior_citizen_alumni_id');
}

public function hasSuccessfulPayment(): bool
{
    return $this->payments()
                ->where('status', 'Success')
                ->exists();
}

public function getTotalPaidAttribute(): float
{
    return $this->payments()
                ->where('status', 'Success')
                ->sum(fn($p) => $p->total_paid);
}
}

