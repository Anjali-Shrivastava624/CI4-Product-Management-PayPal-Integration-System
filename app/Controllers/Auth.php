<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
        helper(['form', 'url']);
    }

    public function register()
    {
        // Prevent logged-in users from accessing register page
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        log_message('debug', '=== REGISTER METHOD START ===');
        log_message('debug', '=== REGISTER METHOD START ===');
        log_message('info', 'Request Method: ' . $this->request->getMethod());


        if ($this->request->getMethod() == 'POST') {
            log_message('debug', 'Register POST detected.');
            log_message('debug', 'POST Data: ' . json_encode($this->request->getPost()));

            $rules = [
                'name'              => 'required|min_length[3]',
                'email'             => 'required|valid_email|is_unique[users.email]',
                'password'          => 'required|min_length[6]',
                'password_confirm'  => 'matches[password]',
            ];

            log_message('debug', 'Validation Rules: ' . json_encode($rules));

            if (!$this->validate($rules)) {
                log_message('error', 'Validation failed: ' . json_encode($this->validator->getErrors()));
                $this->session->setFlashdata('errors', $this->validator->getErrors());
                return redirect()->back()->withInput();
            }

            $data = [
                'name'      => $this->request->getPost('name'),
                'email'     => $this->request->getPost('email'),
                'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'phone'     => $this->request->getPost('phone'),
                'address'   => $this->request->getPost('address'),
            ];

            $activeDb = $this->userModel->db->database ?? '(unknown-db)';
            log_message('debug', 'Attempting to insert user with email: ' . $data['email'] . ' into DB: ' . $activeDb);

            // Attempt to save user
            $insertId = $this->userModel->insert($data, true);

            log_message('debug', 'Insert Result: ' . var_export($insertId, true));
            log_message('debug', 'Model Errors: ' . json_encode($this->userModel->errors()));
            $lastQuery = method_exists($this->userModel->db, 'getLastQuery') ? (string) $this->userModel->db->getLastQuery() : '(no last query)';
            log_message('debug', 'Last Query: ' . $lastQuery);

            if (!$insertId) {
                $modelErrors = $this->userModel->errors();
                $dbError = $this->userModel->db->error();

                log_message('error', 'Insert failed. Model Errors: ' . json_encode($modelErrors));
                log_message('error', 'DB Error: ' . json_encode($dbError));

                if (!empty($modelErrors)) {
                    $this->session->setFlashdata('errors', $modelErrors);
                    $this->session->setFlashdata('error', 'Please fix the errors below.');
                } elseif (!empty($dbError['message'])) {
                    $this->session->setFlashdata('error', 'Database error: ' . $dbError['message']);
                } else {
                    $this->session->setFlashdata('error', 'Registration failed. Please try again.');
                }

                return redirect()->back()->withInput();
            }

            log_message('debug', 'User successfully inserted with ID: ' . $insertId);

            $this->session->setFlashdata('success', 'Registration successful! Please login.');
            return redirect()->to('/auth/login');
        }

        log_message('debug', 'Register form view loaded.');
        return view('auth/register');
    }

    public function login()
    {
        // Prevent logged-in users from accessing login page
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        log_message('debug', '=== LOGIN METHOD START ===');

        if ($this->request->getMethod() == 'POST') {
            log_message('debug', 'Login POST detected.');

            $rules = [
                'email'    => 'required|valid_email',
                'password' => 'required'
            ];

            if (!$this->validate($rules)) {
                log_message('error', 'Login validation failed: ' . json_encode($this->validator->getErrors()));
                $this->session->setFlashdata('error', 'Please enter a valid email and password.');
                $this->session->setFlashdata('errors', $this->validator->getErrors());
                return redirect()->back()->withInput();
            }

            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            log_message('debug', 'Attempting login for email: ' . $email);

            $user = $this->userModel->where('email', $email)->first();

            if ($user && password_verify($password, $user['password'])) {
                log_message('debug', 'Login successful for user ID: ' . $user['id']);

                $this->session->set([
                    'user_id'    => $user['id'],
                    'user_name'  => $user['name'],
                    'user_email' => $user['email'],
                    'isLoggedIn' => true
                ]);

                $this->session->setFlashdata('success', 'Welcome back, ' . $user['name'] . '!');
                return redirect()->to('/dashboard');
            }

            log_message('warning', 'Login failed for email: ' . $email);
            $this->session->setFlashdata('error', 'Invalid email or password.');
            return redirect()->back()->withInput();
        }

        return view('auth/login');
    }

    public function logout()
    {
        log_message('debug', 'User logged out: ' . $this->session->get('user_email'));
        $this->session->destroy();
        $this->session->setFlashdata('success', 'You have been logged out successfully.');
        return redirect()->to('/auth/login');
    }
}