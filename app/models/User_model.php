<?php

class User_model
{
    private $table = 'users';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getUserByEmail($email)
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' WHERE email = :email LIMIT 1');
        $this->db->bind('email', $email);
        return $this->db->single();
    }

    public function getAllUsers()
    {
        $this->db->query('SELECT * FROM ' . $this->table . ' ORDER BY user_id DESC');
        return $this->db->resultSet();
    }

    public function isEmailExists($email, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) AS count FROM {$this->table} WHERE email = :email";
        if ($excludeId !== null) {
            $sql .= " AND user_id != :excludeId";
        }

        $this->db->query($sql);
        $this->db->bind('email', $email);
        if ($excludeId !== null) {
            $this->db->bind('excludeId', $excludeId);
        }

        $result = $this->db->single();
        return $result['count'] > 0;
    }


    public function tambahUser($data)
    {
        $this->db->query("INSERT INTO {$this->table} 
        (email, password_hash, role, is_active, created_at) 
        VALUES (:email, :password_hash, :role, :is_active, NOW())");

        $this->db->bind('email', htmlspecialchars($data['email']));
        $this->db->bind('password_hash', password_hash($data['password'], PASSWORD_DEFAULT));
        $this->db->bind('role', $data['role']);
        $this->db->bind('is_active', isset($data['is_active']) ? 1 : 0);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getUserById($id)
    {
        $this->db->query("SELECT * FROM {$this->table} WHERE user_id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function updateUser($data)
    {
        $this->db->query("SELECT * FROM {$this->table} WHERE user_id = :id");
        $this->db->bind('id', $data['user_id']);
        $oldData = $this->db->single();

        $changes = [];

        $newEmail = trim($data['email']);
        $newRole = $data['role'];
        $newIsActive = isset($data['is_active']) ? 1 : 0;
        $isPasswordChanged = !empty(trim($data['password']));

        if (strcasecmp($oldData['email'], $newEmail) !== 0) {
            $changes[] = "Email: {$oldData['email']} → {$newEmail}";
        }

        if ($oldData['role'] !== $newRole) {
            $changes[] = "Role: {$oldData['role']} → {$newRole}";
        }

        if ((int)$oldData['is_active'] !== (int)$newIsActive) {
            $oldStatus = $oldData['is_active'] ? 'Aktif' : 'Nonaktif';
            $newStatus = $newIsActive ? 'Aktif' : 'Nonaktif';
            $changes[] = "Status: {$oldStatus} → {$newStatus}";
        }

        if ($isPasswordChanged) {
            $changes[] = "Password: diubah";
        }

        if (empty($changes)) {
            return ['rows' => 0, 'changes' => []];
        }

        if ($isPasswordChanged) {
            $this->db->query("UPDATE {$this->table} 
            SET email = :email,
                password_hash = :password_hash,
                role = :role,
                is_active = :is_active,
                updated_at = NOW()
            WHERE user_id = :id");
            $this->db->bind('password_hash', password_hash($data['password'], PASSWORD_DEFAULT));
        } else {
            $this->db->query("UPDATE {$this->table} 
            SET email = :email,
                role = :role,
                is_active = :is_active,
                updated_at = NOW()
            WHERE user_id = :id");
        }

        $this->db->bind('email', htmlspecialchars($newEmail));
        $this->db->bind('role', $newRole);
        $this->db->bind('is_active', $newIsActive);
        $this->db->bind('id', $data['user_id']);
        $this->db->execute();

        return [
            'rows' => count($changes),
            'changes' => $changes
        ];
    }

    public function hapusUser($id)
    {
        $this->db->query("DELETE FROM {$this->table} WHERE user_id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updateStatus($id, $status)
    {
        $this->db->query("UPDATE {$this->table} SET is_active = :status WHERE user_id = :id");
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    public function updatePassword($id, $newPassword)
    {
        $this->db->query("UPDATE {$this->table} SET password_hash = :password, updated_at = NOW() WHERE user_id = :id");
        $this->db->bind('password', $newPassword);
        $this->db->bind('id', $id);
        return $this->db->execute();
    }

    public function getAllExceptSuperadminAndAdmin($adminId)
    {
        $this->db->query("SELECT * FROM {$this->table} 
                      WHERE (role NOT IN ('superadmin', 'admin') OR user_id = :adminId)
                      ORDER BY user_id DESC");
        $this->db->bind('adminId', $adminId);
        return $this->db->resultSet();
    }
}
