<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CertificateRequest;
use App\Models\Resident;
use App\Services\CertificateService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CertificateRequestController
 *
 * Handles admin approval/rejection of pending certificate requests.
 */
class CertificateRequestController extends Controller
{
    protected CertificateService $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    /**
     * Display all pending certificate requests.
     */
    public function index(): View
    {
        $pendingRequests = CertificateRequest::pending()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $allRequests = CertificateRequest::orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.certificate_requests.index', compact('pendingRequests', 'allRequests'));
    }

    /**
     * Show a specific certificate request.
     */
    public function show(CertificateRequest $certificateRequest): View
    {
        return view('admin.certificate_requests.show', compact('certificateRequest'));
    }

    /**
     * Approve a certificate request and generate the certificate.
     */
    public function approve(CertificateRequest $certificateRequest): RedirectResponse
    {
        try {
            // Find or create resident based on email
            $resident = Resident::firstOrCreate(
                ['email' => $certificateRequest->email],
                [
                    'full_name' => $certificateRequest->full_name,
                    'address' => $certificateRequest->address ?? 'Not provided',
                    'birthdate' => null,
                    'civil_status' => null,
                ]
            );

            // Generate the certificate
            $this->certificateService->generateCertificate(
                $resident,
                $certificateRequest->purpose,
                $certificateRequest->certificate_type
            );

            // Approve the request
            $certificateRequest->approve(auth()->user());

            return redirect()->back()
                ->with('success', 'Certificate approved and generated! Email sent to ' . $resident->email);
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to approve certificate request: ' . $e->getMessage());
        }
    }

    /**
     * Reject a certificate request.
     */
    public function reject(CertificateRequest $certificateRequest): RedirectResponse
    {
        return view('admin.certificate_requests.reject_form', compact('certificateRequest'));
    }

    /**
     * Store rejection and send notification to requester.
     */
    public function storeRejection(CertificateRequest $certificateRequest): RedirectResponse
    {
        $reason = request('rejection_reason');

        try {
            $certificateRequest->reject(auth()->user(), $reason);

            // TODO: Send rejection email to requester

            return redirect()->back()
                ->with('success', 'Certificate request rejected.');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to reject request.');
        }
    }
}
