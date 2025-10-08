<?php

namespace App\Http\Controllers;

use App\Models\Controllers;

class MataKuliahController extends Controller
{
    public function index()
    {
        $data = MataKuliah::semua();
        
    }
    //
}
