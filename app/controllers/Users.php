<?php

class Users extends BaseController
{
    protected $allowedRoles = ['superadmin', 'admin'];

    public function index()
    {
        $data['judul'] = 'Manajemen User';
        $userModel = $this->model('User_model');

        if ($_SESSION['role'] === 'superadmin') {
            $data['users'] = $userModel->getAllUsers();
        } elseif ($_SESSION['role'] === 'admin') {
            $data['users'] = $userModel->getAllExceptSuperadminAndAdmin($_SESSION['user_id']);
        } else {
            $data['users'] = [$userModel->getUserById($_SESSION['user_id'])];
        }

        $this->view('templates/header', $data);
        $this->view('users/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['judul'] = 'Tambah User';
        $userModel = $this->model('User_model');
        $logModel  = $this->model('Log_model');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($userModel->isEmailExists($_POST['email'])) {
                Flasher::setFlash('Gagal', 'Email sudah terdaftar', 'error');
                header('Location: ' . BASEURL . '/users/tambah');
                exit;
            }

            if ($_SESSION['role'] === 'superadmin' && $_POST['role'] === 'superadmin') {
                Flasher::setFlash('Akses Ditolak', 'Superadmin tidak dapat menambah Superadmin lain', 'error');
                header('Location: ' . BASEURL . '/users');
                exit;
            }
            if ($_SESSION['role'] === 'admin' && in_array($_POST['role'], ['superadmin', 'admin'])) {
                Flasher::setFlash('Akses Ditolak', 'Admin tidak boleh membuat Superadmin atau Admin lain', 'error');
                header('Location: ' . BASEURL . '/users');
                exit;
            }
            if ($userModel->tambahUser($_POST) > 0) {
                $emailBaru = htmlspecialchars($_POST['email']);
                $roleBaru  = htmlspecialchars($_POST['role']);
                $statusBaru = isset($_POST['is_active']) ? 'Aktif' : 'Nonaktif';

                $logModel->insertLog(
                    $_SESSION['user_id'],
                    "Menambahkan user baru ({$emailBaru}) dengan role {$roleBaru} dan status {$statusBaru}"
                );

                Flasher::setFlash('Berhasil', 'ditambahkan', 'success');
                header('Location: ' . BASEURL . '/users');
                exit;
            } else {
                Flasher::setFlash('Gagal', 'menambahkan user', 'error');
            }
        }

        $this->view('templates/header', $data);
        $this->view('users/tambah', $data);
        $this->view('templates/footer');
    }


    public function toggle($id)
    {
        $userModel = $this->model('User_model');
        $user = $userModel->getUserById($id);

        if ($id == $_SESSION['user_id']) {
            Flasher::setFlash('Akses Ditolak', 'Anda tidak dapat menonaktifkan akun Anda sendiri', 'error');
            header('Location: ' . BASEURL . '/users');
            exit;
        }
        if ($_SESSION['role'] === 'admin') {
            if ($user['role'] === 'superadmin') {
                Flasher::setFlash('Akses Ditolak', 'Admin tidak boleh menonaktifkan Superadmin', 'error');
                header('Location: ' . BASEURL . '/users');
                exit;
            }

            if ($user['role'] === 'admin') {
                Flasher::setFlash('Akses Ditolak', 'Admin tidak boleh menonaktifkan Admin lain', 'error');
                header('Location: ' . BASEURL . '/users');
                exit;
            }
        }

        if ($_SESSION['role'] === 'admin' && $user['role'] === 'superadmin') {
            Flasher::setFlash('Akses Ditolak', 'Admin tidak boleh mengubah status Superadmin', 'error');
            header('Location: ' . BASEURL . '/users');
            exit;
        }

        $newStatus = ($user['is_active'] == 1) ? 0 : 1;
        $userModel->updateStatus($id, $newStatus);

        $this->model('Log_model')->insertLog(
            $_SESSION['user_id'],
            "Mengubah status user ({$user['email']}) menjadi " . ($newStatus ? 'Aktif' : 'Nonaktif')
        );

        Flasher::setFlash('Status user berhasil diubah', '', 'success');
        header('Location: ' . BASEURL . '/users');
        exit;
    }

