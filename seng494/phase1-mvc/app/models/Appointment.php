<?php

class Appointment extends Model
{
    protected string $table = 'appointments';
    protected array $fillable = [
        'doctor_id', 'patient_name', 'patient_phone',
        'appointment_date', 'appointment_time', 'reason', 'status',
    ];

    public const STATUSES = ['scheduled', 'completed', 'cancelled'];

    /** List with the doctor's name (JOIN through the foreign key). */
    public function allWithDoctor(): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, d.name AS doctor_name, d.specialty
               FROM appointments a
               JOIN doctors d ON d.id = a.doctor_id
           ORDER BY a.appointment_date, a.appointment_time'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** True if the doctor already has an appointment in this slot. */
    public function slotTaken(int $doctorId, string $date, string $time, ?int $ignoreId = null): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM appointments
              WHERE doctor_id = :doctor_id
                AND appointment_date = :date
                AND appointment_time = :time
                AND id <> :ignore'
        );
        $stmt->execute([
            'doctor_id' => $doctorId,
            'date'      => $date,
            'time'      => strlen($time) === 5 ? "{$time}:00" : $time,
            'ignore'    => $ignoreId ?? 0,
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
