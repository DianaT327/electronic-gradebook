<?php

class AdminController
{
    private Auth $auth;
    private Statistics $statistics;
    
    public function __construct(Auth $auth, Statistics $statistics)
    {
        $this->auth = $auth;
        $this->statistics = $statistics;
    }
    
    public function index(): void
    {
        $user = $this->auth->requireRole('ADMIN');
        
        $title = 'Панель администратора';
        $csrfToken = Csrf::token();
        $activePage = 'dashboard';
        
        $stats = $this->statistics->getOverview();
        
        require __DIR__ . '/../views/admin/dashboard.php';
    }
}