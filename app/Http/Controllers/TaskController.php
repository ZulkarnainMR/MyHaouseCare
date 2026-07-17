<?php

namespace App\Http\Controllers;

// Kita guna BaseController supaya selari dengan MyController anda
use Illuminate\Routing\Controller as BaseController;
use Request;
use DB;
use Session;




class TaskController extends BaseController
{
    // Fungsi sedia ada (JANGAN PADAM, biarkan ia di situ)
    public function create()
    {
        return view('template.input'); 
    }

    // --- TAMBAH KOD INI DI BAWAH FUNGSI create() ---
    
    public function dashboard()
    {
        // Ini akan memanggil fail resources/views/dashboard.blade.php
        return view('dashboard');
    }
}