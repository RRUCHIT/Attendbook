<?php
class AuthController extends Controller {
    public function login() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
            $password = $_POST['password'] ?? '';
            $userModel = $this->model('User');
            $user = $userModel->findByEmail($email);
            if($user && password_verify($password, $user['password'])) {
                unset($user['password']);
                $_SESSION['user'] = $user;
                if($user['role'] === 'admin') redirect('admin/dashboard');
                if($user['role'] === 'doctor') redirect('doctor/dashboard');
                if($user['role'] === 'patient') redirect('patient/dashboard');
                redirect('');
            } else {
                $error = 'Invalid credentials';
                $this->view('auth/login', ['error' => $error]);
            }
        } else {
            $this->view('auth/login', []);
        }
    }

    public function logout() {
        session_destroy();
        redirect('');
    }
    
    public function register() {
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL),
                'password' => password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT),
                'role' => $_POST['role'] ?? 'patient' // Use selected role from form
            ];
            
            $userModel = $this->model('User');
            if($userModel->create($data)) {
                $userId = $userModel->getLastInsertId();
                
                // Create appropriate record based on role
                if($data['role'] === 'patient') {
                    $patientData = [
                        'user_id' => $userId,
                        'full_name' => $data['name'],
                        'phone' => $_POST['phone'] ?? '',
                        'gender' => $_POST['gender'] ?? 'other'
                    ];
                    $this->model('Patient')->create($patientData);
                }
                
                // Show success message and redirect to login
                $_SESSION['message'] = 'Registration successful! Please login.';
                redirect('auth/login');
            } else {
                $error = 'Registration failed. Email may already be in use.';
                $this->view('auth/register', ['error' => $error]);
            }
        } else {
            $this->view('auth/register', []);
        }
    }
}
