<?php

class HomeController
{
    public function index()
    {
        // Nạp view trang chủ
        require_once __DIR__ . '/../views/home/index.php';
    }
}
