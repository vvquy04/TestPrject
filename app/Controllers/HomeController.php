<?php
namespace App\Controllers;

/**
 * Home Controller
 * Handles landing page
 */
class HomeController extends BaseController
{
    /**
     * Display landing page
     */
    public function index()
    {
        // Use the old landing page design
        require_once BASE_PATH . '/landing.php';
        exit;
    }
}
