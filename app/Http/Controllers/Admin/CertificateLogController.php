<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CertificateLog;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * CertificateLogController
 *
 * Handles viewing and downloading of certificate logs for administrators.
 */
class CertificateLogController extends Controller
{
    /**
     * Display all certificate logs.
     */
    public function index(): View
    {
        $logs = CertificateLog::with('resident')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.certificate_logs.index', compact('logs'));
    }

    /**
     * Download a certificate PDF.
     */
    public function download(CertificateLog $certificateLog): StreamedResponse|Response
    {
        if (!Storage::disk('local')->exists($certificateLog->pdf_path)) {
            abort(404, 'Certificate file not found.');
        }

        return Storage::download($certificateLog->pdf_path);
    }
}
