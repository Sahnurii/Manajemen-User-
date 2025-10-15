<?php

class Log_model
{
    private $table = 'user_logs';
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function insertLog($user_id, $activity)
    {
        $this->db->query("INSERT INTO {$this->table} (user_id, activity) VALUES (:user_id, :activity)");
        $this->db->bind('user_id', $user_id);
        $this->db->bind('activity', $activity);
        $this->db->execute();
    }

    public function getLogsByRole($role)
    {
        if ($role === 'superadmin') {
            $this->db->query("SELECT l.*, u.email, u.role 
                          FROM {$this->table} l 
                          JOIN users u ON u.user_id = l.user_id 
                          ORDER BY l.created_at DESC");
        } elseif ($role === 'admin') {
            $this->db->query("SELECT l.*, u.email, u.role 
                          FROM {$this->table} l 
                          JOIN users u ON u.user_id = l.user_id 
                          WHERE (u.role IN ('operator', 'validator') OR u.user_id = :id)
                          ORDER BY l.created_at DESC");
            $this->db->bind('id', $_SESSION['user_id']);
        } else {
            $this->db->query("SELECT l.*, u.email, u.role 
                          FROM {$this->table} l 
                          JOIN users u ON u.user_id = l.user_id 
                          WHERE u.user_id = :id
                          ORDER BY l.created_at DESC");
            $this->db->bind('id', $_SESSION['user_id']);
        }

        return $this->db->resultSet();
    }

    public function getFilteredLogs($userRole, $roleFilter = '', $typeFilter = '', $dateFrom = '', $dateTo = '')
    {
        $sql = "SELECT l.*, u.email, u.role 
            FROM {$this->table} l 
            JOIN users u ON u.user_id = l.user_id 
            WHERE 1=1 ";

        if ($userRole === 'admin') {
            $sql .= "AND (u.role IN ('operator', 'validator') OR u.user_id = :uid) ";
        } elseif ($userRole !== 'superadmin') {
            $sql .= "AND u.user_id = :uid ";
        }

        if (!empty($roleFilter)) {
            $sql .= "AND u.role = :roleFilter ";
        }

        if (!empty($typeFilter)) {
            $sql .= "AND l.activity LIKE :typeFilter ";
        }

        if (!empty($dateFrom) && !empty($dateTo)) {
            $sql .= "AND DATE(l.created_at) BETWEEN :from AND :to ";
        }

        $sql .= "ORDER BY l.created_at DESC";

        $this->db->query($sql);

        if ($userRole === 'admin' || $userRole !== 'superadmin') {
            $this->db->bind('uid', $_SESSION['user_id']);
        }
        if (!empty($roleFilter)) {
            $this->db->bind('roleFilter', $roleFilter);
        }
        if (!empty($typeFilter)) {
            $this->db->bind('typeFilter', "%$typeFilter%");
        }
        if (!empty($dateFrom) && !empty($dateTo)) {
            $this->db->bind('from', $dateFrom);
            $this->db->bind('to', $dateTo);
        }

        return $this->db->resultSet();
    }
}
