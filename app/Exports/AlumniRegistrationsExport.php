<?php

namespace App\Exports;

use App\Models\AlumniRegistration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AlumniRegistrationsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $request;
    private $rowNumber = 1;

    public function __construct($request)
    {
        $this->request = $request;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = AlumniRegistration::with([
            'profile',
            'registrationType',
            'payments',
            'accompanyingPersons'
        ]);

        // ✅ Apply the same filters as the index method so exported data matches the view
        if ($this->request->filled('search')) {
            $search = $this->request->search;
            $query->where(function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                    ->orWhereHas('profile', function ($p) use ($search) {
                        $p->where('firstname', 'like', "%{$search}%")
                            ->orWhere('lastname', 'like', "%{$search}%")
                            ->orWhere('contact_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }

        // Get all filtered records for export (no pagination)
        return $query->orderBy('created_at', 'desc')->get();
    }

       /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'S.No.',
            'RegDate & Time',
            'Member ID',
            'Full Name', // ✅ 4 alag columns ki jagah ab 1 combined column
            'DOB',
            'Phone',
            'Whatsapp',
            'Email',
            'Latest degree year from PGIMER',
            'Year of joining PGIMER as faculty/senior resident',
            'Degree completed from PGIMER',
            'Department related to at PGIMER',
            'Residence Country',
            'The state that you practice',
            'Current practice specialty',
            'Membership Category',
            'Day Registration',
            'Payment(status)',
            'Mode of Payment',
            'Transaction date',
            'Order Id',
            'Tracking ID / CCAvenue Ref. #',
            'Bank Ref No',
            'No of Acc Person',
            'Acc Person Details',
            'Acc Person Charge',
            'Accomodation Details',
            'Currency',
            'Membership fee paid',
            'Global PGI Alumni Summit 2026 fee paid',
            'Donation paid',
            'Accommodation paid',
            'Comment',
        ];
    }

    /**
     * @param mixed $registration
     * @return array
     */
    public function map($registration): array
    {
        $profile = $registration->profile;
        $regType = $registration->registrationType;
        $payments = $registration->payments;
        $lastPayment = $payments->last(); 
        $accompanyingPersons = $registration->accompanyingPersons;

        // ✅ Calculate amounts (pending + success both)
        $membershipFeePaid = $payments->where('type', 'registration')->sum('amount');
        $donationPaid = $payments->where('type', 'donation')->sum('amount');
        $accommodationPaid = $payments->where('type', 'accommodation')->sum('amount');
        $summitFeePaid = $payments->where('type', 'summit')->sum('amount');

        // ✅ Smart Full Name Joining: Extra spaces hata dega agar middle name ya title blank ho
        $nameParts = array_filter([
            $profile->title ?? '',
            $profile->firstname ?? '',
            $profile->middlename ?? '',
            $profile->lastname ?? ''
        ]);
        $fullName = !empty($nameParts) ? implode(' ', $nameParts) : 'N/A';

        return [
            $this->rowNumber++, // S.No.
            $registration->created_at ? $registration->created_at->format('d-m-Y H:i:s') : '',
            $registration->membership_id ?? 'N/A',
            
            $fullName, // ✅ Combined Full Name yahan aa gaya

            $profile->date_of_birth ?? '',
            $profile->contact_number ?? '',
            $profile->whatsapp_number ?? '',
            $registration->email ?? '',
            $profile->year_of_passing ?? '',
            $profile->year_of_joining_faculty ?? '',
            $profile->degree_completed ?? '',
            $profile->department ?? '',
            $profile->residence_country ?? '',

            // State & Specialty
            $profile->state_of_practice ?? 'N/A',
            $profile->current_practice_specialty ?? 'N/A',

            $regType->name ?? 'N/A',
            $regType->day_registration ?? 'N/A',

            ucfirst(str_replace('_', ' ', $registration->status)),

            // Payment Details
            $lastPayment ? ucfirst(str_replace('_', ' ', $lastPayment->gateway)) : 'N/A',
            $registration->payment_transaction_date ?? ($lastPayment ? $lastPayment->created_at->format('d-m-Y H:i:s') : ''),
            $registration->payment_transaction_id ?? 'N/A',
            $lastPayment ? ($lastPayment->utr_number ?? 'N/A') : 'N/A',
            $lastPayment ? ($lastPayment->utr_number ?? 'N/A') : 'N/A',

            // Accompanying Persons Details
            $accompanyingPersons->count(),
            $accompanyingPersons->pluck('name')->join(', ') ?: 'N/A',
            $accompanyingPersons->sum('charge'),

            // Accommodation Details
            $registration->accommodation_details ?? 'N/A',

            // Currency
            $lastPayment ? ($lastPayment->currency ?? 'INR') : 'INR',

            // Paid Amounts
            $membershipFeePaid,
            $summitFeePaid,
            $donationPaid,
            $accommodationPaid,

            $registration->comment ?? '',
        ];
    }
    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Make the first row (headings) bold
            1 => ['font' => ['bold' => true]],
        ];
    }
}
