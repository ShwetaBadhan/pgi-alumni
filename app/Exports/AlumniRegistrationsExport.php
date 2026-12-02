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
            'Prefix',
            'First Name',
            'Middle Name',
            'Last Name',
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
        $lastPayment = $payments->last(); // Latest payment record
        $accompanyingPersons = $registration->accompanyingPersons;

        // ✅ Calculate specific successful payment amounts dynamically
        $membershipFeePaid = $payments->where('type', 'registration')->where('status', 'success')->sum('amount');
        $donationPaid = $payments->where('type', 'donation')->where('status', 'success')->sum('amount');
        $accommodationPaid = $payments->where('type', 'accommodation')->where('status', 'success')->sum('amount');
        $summitFeePaid = $payments->where('type', 'summit')->where('status', 'success')->sum('amount');

        return [
            $this->rowNumber++, // S.No.
            $registration->created_at ? $registration->created_at->format('d-m-Y H:i:s') : '',
            $registration->membership_id ?? 'N/A',
            $profile->title ?? '',
            $profile->firstname ?? '',
            $profile->middlename ?? '',
            $profile->lastname ?? '',
            $profile->date_of_birth ?? '',
            $profile->contact_number ?? '',
            $profile->whatsapp_number ?? '',
            $registration->email ?? '',
            $profile->year_of_passing ?? '',
            $profile->year_of_joining_faculty ?? '',
            $profile->degree_completed ?? '',
            $profile->department ?? '',
            $profile->residence_country ?? '',

            // State & Specialty (Ensure these columns exist in alumni_profiles)
            $profile->state_of_practice ?? 'N/A',
            $profile->current_practice_specialty ?? 'N/A',

            $regType->name ?? 'N/A',
            $regType->day_registration ?? 'N/A',

            ucfirst(str_replace('_', ' ', $registration->status)),

            // Payment Details mapped to ACTUAL database columns
            $lastPayment ? ucfirst(str_replace('_', ' ', $lastPayment->gateway)) : 'N/A',

            // ✅ Transaction Date: Pehle registration table se check karega, phir payment created_at se
            $registration->payment_transaction_date ?? ($lastPayment ? $lastPayment->created_at->format('d-m-Y H:i:s') : ''),

            // ✅ Order Id: Registration table ke payment_transaction_id se
            $registration->payment_transaction_id ?? 'N/A',

            // ✅ Tracking ID / Bank Ref No: Payments table ke utr_number se (jo aapke controller mein save ho raha hai)
            $lastPayment ? ($lastPayment->utr_number ?? 'N/A') : 'N/A',
            $lastPayment ? ($lastPayment->utr_number ?? 'N/A') : 'N/A',

            // Accompanying Persons Details
            $accompanyingPersons->count(),
            $accompanyingPersons->pluck('name')->join(', ') ?: 'N/A',
            $accompanyingPersons->sum('charge'),

            // Accommodation Details (Ensure this column exists in alumni_registrations or alumni_profiles)
            $registration->accommodation_details ?? 'N/A',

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