    public function edit($id)
    {
        $data['judul'] = 'Edit User';
        $userModel = $this->model('User_model');
        $logModel  = $this->model('Log_model');
        $data['user'] = $userModel->getUserById($id);

        if ($_SESSION['role'] === 'admin') {
            if ($data['user']['role'] === 'superadmin') {
                Flasher::setFlash('Akses Ditolak', 'Admin tidak boleh mengedit Superadmin', 'error');
                header('Location: ' . BASEURL . '/users');
                exit;
            }

            if ($data['user']['role'] === 'admin' && $data['user']['user_id'] !== $_SESSION['user_id']) {
                Flasher::setFlash('Akses Ditolak', 'Admin tidak boleh mengedit admin lain', 'error');
                header('Location: ' . BASEURL . '/users');
                exit;
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($_SESSION['role'] === 'admin' && in_array($_POST['role'], ['superadmin', 'admin'])) {
                if ($data['user']['user_id'] !== $_SESSION['user_id']) {
                    Flasher::setFlash('Akses Ditolak', 'Admin tidak boleh mengubah role menjadi Admin atau Superadmin', 'error');
                    header('Location: ' . BASEURL . '/users');
                    exit;
                }
            }

            if ($_SESSION['role'] === 'superadmin' && $_SESSION['user_id'] == $id) {
                if (isset($_POST['role']) && $_POST['role'] !== 'superadmin') {
                    Flasher::setFlash('Akses Ditolak', 'Superadmin tidak dapat menurunkan perannya sendiri', 'error');
                    header('Location: ' . BASEURL . '/users');
                    exit;
                }
            }

            if ($userModel->isEmailExists($_POST['email'], $_POST['user_id'])) {
                Flasher::setFlash('Gagal', 'Email sudah digunakan oleh user lain', 'error');
                header('Location: ' . BASEURL . '/users/edit/' . $id);
                exit;
            }

            $result = $userModel->updateUser($_POST);

            if ($result['rows'] > 0) {
                $editedEmail = $data['user']['email'];
                $logDetail = implode(', ', $result['changes']);
                $logText = "Mengedit user ({$editedEmail}): {$logDetail}";

                $logModel->insertLog($_SESSION['user_id'], $logText);

                Flasher::setFlash('Berhasil', 'diperbarui', 'success');
            } else {
                Flasher::setFlash('Tidak ada perubahan data', '', 'info');
            }

            header('Location: ' . BASEURL . '/users');
            exit;
        }

        $this->view('templates/header', $data);
        $this->view('users/edit', $data);
        $this->view('templates/footer');
    }


    public function hapus($id)
    {
        $user = $this->model('User_model')->getUserById($id);

        if ($user['role'] === 'superadmin') {
            Flasher::setFlash('Akses Ditolak', 'Akun Superadmin tidak dapat dihapus', 'error');
            header('Location: ' . BASEURL . '/users');
            exit;
        }
        if ($id == $_SESSION['user_id']) {
            Flasher::setFlash('Akses Ditolak', 'Anda tidak dapat menghapus akun Anda sendiri', 'error');
            header('Location: ' . BASEURL . '/users');
            exit;
        }
        if ($_SESSION['role'] === 'admin' && $user['role'] === 'admin') {
            Flasher::setFlash('Akses Ditolak', 'Admin tidak boleh menghapus admin lain', 'error');
            header('Location: ' . BASEURL . '/users');
            exit;
        }

        $this->model('Log_model')->insertLog($_SESSION['user_id'], "Menghapus user: {$user['email']}");
        if ($this->model('User_model')->hapusUser($id) > 0) {
            Flasher::setFlash('Berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/users');
            exit;
        }
    }
}
