<?php
class AdminController extends Controller {
    public function index() {
        // In a real app, check for admin session here
        $this->view('admin/dashboard');
    }
}
