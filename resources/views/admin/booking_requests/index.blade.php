@extends('admin.maindesign')

@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Booking Requests</h4>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Phone</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($requests as $request)
                        <tr>
                            <td>{{ $request->patient_name }}</td>
                            <td>{{ $request->doctor->doctors_name ?? 'Not Selected' }}</td>
                            <td>{{ $request->phone }}</td>
                            <td>{{ ucfirst($request->contact_method) }}</td>
                            <td>
                            <span class="badge badge-{{
                                $request->status == 'new' ? 'danger' :
                                ($request->status == 'contacted' ? 'warning' : 'success')
                            }}">
                                {{ ucfirst($request->status) }}
                            </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('booking.requests.status', $request->id) }}">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="form-control form-control-sm">
                                        <option value="new" @selected($request->status=='new')>New</option>
                                        <option value="contacted" @selected($request->status=='contacted')>Contacted</option>
                                        <option value="archived" @selected($request->status=='archived')>Archived</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
