<?php

namespace App\Http\Controllers\Admin\Hrga;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminHrgaController extends Controller
{
    /**
     * Display the HRGA dashboard.
     */
    public function index()
    {
        return view('admin.hrga.dashboardhrga');
    }
}