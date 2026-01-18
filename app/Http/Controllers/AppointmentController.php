<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\Resident;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

/**
 * AppointmentController
 *
 * Handles appointment scheduling and management workflows.
 */
class AppointmentController extends Controller
{
    /**
     * Show the appointment creation form.
     */
    public function create(): View
    {
        $residents = Resident::orderBy('full_name')->get();
        $statuses = Appointment::getStatuses();

        return view('appointments.create', compact('residents', 'statuses'));
    }

    /**
     * Store a new appointment.
     */
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        try {
            Appointment::create([
                'resident_id' => $request->resident_id,
                'appointment_date' => $request->appointment_date,
                'purpose' => $request->purpose,
                'status' => Appointment::STATUS_PENDING,
            ]);

            return redirect()->back()
                ->with('success', 'Appointment scheduled successfully!');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to schedule appointment. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display all appointments.
     */
    public function index(): View
    {
        $appointments = Appointment::with('resident')
            ->orderBy('appointment_date', 'desc')
            ->paginate(15);

        return view('appointments.index', compact('appointments'));
    }
}

