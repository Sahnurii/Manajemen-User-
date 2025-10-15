<?php

class Profile extends BaseController
{
    protected $allowedRoles = ['superadmin', 'admin', 'operator', 'validator'];

    public function index()
    {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        $userModel = $this->model('User_model');
        $data['judul'] = 'Profil Saya';
        $data['user'] = $userModel->getUserById($userId);

        $this->view('templates/header', $data);
        $this->view('profile/index', $data);
        $this->view('templates/footer');
    }

    public function ubah_password()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $oldPassword = $_POST['old_password'];
            $newPassword = $_POST['new_password'];
            $confirm = $_POST['confirm_password'];

            $userModel = $this->model('User_model');
            $user = $userModel->getUserById($userId);

            if (!password_verify($oldPassword, $user['password_hash'])) {
                Flasher::setFlash('Password lama salah!', '', 'error');
                header('Location: ' . BASEURL . '/profile');
                exit;
            }

            if ($newPassword !== $confirm) {
                Flasher::setFlash('Konfirmasi password tidak cocok!', '', 'warning');
                header('Location: ' . BASEURL . '/profile');
                exit;
            }

            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
            $userModel->updatePassword($userId, $hashed);

            Flasher::setFlash('Password berhasil diubah!', '', 'success');
            header('Location: ' . BASEURL . '/profile');
            exit;
        }
    }
}
