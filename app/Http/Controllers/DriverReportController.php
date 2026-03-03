<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DriverReportController extends Controller
{
    public function index()
    {
        // هنا تجلب البيانات حسب الحاجة
        return view('reports.drivers');
    }
}
