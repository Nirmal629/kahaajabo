@extends('Frontend.Includes.main')
@section('main_content')

<style>
.box {
    width: 100%;
}

.box h6 {
    font-size: 14px;
    margin-bottom: 8px;
}

.box input {
    width: 100%;
    min-width: 0;
    height: 42px;
    font-size: 13px;
}
</style>
<!-----banner------>
<section class="banner">
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            @foreach ($get_banner as $get_bannerVal)
                <div class="swiper-slide">
                    <div class="image-box">
                        <figure class="image_wrap">
                            <img src="{{\App\Helpers\LocationHelper::imageUrl('uploads/home-dynamic/'.$get_bannerVal->banner_image)}}" class="img-fluid h-100 w-100" alt="banner" />
                        </figure>
                        <div class="banner-content">
                            <h1>{{ $get_bannerVal->banner_title }}</h1>
                            <h4>{{ $get_bannerVal->banner_sub_title }}</h4>
                            <p>{{ $get_bannerVal->banner_description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

</section>

<section class="booking-form">
    <div class="cust_container">
        <div class="card_wrap">

            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="pills-home-tab" data-toggle="pill"
                        href="#pills-home" role="tab">
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                name="exampleRadios" id="exampleRadios1"
                                value="one_way" checked>
                            <label class="form-check-label" for="exampleRadios1">
                                One Way
                            </label>
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" id="pills-profile-tab" data-toggle="pill"
                        href="#pills-profile" role="tab">
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                name="exampleRadios" id="exampleRadios2"
                                value="round_trip">
                            <label class="form-check-label" for="exampleRadios2">
                                Round Trip
                            </label>
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" id="pills-contact-tab" data-toggle="pill"
                        href="#pills-contact" role="tab">
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                name="exampleRadios" id="exampleRadios3"
                                value="road_trip">
                            <label class="form-check-label" for="exampleRadios3">
                                Road Trip
                            </label>
                        </div>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" id="pills-local-tab" data-toggle="pill"
                        href="#pills-local" role="tab">
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                name="exampleRadios" id="exampleRadios4"
                                value="local_transfer">
                            <label class="form-check-label" for="exampleRadios4">
                                Local Transfer
                            </label>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home"
                    role="tabpanel" aria-labelledby="pills-home-tab">

                    <form id="rideBookingForm" method="POST">
                        @csrf

                        <div class="row">

                            <div class="col-md col-12">
                                <div class="box">
                                    <h6>Pick Up Location</h6>
                                    <input type="text" name="pickup_location"
                                        class="form-control"
                                        placeholder="City or Airport" required>
                                </div>
                            </div>

                            <div class="col-md col-12">
                                <div class="box">
                                    <h6>Drop Location</h6>
                                    <input type="text" name="drop_location"
                                        class="form-control"
                                        placeholder="City or Airport" required>
                                </div>
                            </div>

                            <div class="col-md col-12">
                                <div class="box">
                                    <h6>Pickup Date</h6>
                                    <input type="date" name="pickup_date"
                                        class="form-control"
                                        min="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>

                            <div class="col-md col-12">
                                <div class="box">
                                    <h6>Pickup Time</h6>
                                    <input type="time" name="pickup_time"
                                        class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md col-12">
                                <div class="box">
                                    <h6>Vehicle Category</h6>
                                    <select name="vehicle_category"
                                        class="form-control" required>
                                        <option value="">Choose..</option>
                                        @foreach ($vehicle_types as $vehicle_typesVal)
                                            <option value="{{ $vehicle_typesVal->id }}">
                                                {{ $vehicle_typesVal->vehicle_type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="text-center mt-4" id="calculateButtonWrapper">
                            <button type="submit" id="calculateFareBtn"
                                class="Primary-btn request_btn">
                                Calculate Ride Fare
                                <i class="fa-solid fa-arrow-right ml-2"></i>
                            </button>
                        </div>

                    </form>

                    <!-- FARE RESULT -->
                    <div id="fareResult" style="display:none;">

                        <div class="fare-result-card">

                            <div class="fare-result-content">

                                <div class="fare-price">
                                    <span class="fare-label">Estimated Ride Fare</span>
                                    <h2 id="totalFare">₹0.00</h2>
                                </div>

                                <div class="fare-distance">
                                    <span class="fare-label">Total Distance</span>
                                    <h3 id="totalDistance">0 KM</h3>
                                </div>

                            </div>

                        </div>

                        <!-- BOOK NOW BUTTON BELOW THE CARD -->
                        {{-- <div class="text-center mt-4">
                            <a href="javascript:void(0)" id="bookNowBtn"
                                class="Primary-btn request_btn">
                                <i class="fa-solid fa-car mr-2"></i>
                                Book Now
                                <i class="fa-solid fa-arrow-right ml-2"></i>
                            </a>
                        </div> --}}

                    </div>

                    <!-- ERROR MESSAGE -->
                    <div id="fareError" class="alert alert-danger mt-3"
                        style="display:none;">
                    </div>

                </div>
                {{-- <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                    <div class="row">
                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Pick Up Location</h6>
                                <input type="text" placeholder="City or Airport">
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Drop Location</h6>
                                <input type="text" placeholder="City or Airport">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Pickup Date</h6>
                                <input type="date" placeholder="">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Mobile No</h6>
                                <input type="text" placeholder="9100000766">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                    <div class="row">
                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Pick Up Location</h6>
                                <input type="text" placeholder="City or Airport">
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Drop Location</h6>
                                <input type="text" placeholder="City or Airport">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Pickup Date</h6>
                                <input type="date" placeholder="">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Mobile No</h6>
                                <input type="text" placeholder="9100000766">
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="tab-pane fade" id="pills-local" role="tabpanel" aria-labelledby="pills-local-tab">
                    <div class="row">
                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Pick Up Location</h6>
                                <input type="text" placeholder="City or Airport">
                            </div>
                        </div>

                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Drop Location</h6>
                                <input type="text" placeholder="City or Airport">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Pickup Date</h6>
                                <input type="date" placeholder="">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="box">
                                <h6>Mobile No</h6>
                                <input type="text" placeholder="9100000766">
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>

        </div>
        {{-- <button class="Primary-btn request_btn"><i class="fa-solid fa-phone mr-2"></i>Request Ride Confirmation</button> --}}
        <a href="javascript:void(0)" id="bookNowBtn"
            class="Primary-btn request_btn" style="display: none;">
            <i class="fa-solid fa-car mr-2"></i>
            Book Now
            <i class="fa-solid fa-arrow-right ml-2"></i>
        </a>
    </div>
</section>


<!-----car-hire----->
<section class="car-hire">
    <div class="cust_container">
        <div class="section-top">
            <h2>{{ $get_home_details->sectionSecond_title }}</h2>
            <p>{{ $get_home_details->sectionSection_description }}</p>
        </div>
        <div class="row">
            @foreach ($vehicle_rates as $vehicle_ratesVal)
                <div class="col-md-3 col-12">
                    <div class="box text-center">
                        <img src="{{\App\Helpers\LocationHelper::imageUrl('uploads/vehicle-rate/'.$vehicle_ratesVal->vehicle_image)}}" alt="" class="img-fluid mb-3" />
                        <h5 class="mb-2">
                            {{ $vehicle_ratesVal->vehicleType?->vehicle_type }}
                                / {{ $vehicle_ratesVal->vehicle_name }}
                        </h5>
                        <h6 class="mb-3">
                            ₹{{ number_format($vehicle_ratesVal->price_per_km, 2) }} / KM
                        </h6>
                        <button class="Primary-btn">Book Now</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!---popular-destination----->

<section class="popular-destination">
    <div class="cust_container">
        <div class="mb-5">
            <h3 class="sec-heading text-center mb-4">{{ $get_home_details->third_section_title }}</h3>

        </div>
        <div class="swiper popularSwiper">
            <div class="swiper-wrapper">
                @foreach ($get_popDestination as $get_popDestinationVal)
                    <div class="swiper-slide">
                        <img src="{{\App\Helpers\LocationHelper::imageUrl('uploads/home-dynamic/'.$get_popDestinationVal->image)}}" alt="" class="img-fluid w-100" />
                        <h6 class="mb-3">{{ $get_popDestinationVal->destination_name }}</h6>
                        <button class="Primary-btn m-auto d-table">Book Now</button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


<!---how_it_works----->

<section class="How_it_works">
    <div class="cust_container">
        <div class="mb-5">
            <h3 class="sec-heading text-center">{{ $get_home_details->fourth_section_heading }}</h3>
        </div>
        <div class="row pt-5">
            <div class="col-md-3 col-12">
                <div class="box">
                    <div class="icon"><img src="{{\App\Helpers\LocationHelper::imageUrl('uploads/home-dynamic/'.$get_home_details->fourth_section_image_1)}}" alt="" class="img-fluis" /></div>
                    <h5>{{ $get_home_details->fourth_section_title_1 }}</h5>
                    <span class="h_line"></span>
                    <p>{{ $get_home_details->fourth_section_description_1 }}</p>
                </div>
            </div>
            <div class="col-md-3 col-12">
                <div class="box">
                    <div class="icon"><img src="{{\App\Helpers\LocationHelper::imageUrl('uploads/home-dynamic/'.$get_home_details->fourth_section_image_2)}}" alt="" class="img-fluis" /></div>
                    <h5>{{ $get_home_details->fourth_section_title_2 }}</h5>
                    <span class="h_line"></span>
                    <p>{{ $get_home_details->fourth_section_description_2 }}</p>
                </div>
            </div>
            <div class="col-md-3 col-12">
                <div class="box">
                    <div class="icon"><img src="{{\App\Helpers\LocationHelper::imageUrl('uploads/home-dynamic/'.$get_home_details->fourth_section_image_3)}}" alt="" class="img-fluis" /></div>
                    <h5>{{ $get_home_details->fourth_section_title_3 }}</h5>
                    <span class="h_line"></span>
                    <p>{{ $get_home_details->fourth_section_description_3 }}</p>
                </div>
            </div>
            <div class="col-md-3 col-12">
                <div class="box">
                    <div class="icon"><img src="{{\App\Helpers\LocationHelper::imageUrl('uploads/home-dynamic/'.$get_home_details->fourth_section_image_4)}}" alt="" class="img-fluis" /></div>
                    <h5>{{ $get_home_details->fourth_section_title_4 }}</h5>
                    <span class="h_line"></span>
                    <p>{{ $get_home_details->fourth_section_description_4 }}</p>
                </div>
            </div>
        </div>

    </div>
</section>


<!----testimonial---->

<section class="client">
    <div class="container">
        <h2 class="text-white text-center">CUSTOMER REVIEWS</h2>
        <div class='swiper clientSwiper'>
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class='wrap'>
                        <div class="rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="font-weight-bold py-3">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                        <div class="circle-img">
                            <img src="{{asset('public/Frontend/Assets/images/image1.jpg')}}" class=" client-pic rounded-circle img-fluid">
                            <h6 class=" font-weight-bold">Tabish Khair</h6>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class='wrap'>
                        <div class="rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="font-weight-bold py-3">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                        <div class="circle-img">
                            <img src="{{asset('public/Frontend/Assets/images/image1.jpg')}}" class=" client-pic rounded-circle img-fluid">
                            <h6 class=" font-weight-bold">Tabish Khair</h6>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class='wrap'>
                        <div class="rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="font-weight-bold py-3">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                        <div class="circle-img">
                            <img src="{{asset('public/Frontend/Assets/images/image1.jpg')}}" class=" client-pic rounded-circle img-fluid">
                            <h6 class=" font-weight-bold">Tabish Khair</h6>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class='wrap'>
                        <div class="rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="font-weight-bold py-3">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                        <div class="circle-img">
                            <img src="{{asset('public/Frontend/Assets/images/image1.jpg')}}" class=" client-pic rounded-circle img-fluid">
                            <h6 class=" font-weight-bold">Tabish Khair</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<!-----contact us----->
<section class="contact">
    <div class="cust_container">
        <div class="row">
            <div class="col-md-6">
                <h3>CONTACT US</h3>
                <ul class="menu">
                    <li>
                        <i class="fa fa-rocket" aria-hidden="true"></i>{{ $contact_details->address }}
                    </li>
                    <li>
                        <i class="fa fa-phone" aria-hidden="true"></i>{{ $contact_details->phone_number }}
                    </li>
                    <li>
                        <i class="fa fa-envelope" aria-hidden="true"></i>{{ $contact_details->email_id }}
                    </li>
                    <li>
                        <i class="fa-solid fa-clock"></i>{{ $contact_details->open_time }}
                    </li>
                </ul>
            </div>
            <div class="col-md-6">
                <form method="POST" action="{{ route('contact.enquiry.store') }}">
                    @csrf
                    <div class="row form-group">
                        <div class="col">
                            <input type="text" class="form-control" name="contact_first_name" value="{{ old('contact_first_name') }}" placeholder="First Name" />
                            @error('contact_first_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                         <div class="col">
                            <input type="text" class="form-control" name="contact_last_name" value="{{ old('contact_last_name') }}" placeholder="Last Name" />
                            @error('contact_last_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col">
                            <input type="email" class="form-control" name="contact_email" value="{{ old('contact_email') }}" placeholder="Email" />
                            @error('contact_email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col">
                            <input type="text" class="form-control" name="contact_phoneNo" value="{{ old('contact_phoneNo') }}" placeholder="Phone No" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />
                            @error('contact_phoneNo')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col">
                        <input type="text" class="form-control" name="contact_subject" value="{{ old('contact_subject') }}" id="inputAddress2" placeholder="subject" />
                        @error('contact_subject')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col">
                        <textarea class="form-control" id="exampleFormControlTextarea1" name="contact_message" placeholder="Your Message"
                            rows="6" cols="6">{{ old('contact_message') }}</textarea>
                        @error('contact_message')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror    
                    </div>
                    <div class="col">
                        <button type="submit" class="Primary-btn">send message</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
</section>



<script>

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('rideBookingForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        let button = document.getElementById('calculateFareBtn');
        let buttonWrapper = document.getElementById('calculateButtonWrapper');
        let resultBox = document.getElementById('fareResult');
        let errorBox = document.getElementById('fareError');
        let bookNowBtn = document.getElementById('bookNowBtn');

        // Hide previous results and errors
        $(resultBox).hide();
        $(errorBox).hide();
        $(bookNowBtn).hide();

        button.disabled = true;
        button.innerHTML = 'Calculating...';

        fetch("{{ route('ride.calculate.fare') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: new FormData(form)
        })
        .then(async response => {
            let data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Unable to calculate fare.');
            }

            return data;
        })
        .then(data => {

            if (!data.status) {
                throw new Error(data.message || 'Unable to calculate fare.');
            }

            // Show fare
            document.getElementById('totalFare').textContent =
                '₹' + Number(data.total_fare).toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });

            // Show distance
            document.getElementById('totalDistance').textContent =
                data.estimated_distance !== null && data.estimated_distance !== undefined
                    ? Number(data.estimated_distance).toFixed(2).replace(/\.?0+$/, '') + ' KM'
                    : 'Not available';

            // Hide calculate button
            $(buttonWrapper).hide();

            // Show fare result and Book Now button
            $(resultBox).show();
            $(bookNowBtn).show();

            resultBox.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        })
        .catch(error => {

            errorBox.textContent = error.message;
            $(errorBox).show();

        })
        .finally(() => {

            button.disabled = false;
            button.innerHTML = 'Calculate Ride Fare';

        });

    });
});

</script>

<script>
$('#bookNowBtn').on('click', function(e) {
    e.preventDefault();

    @guest
        // Open modal
        $('#registerModal').modal('show');

        // Activate Login tab
        $('#pills-profile-tab').tab('show');

        // Reset OTP login view if previously opened
        $('#emailOtpLoginBox').hide();
        $('#emailOtpLoginForm')[0].reset();

    @else
        // Redirect logged-in user to booking page
        // window.location.href = "{{ route('ride.booking') }}";
    @endguest
});
</script>

@endsection