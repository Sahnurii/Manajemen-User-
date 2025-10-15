<?php

class Dashboard extends BaseController
{
    protected $allowedRoles = ['superadmin', 'admin', 'operator', 'validator'];

    public function index()
    {
        $data['judul'] = 'Dashboard';
        $data['email'] = $_SESSION['email'] ?? 'Guest';
        $data['role'] = $_SESSION['role'] ?? 'Tidak Diketahui';

        $userModel = $this->model('User_model');
        $logModel = $this->model('Log_model');

        // Statistik umum
        $data['total_users'] = count($userModel->getAllUsers());
        $data['active_users'] = $this->countUsersByStatus(1);
        $data['inactive_users'] = $this->countUsersByStatus(0);
        $data['total_logs'] = count($logModel->getLogsByRole($_SESSION['role']));
        $data['recent_logs'] = array_slice($logModel->getLogsByRole($_SESSION['role']), 0, 5);

        $data['role_counts'] = [
            'superadmin' => $this->countUsersByRole('superadmin'),
            'admin'      => $this->countUsersByRole('admin'),
            'operator'   => $this->countUsersByRole('operator'),
            'validator'  => $this->countUsersByRole('validator')
        ];

        switch ($_SESSION['role']) {
            case 'superadmin':
                $data['subtitle'] = '👑 Anda memiliki akses penuh ke seluruh sistem';
                break;

            case 'admin':
                $data['subtitle'] = '🧭 Anda dapat mengelola user operator & validator';
                break;

            case 'operator':
                $data['subtitle'] = '📝 Anda dapat menambah & memperbarui data pengguna (sesuai izin)';
                break;

            case 'validator':
                $data['subtitle'] = '🔍 Anda dapat memeriksa dan memvalidasi aktivitas user';
                break;

            default:
                $data['subtitle'] = 'Selamat datang di sistem';
                break;
        }

        $this->view('templates/header', $data);
        $this->view('dashboard/index', $data);
        $this->view('templates/footer');
    }

    private function countUsersByStatus($status)
    {
        $db = new Database();
        $db->query("SELECT COUNT(*) AS total FROM users WHERE is_active = :status");
        $db->bind('status', $status);
        $result = $db->single();
        return $result ? $result['total'] : 0;
    }
    private function countUsersByRole($role)
    {
        $db = new Database();
        $db->query("SELECT COUNT(*) AS total FROM users WHERE role = :role");
        $db->bind('role', $role);
        $result = $db->single();
        return $result ? $result['total'] : 0;
    }
}
