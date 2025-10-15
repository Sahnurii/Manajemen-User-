<?php

class Auth extends Controller
{
    public function index()
    {
        $this->view('auth/index');
    }

    public function process()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            $user = $this->model('User_model')->getUserByEmail($email);

            if (!$user) {
                Flasher::setFlash('Login Gagal', 'Email tidak ditemukan', 'error');
                header('Location: ' . BASEURL . '/auth');
                exit;
            }

            if ((int)$user['is_active'] !== 1) {
                Flasher::setFlash('Login Gagal', 'Akun belum aktif', 'warning');
                header('Location: ' . BASEURL . '/auth');
                exit;
            }

            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                $logModel = $this->model('Log_model');
                $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
                $ua = $_SERVER['HTTP_USER_AGENT'] ?? '-';

                if (stripos($ua, 'Chrome') !== false) $browser = 'Chrome';
                elseif (stripos($ua, 'Firefox') !== false) $browser = 'Firefox';
                elseif (stripos($ua, 'Edge') !== false) $browser = 'Edge';
                elseif (stripos($ua, 'Safari') !== false) $browser = 'Safari';
                else $browser = 'Unknown';

                if (stripos($ua, 'Windows') !== false) $os = 'Windows';
                elseif (stripos($ua, 'Mac') !== false) $os = 'MacOS';
                elseif (stripos($ua, 'Linux') !== false) $os = 'Linux';
                elseif (stripos($ua, 'Android') !== false) $os = 'Android';
                elseif (stripos($ua, 'iPhone') !== false) $os = 'iOS';
                else $os = 'Unknown OS';

                $logModel->insertLog($user['user_id'], "Login ke sistem ($ip | $browser – $os)");

                Flasher::setFlash('Login Berhasil', 'Selamat datang!', 'success');
                header('Location: ' . BASEURL . '/dashboard');
                exit;
            } else {
                Flasher::setFlash('Login Gagal', 'Email atau password salah', 'error');
                header('Location: ' . BASEURL . '/auth');
                exit;
            }
        }
    }


    public function logout()
    {
        session_start();

        if (isset($_SESSION['user_id'])) {
            $logModel = $this->model('Log_model');
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? '-';

            if (stripos($ua, 'Chrome') !== false) $browser = 'Chrome';
            elseif (stripos($ua, 'Firefox') !== false) $browser = 'Firefox';
            elseif (stripos($ua, 'Edge') !== false) $browser = 'Edge';
            elseif (stripos($ua, 'Safari') !== false) $browser = 'Safari';
            else $browser = 'Unknown';

            if (stripos($ua, 'Windows') !== false) $os = 'Windows';
            elseif (stripos($ua, 'Mac') !== false) $os = 'MacOS';
            elseif (stripos($ua, 'Linux') !== false) $os = 'Linux';
            elseif (stripos($ua, 'Android') !== false) $os = 'Android';
            elseif (stripos($ua, 'iPhone') !== false) $os = 'iOS';
            else $os = 'Unknown OS';

            $logModel->insertLog($_SESSION['user_id'], "Logout dari sistem ($ip | $browser – $os)");
        }

        session_unset();
        session_destroy();
        header('Location: ' . BASEURL . '/auth');
        exit;
    }
}
