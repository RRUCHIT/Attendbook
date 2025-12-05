<?php
class AdminController extends Controller {
    public function __construct() {
        require_role('admin');
    }

    public function dashboard() {
        $userModel = $this->model('User');
        $doctors = $userModel->getAllByRole('doctor');
        $patients = $this->model('Patient')->all();
        $appointments = $this->model('Appointment')->all();
        $this->view('admin/dashboard', ['doctors' => $doctors, 'patients' => $patients, 'appointments' => $appointments]);
    }

    public function users() {
        $userModel = $this->model('User');
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $name = trim($_POST['name']);
            $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];
            $userModel->create(['name'=>$name,'email'=>$email,'password'=>$password,'role'=>$role]);
            redirect('admin/users');
        }
        $doctors = $userModel->getAllByRole('doctor');
        $patients = $userModel->getAllByRole('patient');
        $this->view('admin/dashboard', ['doctors' => $doctors, 'patients' => $patients, 'appointments' => $this->model('Appointment')->all()]);
    }

    public function deleteUser($id = null) {
        if($id) {
            verify_csrf();
            $this->model('User')->delete($id);
        }
        redirect('admin/dashboard');
    }

    public function editUser($id = null) {
        if ($id) {
            $user = $this->model('User')->find($id);
            if ($user) {
                $this->view('admin/editUser', ['user' => $user]);
            } else {
                redirect('admin/dashboard'); // User not found
            }
        } else {
            redirect('admin/dashboard'); // No ID provided
        }
    }

    public function updateUser($id = null) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
            verify_csrf();
            $name = trim($_POST['name']);
            $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
            $role = $_POST['role'];

            $userModel = $this->model('User');
            $userModel->update($id, ['name' => $name, 'email' => $email, 'role' => $role]);
            redirect('admin/dashboard');
        } else {
            redirect('admin/dashboard');
        }
    }
}
