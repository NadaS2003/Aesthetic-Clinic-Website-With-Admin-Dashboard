<?php

namespace App\Http\Controllers;

use App\Models\BookingRequest;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function indexDoctor()
    {
        $doctors = Doctor::latest()->paginate(10); // جدول الأطباء مع Pagination
        return view('admin.doctors.index', compact('doctors'));
    }

    public function addDoctors()
    {
        return view('admin.doctors.add_doctors');
    }

    public function postAddDoctors(Request $request)
    {
        $doctor = new Doctor();
        $doctor->doctors_name   = $request->doctors_name;
        $doctor->speciality     = $request->speciality;
        $doctor->room_number    = $request->room_number;
        $doctor->doctors_phone  = $request->doctors_phone;

        if ($request->hasFile('doctor_image')) {

            $image = $request->file('doctor_image');

            $image_name = time().'.'.$image->getClientOriginalExtension();


            $image->move(public_path('project_img'), $image_name);

            $doctor->doctor_image = $image_name;
        }

        $doctor->save();

        return redirect()->back()->with('success', 'Doctor added successfully!');
    }

    public function editDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctors.edit', compact('doctor'));
    }
    public function updateDoctor(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:doctors,email,' . $id,
            'specialty' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->all());

        return redirect()->route('doctors.list')->with('success', 'Doctor updated successfully.');
    }
    public function destroyDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return redirect()->route('doctors.list')->with('success', 'Doctor deleted successfully.');
    }


    // app/Http/Controllers/Admin/BookingRequestController.php

    public function index()
    {
        $requests = BookingRequest::latest()->get();
        return view('admin.booking_requests.index', compact('requests'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = BookingRequest::findOrFail($id);
        $booking->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status updated successfully');
    }


    public function store(Request $request)
    {
        $request->validate([
            'patient_name'   => 'required|string|max:255',
            'email'          => 'nullable|email|max:255',
            'phone'          => 'required|string|max:20',
            'doctor_id'      => 'nullable|exists:doctors,id',
            'specialty'      => 'required|string',
            'contact_method' => 'required|in:email,whatsapp',
            'message'        => 'nullable|string',
        ]);

        BookingRequest::create([
            'patient_name'   => $request->patient_name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'doctor_id'      => $request->doctor_id,
            'specialty'      => $request->specialty,
            'contact_method' => $request->contact_method,
            'message'        => $request->message,
            'status'         => 'new',
        ]);

        return redirect()->back()->with('success', 'Booking request submitted successfully!');
    }

}
