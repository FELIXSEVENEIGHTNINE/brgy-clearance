<?php

namespace App\Services;

use App\Mail\BarangayClearanceMail;
use App\Models\CertificateLog;
use App\Models\Resident;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

/**
 * CertificateService
 *
 * Handles all certificate generation, PDF creation, and email notification logic.
 */
class CertificateService
{
    /**
     * Generate a certificate and send it to the resident.
     *
     * @param  Resident  $resident
     * @param  string    $purpose The purpose for which the certificate is requested
     * @param  string    $certificateType The type of certificate to generate
     * @return string    The path to the generated PDF file
     *
     * @throws Exception
     */
    public function generateCertificate(Resident $resident, string $purpose, string $certificateType = CertificateLog::TYPE_BARANGAY_CLEARANCE): string
    {
        try {
            $controlNumber = $this->generateControlNumber($certificateType);
            $template = $this->getTemplate($certificateType);

            // Generate PDF
            $pdf = Pdf::loadView($template, [
                'resident' => $resident,
                'purpose' => $purpose,
                'controlNumber' => $controlNumber,
            ]);

            $fileName = "{$certificateType}_{$resident->id}_" . time() . ".pdf";
            $filePath = "certificates/{$fileName}";

            // Store the PDF file
            Storage::disk('local')->put($filePath, $pdf->output());

            // Get the user who issued the certificate
            $issuedBy = Auth::check() ? Auth::user()->name : 'System';

            // Create a log record
            CertificateLog::create([
                'resident_id' => $resident->id,
                'certificate_type' => $certificateType,
                'control_number' => $controlNumber,
                'issued_by' => $issuedBy,
                'pdf_path' => $filePath,
            ]);

            // Send email notification if resident has email
            if ($resident->email) {
                try {
                    Mail::to($resident->email)
                        ->send(new BarangayClearanceMail($resident, $filePath));
                } catch (Exception $e) {
                    Log::warning("Failed to send certificate email to {$resident->email}: {$e->getMessage()}");
                }
            }

            Log::info("Certificate generated: {$controlNumber} for resident {$resident->id}");

            return $filePath;
        } catch (Exception $e) {
            Log::error("Certificate generation failed: {$e->getMessage()}");
            throw new Exception("Failed to generate certificate: {$e->getMessage()}");
        }
    }

    /**
     * Get the blade template path for a certificate type.
     *
     * @param  string $certificateType
     * @return string
     */
    protected function getTemplate(string $certificateType): string
    {
        return match ($certificateType) {
            CertificateLog::TYPE_RESIDENCY => 'pdf.residency',
            CertificateLog::TYPE_INDIGENCY => 'pdf.indigency',
            default => 'pdf.barangay_clearance',
        };
    }

    /**
     * Generate a unique control number for the certificate.
     *
     * @param  string $certificateType
     * @return string
     */
    protected function generateControlNumber(string $certificateType): string
    {
        $year = date('y');
        $typeCode = match ($certificateType) {
            CertificateLog::TYPE_BARANGAY_CLEARANCE => 'CB',
            CertificateLog::TYPE_RESIDENCY => 'RE',
            CertificateLog::TYPE_INDIGENCY => 'IN',
            default => 'XX',
        };

        $last = CertificateLog::where('certificate_type', $certificateType)
            ->whereYear('created_at', date('Y'))
            ->orderBy('id', 'desc')
            ->first();

        $seq = $last ? intval(substr($last->control_number, -3)) + 1 : 1;
        $seq = str_pad($seq, 3, '0', STR_PAD_LEFT);

        return "{$year}-{$typeCode}-{$seq}";
    }

    /**
     * Generate a barangay clearance certificate.
     *
     * @param  Resident $resident
     * @param  string   $purpose
     * @return string
     */
    public function generateBarangayClearance(Resident $resident, string $purpose): string
    {
        return $this->generateCertificate($resident, $purpose, CertificateLog::TYPE_BARANGAY_CLEARANCE);
    }

    /**
     * Generate a residency certificate.
     *
     * @param  Resident $resident
     * @param  string   $purpose
     * @return string
     */
    public function generateResidencyCertificate(Resident $resident, string $purpose): string
    {
        return $this->generateCertificate($resident, $purpose, CertificateLog::TYPE_RESIDENCY);
    }

    /**
     * Generate an indigency certificate.
     *
     * @param  Resident $resident
     * @param  string   $purpose
     * @return string
     */
    public function generateIndigencyCertificate(Resident $resident, string $purpose): string
    {
        return $this->generateCertificate($resident, $purpose, CertificateLog::TYPE_INDIGENCY);
    }
}
