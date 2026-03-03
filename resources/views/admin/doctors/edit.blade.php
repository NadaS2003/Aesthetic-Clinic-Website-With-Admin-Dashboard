{{--@extends('admin.maindesign')--}}
{{--@section('content')--}}
{{--    <div class="row">--}}
{{--        <div class="col-md-12 grid-margin stretch-card">--}}
{{--            <div class="card">--}}
{{--                <div class="card-body">--}}
{{--                    <form class="forms-sample" method="POST" enctype="multipart/form-data" action="{{route('doctors.update', $doctor->id) }}">--}}
{{--                        @csrf--}}
{{--                        @method('PUT')--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="exampleInputDoctorName1">Doctor Name</label>--}}
{{--                            <input type="text" class="form-control" id="exampleInputDoctorName1" name="doctors_name"   placeholder="Doctor Name">--}}
{{--                        </div>--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="exampleInputPhoneNumber1">Doctor Phone Number</label>--}}
{{--                            <input type="text" class="form-control" id="exampleInputPhoneNumber1" name="doctors_phone" placeholder="Doctor Phone Number">--}}
{{--                        </div>--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="exampleInputSpeciality1">Speciality</label>--}}
{{--                            <input type="text" class="form-control" id="exampleInputSpeciality1" name="speciality"  placeholder="Speciality">--}}
{{--                        </div>--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="exampleInputRoomNumber1">Room Number</label>--}}
{{--                            <input type="text" class="form-control" id="exampleInputRoomNumber1" name="room_number"   placeholder="Room Number">--}}
{{--                        </div>--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="exampleInputDoctorImage1">Upload Doctor's Image</label>--}}
{{--                            <input type="file" class="form-control" id="exampleInputDoctorImage1" name="doctor_image"  placeholder="Upload Doctor Image">--}}
{{--                        </div>--}}
{{--                        <button type="submit" class="btn btn-primary mr-2">Update Doctor</button>--}}
{{--                        <a href="{{ route('doctors.list') }}" class="btn btn-secondary">Cancel</a>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

{{--    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>--}}

{{--    @if(session('success'))--}}
{{--        <script>--}}
{{--            const Toast = Swal.mixin({--}}
{{--                toast: true,--}}
{{--                position: 'top-end',--}}
{{--                showConfirmButton: false,--}}
{{--                timer: 3000,--}}
{{--                timerProgressBar: true,--}}
{{--                iconColor: '#4CAF50',--}}
{{--                background: '#1e1e2d',--}}
{{--                color: '#fff',--}}
{{--                didOpen: (toast) => {--}}
{{--                    toast.addEventListener('mouseenter', Swal.stopTimer)--}}
{{--                    toast.addEventListener('mouseleave', Swal.resumeTimer)--}}
{{--                }--}}
{{--            });--}}

{{--            Toast.fire({--}}
{{--                icon: 'success',--}}
{{--                title: 'Doctor added successfully !'--}}
{{--            });--}}
{{--        </script>--}}
{{--    @endif--}}

{{--@endsection--}}

@extends('admin.maindesign')
