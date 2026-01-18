<?php

namespace Tests\Unit;

use App\Models\CertificateLog;
use App\Models\Resident;
use App\Services\CertificateService;
use Exception;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * CertificateServiceTest
 *
 * Unit tests for the CertificateService class.
 */
class CertificateServiceTest extends TestCase
{
    protected CertificateService $certificateService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->certificateService = app(CertificateService::class);
        Mail::fake();
    }

    /**
     * Test that a certificate can be generated successfully.
     */
    public function test_certificate_generation_creates_log(): void
    {
        // Create a test resident
        $resident = Resident::factory()->create([
            'email' => 'test@example.com',
        ]);

        // Generate certificate
        $this->actingAs($resident);
        $filePath = $this->certificateService->generateBarangayClearance(
            $resident,
            'Employment'
        );

        // Assert
        $this->assertNotNull($filePath);
        $this->assertDatabaseHas('certificate_logs', [
            'resident_id' => $resident->id,
            'certificate_type' => CertificateLog::TYPE_BARANGAY_CLEARANCE,
        ]);
    }

    /**
     * Test control number generation format.
     */
    public function test_control_number_format_is_correct(): void
    {
        $resident = Resident::factory()->create();

        $filePath = $this->certificateService->generateBarangayClearance(
            $resident,
            'Test'
        );

        $log = CertificateLog::latest()->first();
        $controlNumber = $log->control_number;

        // Format should be: YY-XX-###
        $this->assertMatchesRegularExpression('/^\d{2}-[A-Z]{2}-\d{3}$/', $controlNumber);
    }

    /**
     * Test that different certificate types have different control number prefixes.
     */
    public function test_different_certificate_types_have_different_codes(): void
    {
        $resident = Resident::factory()->create();

        // Generate different certificate types
        $this->certificateService->generateBarangayClearance($resident, 'Test 1');
        $this->certificateService->generateResidencyCertificate($resident, 'Test 2');
        $this->certificateService->generateIndigencyCertificate($resident, 'Test 3');

        $logs = CertificateLog::where('resident_id', $resident->id)
            ->orderBy('id')
            ->get();

        $this->assertEquals(3, $logs->count());
        $this->assertStringContainsString('CB', $logs[0]->control_number);
        $this->assertStringContainsString('RE', $logs[1]->control_number);
        $this->assertStringContainsString('IN', $logs[2]->control_number);
    }
}
