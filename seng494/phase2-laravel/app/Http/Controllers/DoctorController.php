<?php

namespace App\Http\Controllers;

use App\Http\Requests\DoctorRequest;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DoctorController extends Controller
{
    /** GET /doctors — paginated list with optional ?q= search. */
    public function index(Request $request): View
    {
        return view('doctors.index', [
            'doctors' => $this->searchQuery($request),
            'q' => $request->query('q', ''),
        ]);
    }

    /** GET /doctors/search?q= — AJAX live search, returns the grid as HTML. */
    public function search(Request $request): JsonResponse
    {
        $doctors = $this->searchQuery($request)->withPath(route('doctors.index'));

        return response()->json([
            'html' => view('doctors._grid', ['doctors' => $doctors])->render(),
            'total' => $doctors->total(),
        ]);
    }

    public function show(Doctor $doctor): View
    {
        $doctor->loadCount('appointments');

        $upcoming = $doctor->appointments()
            ->where('appointment_date', '>=', today())
            ->where('status', 'scheduled')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->limit(5)
            ->get();

        return view('doctors.show', compact('doctor', 'upcoming'));
    }

    public function create(): View
    {
        return view('doctors.create', ['doctor' => new Doctor()]);
    }

    public function store(DoctorRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            // Saved to storage/app/public/doctors/<random>.jpg
            $data['photo_path'] = $request->file('photo')->store('doctors', 'public');
        }

        $doctor = Doctor::create($data);

        return redirect()->route('doctors.show', $doctor)->with('success', 'Doctor added.');
    }

    public function edit(Doctor $doctor): View
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(DoctorRequest $request, Doctor $doctor): RedirectResponse
    {
        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            $this->deletePhoto($doctor);
            $data['photo_path'] = $request->file('photo')->store('doctors', 'public');
        }

        $doctor->update($data);

        return redirect()->route('doctors.show', $doctor)->with('success', 'Doctor updated.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        if ($doctor->appointments()->exists()) {
            return back()->with('error', 'This doctor still has appointments. Delete or move them first.');
        }

        $this->deletePhoto($doctor);
        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Doctor deleted.');
    }

    // --- helpers -------------------------------------------------------------

    private function searchQuery(Request $request)
    {
        return Doctor::query()
            ->search($request->query('q'))
            ->withCount('appointments')
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();
    }

    private function deletePhoto(Doctor $doctor): void
    {
        if ($doctor->photo_path) {
            Storage::disk('public')->delete($doctor->photo_path);
        }
    }
}
