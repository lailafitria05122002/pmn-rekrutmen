<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminMaintenanceController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.maintenance.nilai.tes.lapangan');
    }

    public function nilaiTesLapangan()
    {
        return view('admin.maintenance.nilaiteslapangan');
    }
}
