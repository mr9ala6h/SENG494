<?php

class AppointmentController extends Controller
{
    private Appointment $appointments;
    private Doctor $doctors;

    public function __construct()
    {
        $this->appointments = new Appointment();
        $this->doctors = new Doctor();
    }

    public function index(): void
    {
        $this->view('appointments/index', [
            'title'        => 'Appointments',
            'appointments' => $this->appointments->allWithDoctor(),
        ]);
    }

    public function create(): void
    {
        $this->requireLogin();
        $this->view('appointments/create', [
            'title'   => 'New appointment',
            'doctors' => $this->doctors->all('name'),
            'errors'  => Session::pull('errors', []),
        ]);
    }

    public function store(): void
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $data = $this->input();
        $errors = $this->validate($data, isNew: true);
        if ($errors) {
            $this->backWithErrors('appointments/create', $data, $errors);
        }

        $this->appointments->create($data);
        Session::flash('success', 'Appointment booked.');
        $this->redirect('appointments');
    }

    public function edit(int $id): void
    {
        $this->requireLogin();
        $appointment = $this->findOr404($id);

        $this->view('appointments/edit', [
            'title'       => 'Edit appointment',
            'appointment' => $appointment,
            'doctors'     => $this->doctors->all('name'),
            'errors'      => Session::pull('errors', []),
        ]);
    }

    public function update(int $id): void
    {
        $this->requireLogin();
        $this->verifyCsrf();
        $this->findOr404($id);

        $data = $this->input();
        $errors = $this->validate($data, isNew: false, ignoreId: $id);
        if ($errors) {
            $this->backWithErrors("appointments/{$id}/edit", $data, $errors);
        }

        $this->appointments->update($id, $data);
        Session::flash('success', 'Appointment updated.');
        $this->redirect('appointments');
    }

    public function delete(int $id): void
    {
        $this->requireLogin();
        $this->verifyCsrf();
        $this->findOr404($id);

        $this->appointments->delete($id);
        Session::flash('success', 'Appointment deleted.');
        $this->redirect('appointments');
    }

    // --- helpers -------------------------------------------------------------

    private function input(): array
    {
        $time = trim($_POST['appointment_time'] ?? '');
        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            $time .= ':00'; // the browser sends HH:MM; store HH:MM:SS
        }

        return [
            'doctor_id'        => trim($_POST['doctor_id'] ?? ''),
            'patient_name'     => trim($_POST['patient_name'] ?? ''),
            'patient_phone'    => trim($_POST['patient_phone'] ?? ''),
            'appointment_date' => trim($_POST['appointment_date'] ?? ''),
            'appointment_time' => $time,
            'reason'           => trim($_POST['reason'] ?? ''),
            'status'           => trim($_POST['status'] ?? 'scheduled'),
        ];
    }

    private function validate(array $data, bool $isNew, ?int $ignoreId = null): array
    {
        $v = new Validator($data, [
            'doctor_id'        => 'required|integer',
            'patient_name'     => 'required|min:3|max:100',
            'patient_phone'    => 'required|phone',
            // New bookings cannot be in the past; old ones can still be edited.
            'appointment_date' => $isNew ? 'required|date|future' : 'required|date',
            'appointment_time' => 'required|time',
            'reason'           => 'max:255',
            'status'           => 'required|in:' . implode(',', Appointment::STATUSES),
        ]);
        $v->passes();
        $errors = $v->errors();

        if (!isset($errors['doctor_id']) && !$this->doctors->find((int) $data['doctor_id'])) {
            $errors['doctor_id'] = 'Choose a doctor from the list.';
        }

        if (!isset($errors['appointment_time'])) {
            $time = substr($data['appointment_time'], 0, 5);
            if ($time < '08:00' || $time > '16:30') {
                $errors['appointment_time'] = 'Clinic hours are 08:00 to 16:30.';
            }
        }

        if (!$errors && $this->appointments->slotTaken(
            (int) $data['doctor_id'], $data['appointment_date'], $data['appointment_time'], $ignoreId
        )) {
            $errors['appointment_time'] = 'This doctor is already booked at that time.';
        }

        return $errors;
    }

    private function backWithErrors(string $path, array $data, array $errors): never
    {
        Session::flash('errors', $errors);
        Session::flash('old', $data);
        $this->redirect($path);
    }

    private function findOr404(int $id): array
    {
        $appointment = $this->appointments->find($id);
        if (!$appointment) {
            http_response_code(404);
            require APP_PATH . '/views/errors/404.php';
            exit;
        }
        return $appointment;
    }
}
