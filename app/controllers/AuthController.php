<?php
class AuthController extends Controller
{
    public function registerForm(): void
    {
        $this->view('auth/register', [
            'title' => 'Create Account',
            'errors' => [],
            'old' => [],
        ]);
    }

    public function register(): void
    {
        Csrf::requireValid();

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'password' => $_POST['password'] ?? '',
            'password_confirmation' => $_POST['password_confirmation'] ?? '',
            'role' => $_POST['role'] ?? 'member',
            'address' => trim($_POST['address'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
        ];

        $old = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'address' => $data['address'],
            'phone' => $data['phone'],
        ];

        $validator = new Validator();
        $validator
            ->required('name', $data['name'], 'Full name')
            ->required('email', $data['email'], 'Email')
            ->email('email', $data['email'])
            ->required('password', $data['password'], 'Password')
            ->min('password', $data['password'], 8, 'Password')
            ->required('password_confirmation', $data['password_confirmation'], 'Confirm password')
            ->required('address', $data['address'], 'Address')
            ->required('phone', $data['phone'], 'Phone')
            ->in('role', $data['role'], ['admin', 'member'], 'Role');

        if ($data['password'] !== '' && !preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,}$/', $data['password'])) {
            $validator->errors['password'] = 'Password must be at least 8 characters and include both letters and numbers.';
        }

        if ($data['password'] !== $data['password_confirmation']) {
            $validator->errors['password_confirmation'] = 'Password confirmation does not match.';
        }

        if ($data['phone'] !== '' && !preg_match('/^[0-9+\-\s]{7,35}$/', $data['phone'])) {
            $validator->errors['phone'] = 'Phone number may contain only numbers, spaces, + and - signs.';
        }

        $userModel = new User();

        try {
            if ($data['email'] !== '' && $userModel->findByEmail($data['email'])) {
                $validator->errors['email'] = 'This email is already registered. Please use another email or login.';
            }

            if (!$validator->passes()) {
                $this->view('auth/register', [
                    'title' => 'Create Account',
                    'errors' => $validator->errors,
                    'old' => $old,
                ]);
                return;
            }

            $newUserId = $userModel->create($data);
            $newUser = $userModel->find($newUserId);

            if (!$newUser) {
                Session::flash('error', 'Account was created, but automatic login failed. Please login manually.');
                redirect('/login');
            }

            Auth::login($newUser, false);
            Session::flash('success', 'Account created successfully. Welcome to ' . APP_NAME . '.');
            redirect($newUser['role'] === 'admin' ? '/admin/dashboard' : '/');
        } catch (PDOException $e) {
            $message = 'Registration failed. Please check your information and try again.';

            if ($e->getCode() === '23000') {
                $message = 'This email is already registered. Please use another email or login.';
                $validator->errors['email'] = $message;
            } elseif (APP_ENV === 'development') {
                $validator->errors['database'] = 'Database error: ' . $e->getMessage();
            } else {
                $validator->errors['database'] = $message;
            }

            $this->view('auth/register', [
                'title' => 'Create Account',
                'errors' => $validator->errors,
                'old' => $old,
            ]);
        }
    }

    public function loginForm(): void
    {
        $this->view('auth/login', ['title' => 'Login', 'errors' => [], 'old' => []]);
    }

    public function login(): void
    {
        Csrf::requireValid();

        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);
        $errors = [];

        if ($email === '') {
            $errors['email'] = 'Email is required.';
        }
        if ($password === '') {
            $errors['password'] = 'Password is required.';
        }

        if ($errors) {
            $this->view('auth/login', ['title' => 'Login', 'errors' => $errors, 'old' => ['email' => $email]]);
            return;
        }

        $user = (new User())->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors['email'] = 'Invalid email or password.';
            $this->view('auth/login', ['title' => 'Login', 'errors' => $errors, 'old' => ['email' => $email]]);
            return;
        }

        Auth::login($user, $remember);
        Session::flash('success', 'Logged in successfully.');
        redirect($user['role'] === 'admin' ? '/admin/dashboard' : '/');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}
