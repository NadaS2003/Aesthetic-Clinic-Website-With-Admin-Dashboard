@extends('admin.maindesign')

@section('content')

        <div class="row">
            <div class="col-sm-4 grid-margin">
                <div class="card">
                        <!-- مثال البطاقة للأطباء -->
                        <div class="card-body">
                            <h5>Total Doctors</h5>
                            <div class="row">
                                <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                    <div class="d-flex d-sm-block d-md-flex align-items-center">
                                        <h2 class="mb-0">{{ $doctorsCount }}</h2>
                                    </div>
                                </div>
                                <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                                    <i class="icon-lg mdi mdi-account-multiple text-primary ml-auto"></i>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
            <div class="col-sm-4 grid-margin">
                <div class="card">
                        <div class="card-body">
                            <h5>Total Bookings</h5>
                            <div class="row">
                                <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                    <div class="d-flex d-sm-block d-md-flex align-items-center">
                                        <h2 class="mb-0">{{ $bookingsCount }}</h2>
                                    </div>
                                </div>
                                <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                                    <i class="icon-lg mdi mdi-calendar-check text-danger ml-auto"></i>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
            <div class="col-sm-4 grid-margin">
                <div class="card">
                        <div class="card-body">
                            <h5>Pending Bookings</h5>
                            <div class="row">
                                <div class="col-8 col-sm-12 col-xl-8 my-auto">
                                    <div class="d-flex d-sm-block d-md-flex align-items-center">
                                        <h2 class="mb-0">{{ $pendingBookings }}</h2>
                                    </div>
                                </div>
                                <div class="col-4 col-sm-12 col-xl-4 text-center text-xl-right">
                                    <i class="icon-lg mdi mdi-calendar-clock text-success ml-auto"></i>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>

        <!-- آخر 5 طلبات حجز -->
        <div class="row">
            <div class="col-12 grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Latest Booking Requests</h4>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>Client Name</th>
                                    <th>Doctor</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($latestBookings as $booking)
                                    <tr>
                                        <td>{{ $booking->patient_name }}</td>
                                        <td>{{ $booking->doctor->doctors_name ?? 'N/A' }}</td>
                                        <td>{{ $booking->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="badge badge-outline-{{ $booking->status == 'pending' ? 'warning' : ($booking->status == 'approved' ? 'success' : 'danger') }}">
                                                {{ ucfirst($booking->status) }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
