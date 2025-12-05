<?php
class Appointment extends Model {
    public function all() {
        $stmt = $this->db->query("SELECT a.*, a.appt_date as appointment_date, p.full_name as patient_name, u.name as doctor_name FROM appointments a JOIN patients p ON a.patient_id = p.id JOIN users u ON a.doctor_id = u.id ORDER BY a.appt_date DESC");
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM appointments WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO appointments (patient_id,doctor_id,appt_date,status,reason,appointment_type,notes) 
                                   VALUES (:patient_id,:doctor_id,:appt_date,:status,:reason,:appointment_type,:notes)");
        if ($stmt->execute([
            'patient_id' => $data['patient_id'],
            'doctor_id' => $data['doctor_id'],
            'appt_date' => $data['appt_date'],
            'status' => $data['status'],
            'reason' => $data['reason'] ?? '',
            'appointment_type' => $data['appointment_type'] ?? 'general',
            'notes' => $data['notes']
        ])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE appointments SET patient_id=:patient_id,doctor_id=:doctor_id,appt_date=:appt_date,status=:status,notes=:notes WHERE id = :id");
        return $stmt->execute([
            'patient_id' => $data['patient_id'],
            'doctor_id' => $data['doctor_id'],
            'appt_date' => $data['appt_date'],
            'status' => $data['status'],
            'notes' => $data['notes'],
            'id' => $id
        ]);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE appointments SET status=:status WHERE id = :id");
        return $stmt->execute([
            'status' => $status,
            'id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM appointments WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function forDoctor($doctor_id) {
        $stmt = $this->db->prepare("SELECT a.*, p.full_name as patient_name FROM appointments a JOIN patients p ON a.patient_id = p.id WHERE a.doctor_id = :doctor_id ORDER BY a.appt_date DESC");
        $stmt->execute(['doctor_id' => $doctor_id]);
        return $stmt->fetchAll();
    }

    public function forPatient($patient_id) {
        $stmt = $this->db->prepare("SELECT a.*, u.name as doctor_name FROM appointments a JOIN users u ON a.doctor_id = u.id WHERE a.patient_id = :patient_id ORDER BY a.appt_date DESC");
        $stmt->execute(['patient_id' => $patient_id]);
        return $stmt->fetchAll();
    }
    
    public function getPatientHistory($patient_id) {
        $stmt = $this->db->prepare("SELECT a.*, u.name as doctor_name 
                                   FROM appointments a 
                                   JOIN users u ON a.doctor_id = u.id 
                                   WHERE a.patient_id = :patient_id 
                                   AND (a.status = 'completed' OR a.appt_date < NOW())
                                   ORDER BY a.appt_date DESC");
        $stmt->execute(['patient_id' => $patient_id]);
        return $stmt->fetchAll();
    }
    

}
