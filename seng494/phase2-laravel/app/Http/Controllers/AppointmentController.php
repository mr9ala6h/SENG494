<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppointmentRequest;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    /** Admins see every booking; users see only their own. Optional ?status= filter. */
    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status');

        $appointments = ($user->isAdmin() ? Appointment::query() : $user->appointments())
            ->with('doctor')
            ->when(in_array($status, Appointment::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', compact('appointments', 'status'));
    }

    public function create(Request $request): View
    {
        return view('appointments.create', [
            'appointment' => new Appointment([
                'doctor_id' => $request->integer('doctor_id') ?: null, // "Book" button on a doctor page
                'status' => 'scheduled',
            ]),
            'doctors' => Doctor::orderBy('name')->get(),
        ]);
    }

    public function store(AppointmentRequest $request): RedirectResponse
    {
        // user_id comes from the logged-in user, never from the form.
        $request->user()->appointments()->create($request->validated());

        return redirect()->route('appointments.index')->with('success', 'Appointment booked.');
    }

    public function edit(Request $request, Appointment $appointment): View
    {
        $this->authorizeOwner($request, $appointment);

        return view('appointments.edit', [
            'appointment' => $appointment,
            'doctors' => Doctor::orderBy('name')->get(),
        ]);
    }

    public function update(AppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        // Ownership is checked in AppointmentRequest::authorize().
        $appointment->update($request->validated());

        return redirect()->route('appointments.index')->with('success', 'Appointment updated.');
    }

    public function destroy(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeOwner($request, $appointment);
        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', 'Appointment deleted.');
    }

    private function authorizeOwner(Request $request, Appointment $appointment): void
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || (int) $appointment->user_id === (int) $user->id, 403);
    }
}
