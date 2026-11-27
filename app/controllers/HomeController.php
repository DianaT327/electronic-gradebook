<?php

class HomeController
{
    public function index(): void
    {
        $title = 'Электронная зачётная книжка';
        $message = 'Добро пожаловать в систему!';
        
        require __DIR__ . '/../views/home.php';
    }
}