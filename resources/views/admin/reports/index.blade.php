@extends('admin.maindesign')

@section('content')
    <div class="row">
        <div class="col-12 grid-margin">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Reports</h4>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Client Name</th>
                                <th>Doctor</th>
                                <th>Status</th>
                                <th>Created At</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($bookings as $booking)
                                <tr>
                                    <td>{{ $booking->patient_name }}</td>
                                    <td>{{ $booking->doctor->doctors_name ?? 'N/A' }}</td>
                                    <td>
                                        <div class="badge badge-outline-{{ $booking->status == 'pending' ? 'warning' : ($booking->status == 'approved' ? 'success' : 'danger') }}">
                                            {{ ucfirst($booking->status) }}
                                        </div>
                                    </td>
                                    <td>{{ $booking->created_at->format('d M Y') }}</td>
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
