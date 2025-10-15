<?php

require_once 'Controller.php';

class BaseController extends Controller
{
    protected $allowedRoles = [];
    protected $requiredFeature = null;

    public function __construct()
    {
        parent::__construct();

        AuthMiddleware::isAuthenticated();

        if (!empty($this->allowedRoles)) {
            AuthMiddleware::requireRole($this->allowedRoles);
        }

        $this->data['user'] = [
            'id'    => $_SESSION['user_id'] ?? null,
            'email' => $_SESSION['email'] ?? null,
            'role'  => $_SESSION['role'] ?? null
        ];
    }
}
