<?php
/**
 * Controller Autentikasi.
 */
class AuthController extends Controller
{
    /**
     * GET /login - Tampilkan halaman login.
     */
    public function showLogin()
    {
        if (is_logged_in()) {
            redirect('dashboard');
        }

        view('auth/login', [
            'title' => 'Login',
        ], 'auth');
    }

    /**
     * POST /login - Proses login.
     */
    public function login()
    {
        csrf_verify();

        $username = trim(input('username'));
        $password = input('password');

        $errors = validate($_POST, [
            'username' => 'required',
            'password' => 'required',
        ]);

        if (!empty($errors)) {
            with_errors($errors, ['username' => $username]);
            set_flash('error', 'Username dan password wajib diisi.');
            redirect('login');
        }

        $user = new User();
        $result = $user->login($username, $password);

        if (!$result) {
            set_flash('error', 'Username atau password salah, atau akun tidak aktif.');
            redirect('login');
        }

        $_SESSION['flash']['success'][] = 'Selamat datang, ' . $result['nama'] . '!';
        redirect('dashboard');
    }

    /**
     * GET/POST /logout - Proses logout.
     */
    public function logout()
    {
        $user = new User();
        $user->logout();
        redirect('login');
    }
}
