<?php

class Logs extends BaseController
{
    protected $allowedRoles = ['superadmin', 'admin', 'validator', 'operator'];

    public function index()
    {
        $data['judul'] = 'Log Aktivitas User';

        // $data['logs'] = $this->model('Log_model')->getLogsByRole($_SESSION['role']);
        $roleFilter = $_GET['role'] ?? '';
        $typeFilter = $_GET['type'] ?? '';
        $dateFrom   = $_GET['from'] ?? '';
        $dateTo     = $_GET['to'] ?? '';

        $logModel = $this->model('Log_model');
        $data['logs'] = $logModel->getFilteredLogs($_SESSION['role'], $roleFilter, $typeFilter, $dateFrom, $dateTo);

        $this->view('templates/header', $data);
        $this->view('logs/index', $data);
        $this->view('templates/footer');
    }
}
