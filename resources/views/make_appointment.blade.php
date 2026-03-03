<div class="page-section">
    <div class="container">
        <h1 class="text-center wow fadeInUp">Make an Appointment</h1>

        <form action="{{route('booking.store')}}" method="POST" class="main-form">
            @csrf
            <div class="row mt-5">
                <!-- Patient Name -->
                <div class="col-12 col-sm-6 py-2 wow fadeInLeft">
                    <input type="text" name="patient_name" class="form-control" placeholder="Full name" required>
                </div>

                <!-- Email -->
                <div class="col-12 col-sm-6 py-2 wow fadeInRight">
                    <input type="email" name="email" class="form-control" placeholder="Email address" required>
                </div>

                <!-- Phone -->
                <div class="col-12 col-sm-6 py-2 wow fadeInLeft" data-wow-delay="300ms">
                    <input type="text" name="phone" class="form-control" placeholder="Phone number" required>
                </div>

                <!-- Specialty (مجال التجميل فقط) -->
                <div class="col-12 col-sm-6 py-2 wow fadeInRight" data-wow-delay="300ms">
                    <select name="specialty" class="custom-select" required>
                        <option value="">Select Specialty</option>
                        <option value="dermatology">Dermatology</option>
                        <option value="cosmetic_surgery">Cosmetic Surgery</option>
                        <option value="aesthetic_medicine">Aesthetic Medicine</option>
                        <option value="laser_treatment">Laser Treatment</option>
                        <option value="hair_transplant">Hair Transplant</option>
                    </select>
                </div>

                <!-- Doctor -->
                <div class="col-12 col-sm-6 py-2 wow fadeInLeft" data-wow-delay="300ms">
                    <select name="doctor_id" class="custom-select" required>
                        <option value="">Select Doctor</option>
                        @foreach($doctors as $doctor)
                            @if(in_array($doctor->speciality, ['dermatology', 'cosmetic_surgery', 'aesthetic_medicine', 'laser_treatment', 'hair_transplant']))
                                <option value="{{ $doctor->id }}">{{ $doctor->doctors_name }} - {{ $doctor->speciality }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <!-- Contact Method -->
                <div class="col-12 col-sm-6 py-2 wow fadeInRight" data-wow-delay="300ms">
                    <select name="contact_method" class="custom-select" required>
                        <option value="email">Email</option>
                        <option value="whatsapp">WhatsApp</option>
                    </select>
                </div>

                <!-- Message -->
                <div class="col-12 py-2 wow fadeInUp" data-wow-delay="300ms">
                    <textarea name="message" class="form-control" rows="6" placeholder="Enter message.."></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3 wow zoomIn">Submit Request</button>
        </form>
    </div>
</div>
