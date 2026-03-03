@extends('admin.maindesign')
@section('content')
    <div class="row">
        <div class="col-12 grid-margin stretch-card">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h4 class="card-title">Doctors List</h4>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Specialty</th>
                                <th>Room Number</th>
{{--                                <th>Actions</th>--}}
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($doctors as $doctor)
                                <tr>
                                    <td>
                                        <img src="{{asset('project_img/'.$doctor->doctor_image)}}" alt="">
                                        <span class="pl-2">{{ $doctor->doctors_name }}</span>
                                    </td>
                                    <td>{{ $doctor->doctors_phone ?? 'N/A'}}</td>
                                    <td>{{ $doctor->speciality ?? 'N/A' }}</td>
                                    <td>{{ $doctor->room_number ?? 'N/A' }}</td>
{{--                                    <td>--}}
{{--                                        <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-sm btn-primary">Edit</a>--}}
{{--                                        <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST" class="d-inline">--}}
{{--                                            @csrf--}}
{{--                                            @method('DELETE')--}}
{{--                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>--}}
{{--                                        </form>--}}
{{--                                    </td>--}}
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                        {{ $doctors->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
