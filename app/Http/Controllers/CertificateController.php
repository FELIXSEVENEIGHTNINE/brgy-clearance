<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicCertificateRequest;
use App\Http\Requests\StoreCertificateRequest;
use App\Models\CertificateLog;
use App\Models\CertificateRequest;
use App\Models\Resident;
use App\Services\CertificateService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CertificateController
 *
 * Handles certificate request and generation workflows for both authenticated and public users.
 */
class CertificateController extends Controller
{
    protected CertificateService $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    /**
     * Show the public form to request a certificate (no authentication required).
     */
    public function publicCreate(): View
    {
        $certificateTypes = CertificateLog::getTypes();
        return view('certificates.public-request', compact('certificateTypes'));
    }

    /**
     * Store a public certificate request (creates pending request for admin approval).
     */
    public function publicStore(PublicCertificateRequest $request): RedirectResponse
    {
        try {
            // Create a pending certificate request
            CertificateRequest::create([
                'full_name' => $request->full_name,
                'email' => $request->email,
                'address' => $request->address,
                'purpose' => $request->purpose,
                'certificate_type' => $request->getCertificateType(),
                'status' => CertificateRequest::STATUS_PENDING,
            ]);

            return redirect()->route('certificates.public.success')
                ->with('email', $request->email)
                ->with('success', 'Certificate request submitted! Our admin will review and process it shortly.');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to submit certificate request. Please try again.')
                ->withInput();
        }
    }

    /**
     * Show success page after public certificate request.
     */
    public function publicSuccess(): View
    {
        return view('certificates.public-success');
    }

    /**
     * Show the form to request a certificate (authenticated users).
     */
    public function create(): View
    {
        $residents = Resident::orderBy('full_name')->get();
        $certificateTypes = CertificateLog::getTypes();

        return view('certificates.request', compact('residents', 'certificateTypes'));
    }

    /**
     * Generate and send a certificate (authenticated users).
     */
    public function store(StoreCertificateRequest $request): RedirectResponse
    {
        try {
            $resident = Resident::findOrFail($request->resident_id);
            $certificateType = $request->getCertificateType();

            $this->certificateService->generateCertificate(
                $resident,
                $request->purpose,
                $certificateType
            );

            return redirect()->back()
                ->with('success', 'Certificate generated and emailed successfully!');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to generate certificate. Please try again.')
                ->withInput();
        }
    }
}
