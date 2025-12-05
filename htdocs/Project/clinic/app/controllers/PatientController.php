<?php
class PatientController extends Controller {
    public function __construct() {
        // require_role('patient'); // Commented out to allow unauthenticated access to patient dashboard
    }

    public function dashboard() {
        $user = auth_user();
        $patientModel = $this->model('Patient');
        $apptModel = $this->model('Appointment');
        $patient = $patientModel->findByUserId($user['id']);
        $appointments = $patient ? $apptModel->forPatient($patient['id']) : [];
        $this->view('patient/dashboard', ['patient' => $patient, 'appointments' => $appointments, 'user' => $user]);
    }
    
    public function history() {
        require_role('patient');
        $user = auth_user();
        $patientModel = $this->model('Patient');
        $apptModel = $this->model('Appointment');
        $patient = $patientModel->findByUserId($user['id']);
        
        // Get all past appointments for this patient
        $appointments = $patient ? $apptModel->getPatientHistory($patient['id']) : [];
        
        $this->view('patient/history', [
            'patient' => $patient, 
            'appointments' => $appointments, 
            'user' => $user
        ]);
    }
}
