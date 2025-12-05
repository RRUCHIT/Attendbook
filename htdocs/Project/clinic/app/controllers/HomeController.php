<?php
class HomeController extends Controller
{
    public function index()
    {
        // Load the home view
        $this->view('home');
    }
}