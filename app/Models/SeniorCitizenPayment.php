<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeniorCitizenPayment extends Model
{
    protected $table = 'senior_citizen_payments';

    protected $fillable = [
        'senior_citizen_alumni_id',
        'status',
        'mode_of_payment',
        'transaction_date',
        'order_id',
        'tracking_id',
        'bank_ref_no',
        'currency',
        'membership_fee',
        'summit_fee',
        'donation_paid',
        'accommodation_paid',
        'accompanying_person_details',
        'comment',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'membership_fee'   => 'decimal:2',
        'summit_fee'       => 'decimal:2',
        'donation_paid'    => 'decimal:2',
        'accommodation_paid' => 'decimal:2',
    ];

    // Relationship
    public function seniorCitizen()
    {
        return $this->belongsTo(SeniorCitizenAlumni::class, 'senior_citizen_alumni_id');
    }

    // Accessor: total amount paid
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->membership_fee
             + (float) $this->summit_fee
             + (float) $this->donation_paid
             + (float) $this->accommodation_paid;
    }

    // Accessor: formatted total
    public function getTotalPaidFormattedAttribute(): string
    {
        return $this->currency . ' ' . number_format($this->total_paid, 2);
    }
}