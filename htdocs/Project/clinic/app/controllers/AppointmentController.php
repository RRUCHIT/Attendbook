<?php
class AppointmentController extends Controller {
    public function __construct() {
        // require_login(); // Removed to allow unauthenticated access to create form
    }

    public function index() {
        $user = auth_user();
        $apptModel = $this->model('Appointment');
        if($user['role'] === 'admin') {
            $appointments = $apptModel->all();
        } elseif($user['role'] === 'doctor') {
            $appointments = $apptModel->forDoctor($user['id']);
        } else {
            $appointments = $apptModel->forPatient($user['id']);
        }
        $this->view('appointments/index', ['appointments' => $appointments]);
    }

    public function create() {
        $doctors = $this->model('User')->getAllByRole('doctor');
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $user = auth_user();
            $patientModel = $this->model('Patient');
            $patient = $patientModel->findByUserId($user['id']);

            if (!$patient) {
                $error = "Patient record not found.";
            } else {
                $data = [
                    'patient_id' => $patient['id'],
                    'doctor_id' => $_POST['doctor_id'],
                    'appt_date' => $_POST['appt_date'],
                    'status' => 'requested',
                    'reason' => $_POST['reason'] ?? '',
                    'appointment_type' => $_POST['appointment_type'] ?? 'general',
                    'notes' => $_POST['notes'] ?? ''
                ];

                $appointmentModel = $this->model('Appointment');
                $appointmentId = $appointmentModel->create($data);

                if ($appointmentId) {
                    $_SESSION['success_message'] = 'Your appointment request has been submitted. The doctor will review your request.';
                    $this->view('appointments/success', ['appointmentId' => $appointmentId]);
                    return;
                } else {
                    $error = "There was a problem submitting your appointment. Please try again.";
                }
            }
        }

        $this->view('appointments/create', [
            'doctors' => $doctors,
            'error' => $error
        ]);
    }

    // Allow doctor and admin to accept/reject appointments created by patients
    public function status($id = null) {
        if(!$id) redirect('appointments/index');
        require_role(['doctor','admin']);
        verify_csrf();
        $status = $_POST['status'] ?? '';
        if(!in_array($status, ['accepted','rejected','scheduled','completed'])) {
            error_log("AppointmentController::status - Invalid status received: " . $status);
            redirect('appointments/index');
        }
        $this->model('Appointment')->updateStatus($id, $status);
        $user = auth_user();
        if($user['role'] === 'doctor') {
            redirect('doctor/dashboard');
        } elseif($user['role'] === 'admin') {
            redirect('admin/dashboard');
        }
        redirect('appointments/index');
    }

    public function delete($id = null) {
        if($id) {
            verify_csrf();
            $this->model('Appointment')->delete($id);
        }
        redirect('appointments/index');
    }

    public function viewAppointment($id = null) {
        if(!$id) redirect('appointments/index');
        $appt = $this->model('Appointment')->find($id);
        if(!$appt) redirect('appointments/index');
        $patient = $this->model('Patient')->find($appt['patient_id']);
        $doctor = $this->model('User')->find($appt['doctor_id']);

        $appt['patient_name'] = $patient['full_name'];
        $appt['doctor_name'] = $doctor['name'];

        $this->view('appointments/viewAppointment', [
            'appointment' => $appt
        ]);
    }
}
