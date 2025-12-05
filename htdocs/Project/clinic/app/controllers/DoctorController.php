<?php
class DoctorController extends Controller {
    public function __construct() {
        require_role('doctor');
    }

    public function dashboard() {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        $user = auth_user();
        $appointments = $this->model('Appointment')->forDoctor($user['id']);
        $patients = $this->model('Patient')->forDoctor($user['id']);
        $total_patients = count($patients);
        $this->view('doctor/dashboard', ['appointments' => $appointments, 'user' => $user, 'total_patients' => $total_patients]);
    }

    public function note($id = null) {
        if(!$id) redirect('doctor/dashboard');
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $note = trim($_POST['note'] ?? '');
            $prescription = trim($_POST['prescription'] ?? '');
            $stmt = $this->model('Appointment')->db->prepare("INSERT INTO medical_notes (appointment_id,doctor_id,note,prescription) VALUES (:appointment_id,:doctor_id,:note,:prescription)");
            $stmt->execute([
                'appointment_id' => $id,
                'doctor_id' => auth_user()['id'],
                'note' => $note,
                'prescription' => $prescription
            ]);
            redirect('doctor/dashboard');
        }
        $appointment = $this->model('Appointment')->find($id);
        $this->view('doctor/note', ['appointment' => $appointment]);
    }
    
    public function schedule() {
        $user = auth_user();
        $appointments = $this->model('Appointment')->forDoctor($user['id']);
        $this->view('doctor/schedule', ['appointments' => $appointments, 'user' => $user]);
    }

    public function patients() {
        $user = auth_user();
        $patients = $this->model('Patient')->forDoctor($user['id']);
        $this->view('doctor/patients', ['patients' => $patients, 'user' => $user]);
    }

    public function prescriptions() {
        $user = auth_user();
        $prescriptions = $this->model('Prescription')->forDoctor($user['id']);
        $this->view('doctor/prescriptions', ['prescriptions' => $prescriptions, 'user' => $user]);
    }

    public function profile() {
        $user = auth_user();
        $doctor = $this->model('User')->find($user['id']);
        $this->view('doctor/profile', ['doctor' => $doctor, 'user' => $user]);
    }
}
