<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{SeniorCitizenAlumni, SeniorCitizenPayment};
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class ImportSeniorCitizens extends Command
{
    protected $signature = 'import:senior-citizens {file}';
    protected $description = 'Import Senior Citizen Alumni data and payments from CSV';

    public function handle()
    {
        $filePath = $this->argument('file');

        if (!File::exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return Command::FAILURE;
        }

        // ✅ Fresh import ke liye tables ko truncate karein
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        SeniorCitizenAlumni::truncate();
        SeniorCitizenPayment::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $file = fopen($filePath, 'r');
        $headers = fgetcsv($file);
        
        $count = 0;
        $skipped = 0;
        $paymentsImported = 0;
        
        while (($row = fgetcsv($file)) !== false) {
            if (count($row) < count($headers)) {
                $row = array_pad($row, count($headers), null);
            } elseif (count($row) > count($headers)) {
                $row = array_slice($row, 0, count($headers));
            }

            $data = array_combine($headers, $row);
            
            $email = $this->clean($data['Email'] ?? '');
            $oldMemberId = $this->clean($data['Member ID'] ?? '');

            if (empty($email) && empty($oldMemberId)) {
                $skipped++;
                continue;
            }

            // ✅ DOB Handle karein
            $dob = $this->clean($data['DOB'] ?? '');
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
                $dob = null; 
            }

            // ✅ Year columns ko handle karein
            $yearOfPassing = $this->clean($data['Latest degree year from PGIMER'] ?? '');
            $yearOfJoining = $this->clean($data['Year of joining PGIMER as faculty/senior resident'] ?? '');

            try {
                $senior = SeniorCitizenAlumni::create([
                    'old_member_id' => $oldMemberId ?: null,
                    'email' => $email ?: null,
                    'title' => $this->clean($data['Prefix'] ?? ''),
                    'first_name' => $this->clean($data['First Name'] ?? ''),
                    'middle_name' => $this->clean($data['Middle Name'] ?? ''),
                    'last_name' => $this->clean($data['Last Name'] ?? ''),
                    'dob' => $dob,
                    'phone' => $this->clean($data['Phone'] ?? ''),
                    'whatsapp' => $this->clean($data['Whatsapp'] ?? ''),
                    'degree_completed' => $this->clean($data['Degree completed from PGIMER'] ?? ''),
                    'department' => $this->clean($data['Department related to at PGIMER'] ?? ''),
                    'year_of_passing' => $yearOfPassing ?: null,
                    'year_of_joining' => $yearOfJoining ?: null,
                    'residence_country' => $this->clean($data['Residence Country'] ?? 'India'),
                    'current_specialty' => $this->clean($data['Current practice specialty'] ?? ''),
                ]);
                $count++;

                // ✅ Payment record banayein agar payment successful hai
                $paymentStatus = $this->clean($data['Payment(status)'] ?? '');

                if (strtolower($paymentStatus) === 'success') {
                    SeniorCitizenPayment::create([
                        'senior_citizen_alumni_id' => $senior->id,
                        'status' => $paymentStatus,
                        'mode_of_payment' => $this->clean($data['Mode of Payment'] ?? ''),
                        'transaction_date' => $this->parseDate($data['Transaction date'] ?? ''),
                        'order_id' => $this->clean($data['Order Id'] ?? ''),
                        'tracking_id' => $this->clean($data[' Tracking ID / CCAvenue Ref. #'] ?? ''),
                        'bank_ref_no' => $this->clean($data['Bank Ref No'] ?? ''),
                        'currency' => $this->clean($data['Currency'] ?? 'INR') ?: 'INR',
                        'membership_fee' => $this->toDecimal($data['Membership fee paid'] ?? ''),
                        'summit_fee' => $this->toDecimal($data['Global alumni summit fee paid'] ?? ''),
                        'donation_paid' => $this->toDecimal($data['Donation paid'] ?? ''),
                        'accommodation_paid' => $this->toDecimal($data['Accommodation paid'] ?? ''),
                        'accompanying_person_details' => $this->clean($data['No of Acc Person Acc Person Details'] ?? ''),
                        'comment' => $this->clean($data['Comment'] ?? ''),
                    ]);
                    $paymentsImported++;
                }
            } catch (\Exception $e) {
                $this->error("Error importing {$email} ({$oldMemberId}): " . $e->getMessage());
            }
        }
        fclose($file);

        $this->info("✅ Successfully imported {$count} senior citizen records.");
        $this->info("💰 Successfully imported {$paymentsImported} payment records.");
        $this->info("⏭️ Skipped: {$skipped}.");
        return Command::SUCCESS;
    }

    /**
     ✅ Date parse helper — multiple formats support karta hai
     */
    private function parseDate(?string $value): ?string
    {
        if (is_null($value) || trim($value) === '') {
            return null;
        }

        $value = trim($value);

        // Already Y-m-d format (e.g., "2026-12-07")
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }

        // "2026-12-07 11:53:04" format
        if (preg_match('/^(\d{4}-\d{2}-\d{2})/', $value, $m)) {
            return $m[1];
        }

        // "Dec 07, 2026 11:50:22 AM" format
        try {
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     ✅ String ko decimal mein convert karein (empty/null = 0)
     */
    private function toDecimal($value): float
    {
        if (is_null($value) || trim((string) $value) === '') {
            return 0.0;
        }
  
        return (float) preg_replace('/[^\d.]/', '', (string) $value);
    }

    /**
     ✅ Invalid UTF-8 characters ko strip karne ke liye helper function
     */
    private function clean($value)
    {
        if (is_null($value)) {
            return null;
        }
        $value = trim($value);
        if ($value === '') {
            return null;
        }
       
        return iconv('UTF-8', 'UTF-8//IGNORE', $value);
    }
}