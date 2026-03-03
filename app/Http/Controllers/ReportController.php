<?php

namespace App\Http\Controllers;

use App\Models\BookingRequest;
use App\Models\Doctor;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        // كل الحجوزات لتقرير
        $bookings = BookingRequest::with('doctor')->orderBy('date', 'desc')->get();

        // كل الأطباء للتصفية أو عرض التقارير حسب الطبيب
        $doctors = Doctor::all();

        return view('admin.reports.index', compact('bookings', 'doctors'));
    }
}
