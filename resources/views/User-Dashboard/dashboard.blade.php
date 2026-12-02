@extends('User-Dashboard.Layouts.App')
@section('main-content')

 <div class="container-fluid">
    <div class="col-12">
        <div class="topHead_title">
            <h3 class="pageTitle">
                <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABgAAAAYCAYAAADgdz34AAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAACbSURBVHgB7ZS9DcIwEIWff9J7hIwADRIjIUag8RKInWhgAzKCe3wXnDR0jk9JE+leZUuf9L3mnUFJvD8PYBNQi89DvJwHKW/i49Vb8AcNYaYjbJckvAdyD9gWHq60JpuDhG8jV0QFKthA0LkxtcJU1inlzfSY1uzmwVWa8Jhu19Nbyvv5x99AbFBvQ//mAl5v0WJUoIINBLu/RT+cpnQk4e3X2wAAAABJRU5ErkJggg=="
                    class="img-fluid mr-2"> User Dasboard
            </h3>
        </div>
    </div>
    <div class="row dashboard-box">
        <div class="col-xl-4 col-md-6 col-lg-4 col-12 mb-2">
            <div class="itemstcok">
                <h2>Total rides</h2>
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="countnumber">27</h4>
                    <div class="icon_area"><img
                            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAM1SURBVHgB7ZpBTxNBFMffTHebGNOGHtQoEhuDKRxQUE8c1MrNC3wAvHCTC964YIDEC57koh9Ab3qAswJyEQNoG3qwJASaaDGtsYtUQ9Ld7jhvZWu3trKZZuNu2V9S0p3Zad5/5v3fzJIlUENK+XqLSHQQdDLEgEXBRRAgSSAsqZZL032Rsxlr3yEJZactILVNEl2/Dx6AUHisapQLiuwZ1/gHRcg0vMQAesFD4AqpOomjGIoNuBJeE4Hw1O+VJX0Sv5OE8iUq0eAOeBhN1+NUDgQnweNIQIYoY95LqVoIJYMk9f0bgxaAQovgC3EbvhC34Quxy+7BT+PjNBI4xGL+M0xsvIWiphrX506chNHOyzDYfhGcwJEVmc9uw9iH5YoIBFdlIrViCHQCR4Q82dpo2DexsQJO0LSQolqCtUIe0vuKcX2UJ4paqdKPY3Bs9uAHNEtTHnmeSRuzb6YQ5v/whS5bY8cSy7CY+5Nm493X+dgYiCK8IjiLM+n3Fh+gN5a4B9DYjcC+xfwniwhk5uO6sbqiCAtZK+Qato93X2s4Dmd+IVff8AtcoCiOmP326Q6YvXrDsjKxcIS33eR95yEsBeuOC8tBEEXYIwNnOuDpVuovY5v7BIrBj9lfLWo4GjPSqxrsx/tFaerBCoNEs2M6tfNAhqPdEAu1wYPUO16RChb/mKDQe509sM6rFRaLfV7FcOzDnv5/estRIWhODDbLBXVxARjUyOrrI48kGPDL/jvG93RxD0KSbIgJ/Y/UesQr1jM+oyYveGCbRcXWuQrvmdvdhgGeSiOrryrteITB1RJByOyYTtUikC5u5kaVrB6bfDOsTSX8XfSdCEJCcL9witoJsouQECeP5XiEEcF/sHIbx1tISBKv9079tpCQ0Uv1a31IlsEujQK+G7X3GFCL8M5eVFVLhTH3BLsVDYWg8Or7zTYR/H9iuw1fiNvwhbiN1hFCADLgfZK0rLN58DgEhVBgc+BxVJ1O057IqTegs1nwKjz2vkgkY5hdg8AU4CtE3iP5O/bDqoVv12g6iXtqZXismk7jltecqkkoSjQA5SlCyBXe66rXOwiDDGNYnNicYYkqfgFGel/njItycwAAAABJRU5ErkJggg=="
                            alt="" class="img-fluid"></div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 col-lg-4 col-12 mb-2">
            <div class="itemstcok">
                <h2>Total complaints</h2>
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="countnumber">300</h4>
                    <div class="icon_area"><img
                            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAJ8SURBVHgB7ZpNTxNBGICfmenSRvkwwRgT4ELAmMAf8BfgnaBnTbwaD5wJXjxJNF49eIdwhxs3/4Be1HBBj0QpH7Z0Z8d5+2EKwQjdpeyQfZJ2p7tt8z477zsz7a7iFAt8GrhLudJAVSocG3KEwTQsR/EPvu6v8ch2H1OdhsOp53wbMjRuEgCW6PAdU/sK5eR1U0QkFvkyarERASE99Jp7uyKjZYf0RGgSgsQssUtbLbBqxpi9Q8DcItnVY0wPETi7fnDSBlsicMocVbTlRnC1cZqYyGiuCYVI3ihE8kYhkjcKkaywJBMx5o1FzZGC1MsTi5mgBzRuLyEeSTDrkIz7HxWPNfq+IqnSA6lEYtRLR/KMC+M++6cXXuKD34639+0oXE8SQs+p5dDD/iz2JKGbEuqERAkzTwp6FpG04ML8W0Jhv5OCrJbwVR/gk7MO+F572Ok5jVpKIHMJISuRYR/g+v/e5Fr/EfyV8PJPSVEX3fR1+PXFvOcD/+gTc1MkfIq99XuHyYC+plYrcDZEyfegtGfIiL6mFq3AMwu+m2uzRLn01DqL9siVSW106HdqXRrF6tegd9prphTI+ir9ZCikSq0Sej7BPfCPRT+kzsjk5me8pfN+3p+MjWbFZEAqEVly+wsom75VbdWIel/CrZ7/G7KREDKpEdOcrVmJcCtcEZkV+1VKCMWolTcKkbxRiOSNQiRv6BoNS+DIjQM64neNwClRauhRBoMX2WbyQC8zezxC9ZBAGSE6XEPZZrErNg4kzwgMiXmZqf1W27PFlpvjdq3MhKpTHiAApCdeMf3rxG1O3SzgzCTbgzE/o7zdFWGJYr+pj1KvSUl0H/sDaOXMTHItgAIAAAAASUVORK5CYII="
                            alt="" class="img-fluid"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 col-lg-4 col-12 mb-2">
            <div class="itemstcok">
                <h2>Total observation</h2>
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="countnumber">300</h4>
                    <div class="icon_area"><img
                            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADIAAAAyCAYAAAAeP4ixAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAAXNSR0IArs4c6QAAAARnQU1BAACxjwv8YQUAAAPzSURBVHgB7Vo9TBRBFP5mlh9FOQuNiYk0RhITqEmglgA1AoU0mhhbCL0GeiLWGGi04MAeogUVJNZgjBgbbAly/Agct+P3ZpfLcvwoc3vcLeFL5vZv5vZ989779s1mFQqw1IOa2hpcUxrX9g08VBC8OmR39nGwso3N3mnkotfU4Y4xUD/6UZ9VuIEEoNpg++F7bCoFI8dafoTE95e4nRQSArFVbBbb5dj+rDxFKkkkohDPNH5ARqV74DXX4i4SDH8Pa7oxi3okHCJOOncdVUg4dqiwus5DNRIO5omncUlwRaTScEWk0lBy6eVMpVhGvGAJ0cptM0+l2DKskZZYJaV9jTRigPraj3soERQJ0NghBMaf3AdY5Wa0WEKl84jBGFvvv7uhgZsxkm4wCqNwRElyhEYNqRNI+MAvGr7Iljk2SMb46IAjYifi+5zhIJzyYD5M0fh2LtZaeMdutkc83S3ECoa/1WeE4VmInYhWBSSAAV9hkB66pQ0m2GbY3rDfqiVmjoRTyuTQBwfEToQGd+YPTJjEki8KMzyzYXzM+VQvti8SgsYjEYWFiEVO4RUvER9NCEODobQqRubzRUiJZzxM8a7t1vggL1pzBoP5/wgk+tyIlYiET2T/nY33MF+oSLNVTGZ65JtncJ+k52xHSrTWVoKXw6HlzxEauxH55w5f1CkMGxJrY5iJYg3kFNVLW++JEMxagUB+EjJwQKxEwpkNQMMlbGjoc6tOIgI+Ovl+aZmkhiXcTPhk95SV6vvBsLxnzndvxIioB0JM0uAUVz2PafQsr4+wfWKid9Hi13xrNkADeqNyzf4LcED8T/ZATtvCoxSN/kzjXonRweXg1Y0K8mdY6rDocHp1KofzoyS1Fg2fkdA6ck5qKoVlUTMdEOxCYWJzEqwcOyBWj9jnAkNIDAaOErE1lbFJLSF4DJIv8NxrrViIhDI7YSTBwXiX+DEYhyhTgWdOhPT1mDNFoGgidr3h4yN3myKnM5TitHiG5UgvPdAn65HoOBOsSeShOM5wWkSRKIrIKSQEKSlVRErDdUZaBX1tP6mz7LNEDhRigTORM0jIbC8WxruVZh3MvIsq/Yc9ToPOIrFMCX2GC4YTEUrnCE4n0e07lhnFwInISau/cpIQOBEprIfKTULgWmsN5JeprF7LTULgplqaFSzQYsJDg/Lj6pVppeGKSKXh8hDJbpek9LlQeDlk9Z867CLhqKonkZv7ySfyYB1bunka+xmDbSQU8gmHmkbOJvtsI7YkzpAwyGdP8oWQ3Zef+XmYO0+w27AGVatQgwTAfkwzid+HnzkdW2iaHng/gZvrVaiutK8iqvdwwGne22NeS0pEr/0FVHx3JBEW3qoAAAAASUVORK5CYII="
                            alt="" class="img-fluid"></div>
                </div>
            </div>
        </div>
    </div>




