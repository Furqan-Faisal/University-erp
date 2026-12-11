<?php

namespace App\Mail;

use App\Models\AdmissionApplication;
use App\Models\AdmissionFeeChallan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class AdmissionStatusUpdatedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public AdmissionApplication $application,
        public ?AdmissionFeeChallan $feeChallan = null
    ) {}

    public function build()
    {
        $labels = [
            'under_review'   => 'Your Application Is Under Review',
            'shortlisted'    => 'You Have Been Shortlisted',
            'test_scheduled' => 'Entry Test / Interview Scheduled',
            'approved'       => 'Congratulations — Your Application Is Approved',
            'rejected'       => 'Update on Your Application',
        ];

        $subject = $labels[$this->application->status] ?? 'Application Status Updated';

        $mail = $this->subject($subject . ' — ' . $this->application->reference_number)
            ->view('emails.admission-status-updated');

        if ($this->feeChallan) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.admission-fee-challan', [
                'application' => $this->application,
                'challan'     => $this->feeChallan,
            ])->setPaper('a4', 'portrait');

            $mail->attachData($pdf->output(), 'Fee-Challan-' . $this->feeChallan->challan_no . '.pdf', [
                'mime' => 'application/pdf',
            ]);
        }

        return $mail;
    }
}