@if(session()->has('pending_ride_booking'))
    @php
        $booking = session('pending_ride_booking');
    @endphp

    <div class="modal fade" id="pendingRideModal" tabindex="-1"
         role="dialog" aria-labelledby="pendingRideModalLabel"
         aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content pending-ride-modal">

                <!-- Header -->
                <div class="pending-modal-header">
                    <div class="d-flex align-items-center">
                        <div class="pending-icon">
                            <i class="fa-solid fa-car-side"></i>
                        </div>
                        <div>
                            <h5 id="pendingRideModalLabel">Complete Your Ride</h5>
                            <p>Review your trip details before continuing</p>
                        </div>
                    </div>

                    <button type="button" class="close"
                            data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body pending-modal-body">

                    <form id="pendingRideForm">
                        @csrf

                        <div class="section-heading">
                            <i class="fa-solid fa-route"></i>
                            <span>Trip Information</span>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Pickup Location</label>
                                <div class="input-with-icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <input type="text" name="pickup_location"
                                        class="form-control"
                                        value="{{ $booking['pickup_location'] ?? '' }}"
                                        placeholder="Enter pickup location" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Drop Location</label>
                                <div class="input-with-icon">
                                    <i class="fa-solid fa-location-crosshairs"></i>
                                    <input type="text" name="drop_location"
                                        class="form-control"
                                        value="{{ $booking['drop_location'] ?? '' }}"
                                        placeholder="Enter drop location" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Vehicle Type</label>
                                <select name="vehicle_category"
                                        class="form-control" required>
                                    <option value="">Choose Vehicle</option>

                                    @foreach ($vehicle_types as $vehicleType)
                                        <option value="{{ $vehicleType->id }}"
                                            {{ ($booking['vehicle_category'] ?? '') == $vehicleType->id ? 'selected' : '' }}>
                                            {{ $vehicleType->vehicle_type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <label>Pickup Date</label>
                                <input type="date" name="pickup_date"
                                    class="form-control"
                                    value="{{ $booking['pickup_date'] ?? '' }}" required>
                            </div>

                            <div class="col-md-3 col-6 mb-3">
                                <label>Pickup Time</label>
                                <input type="time" name="pickup_time"
                                    class="form-control"
                                    value="{{ $booking['pickup_time'] ?? '' }}" required>
                            </div>
                        </div>

                        <!-- Fare Summary -->
                        <div class="fare-summary">
                            <div>
                                <span class="fare-label">
                                    <i class="fa-solid fa-wallet"></i>
                                    Estimated Fare
                                </span>

                                <h3 id="pendingFareAmount">
                                    ₹{{ number_format($booking['total_fare'] ?? 0, 2) }}
                                </h3>

                                <div class="estimated-distance">
                                    <i class="fa-solid fa-route"></i>
                                    Estimated Distance:
                                    <strong id="pendingEstimatedDistance">
                                        {{ rtrim(rtrim(number_format((float) ($booking['estimated_distance'] ?? $booking['distance'] ?? 0), 2, '.', ''), '0'), '.') }} KM
                                    </strong>
                                </div>
                            </div>

                            <button type="button" id="recalculatePendingFare"
                                    class="recalculate-btn">
                                <i class="fa-solid fa-rotate"></i>
                                Recalculate Fare
                            </button>
                        </div>

                        <div id="pendingFareMessage" class="mt-2"></div>

                        <!-- Footer -->
                        <div class="pending-modal-footer">
                            <button type="button" class="btn-later"
                                    data-dismiss="modal">
                                Later
                            </button>

                            <a href="{{ route('user.booking.continue') }}"
                               class="btn-continue" id="continuePendingBooking">
                                Continue Booking
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endif


</div>


<script>
$(document).ready(function () {
    @if(session()->has('pending_ride_booking'))
        $('#pendingRideModal').modal('show');
    @endif
});
</script>

<script>
$(document).ready(function () {

    let fareMessageTimer;
    let pendingFareTimer;

    // Automatically recalculate when any field changes
    $('#pendingRideForm').on('change keyup', 'input, select', function () {

        clearTimeout(pendingFareTimer);

        // Wait until the user finishes typing
        pendingFareTimer = setTimeout(function () {
            $('#recalculatePendingFare').trigger('click');
        }, 700);

    });

    // Recalculate fare
    $('#recalculatePendingFare').on('click', function () {

        let form = $('#pendingRideForm');
        let button = $(this);

        // Validate fields
        if (!form[0].checkValidity()) {
            form[0].reportValidity();
            return;
        }

        button.prop('disabled', true)
            .html('<i class="fa-solid fa-spinner fa-spin"></i> Calculating...');

        $.ajax({
            url: "{{ route('ride.calculate.fare') }}",
            type: "POST",
            data: form.serialize(),

            success: function (response) {

                // Clear previous message timer
                clearTimeout(fareMessageTimer);

                if (response.status === true) {

                    // Update fare
                    $('#pendingFareAmount').text(
                        '₹' + parseFloat(response.total_fare).toFixed(2)
                    );

                    // Update estimated distance
                    $('#pendingEstimatedDistance').text(
                        parseFloat(response.estimated_distance).toString() + ' KM'
                    );

                    $('#pendingFareMessage').html(
                        '<span class="text-success">' +
                        '<i class="fa-solid fa-circle-check"></i> ' +
                        'Fare updated successfully.' +
                        '</span>'
                    );

                } else {

                    $('#pendingFareMessage').html(
                        '<span class="text-danger">' +
                        (response.message || 'Unable to calculate fare.') +
                        '</span>'
                    );
                }

                // Hide message after 3 seconds
                fareMessageTimer = setTimeout(function () {
                    $('#pendingFareMessage').fadeOut(400, function () {
                        $(this).html('').show();
                    });
                }, 3000);
            },

            error: function (xhr) {
                $('#pendingFareMessage')
                    .html('<span class="text-danger">Unable to calculate fare. Please try again.</span>');
            },

            complete: function () {
                button.prop('disabled', false)
                    .html('<i class="fa-solid fa-rotate"></i> Recalculate Fare');
            }
        });

    });

});
</script>

@endsection