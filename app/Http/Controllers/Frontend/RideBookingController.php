<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\DirectCostEstimate;
use App\Models\RideCostConfiguration;
use App\Models\VehicleRate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RideBookingController extends Controller
{
    
    public function calculateFare(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pickup_location' => 'required|string|max:255',
            'drop_location' => 'required|string|max:255|different:pickup_location',
            'pickup_date' => 'required|date|after_or_equal:today',
            'pickup_time' => 'required|date_format:H:i',
            'vehicle_category' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $pickup = trim($request->pickup_location);
        $drop = trim($request->drop_location);
        $vehicle = trim($request->vehicle_category);

        /*
        |--------------------------------------------------------------------------
        | STEP 1: CHECK PREDEFINED ROUTE FARE
        |--------------------------------------------------------------------------
        */

        $routeFare = DirectCostEstimate::whereRaw(
            'LOWER(TRIM(pickup_location)) = ?',
            [strtolower($pickup)]
        )
        ->whereRaw(
            'LOWER(TRIM(dropoff_location)) = ?',
            [strtolower($drop)]
        )
        ->whereRaw(
            'LOWER(TRIM(vehicle_category)) = ?',
            [strtolower($vehicle)]
        )
        ->where('status', 'Approved')
        ->first();

        if ($routeFare) {

            // $totalFare = $calculatedFare;
            // $distance = $calculatedDistance;

            // Save booking details in session
            session()->put('pending_ride_booking', [
                'pickup_location'     => $pickup,
                'drop_location'       => $drop,
                'vehicle_category'    => $vehicle,
                'pickup_date'         => $request->pickup_date,
                'pickup_time'         => $request->pickup_time,
                'estimated_distance'  => $routeFare->estimated_distance,
                'distance'            => null,
                'rate_per_km'         => null,
                'total_fare'          => (float) $routeFare->total_estimated_fare,
            ]);

            return response()->json([
                'status' => true,
                'fare_type' => 'fixed',
                'message' => 'Predefined route fare found.',
                'pickup_location' => $pickup,
                'drop_location' => $drop,
                'vehicle_category' => $vehicle,
                'estimated_distance' => $routeFare->estimated_distance,
                'distance' => null,
                'rate_per_km' => null,
                'total_fare' => (float) $routeFare->total_estimated_fare,
                'pickup_date' => $request->pickup_date,
                'pickup_time' => $request->pickup_time,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 2: GET VEHICLE RATE PER KM
        |--------------------------------------------------------------------------
        */

        $vehicleRate = RideCostConfiguration::whereRaw(
            'LOWER(TRIM(vehicle_type_id)) = ?',
            [strtolower($vehicle)]
        )->where('status', 'Approved')->first();

        if (!$vehicleRate) {
            return response()->json([
                'status' => false,
                'message' => 'Vehicle rate not found. Please contact us.',
            ], 404);
        }

        $ratePerKm = (float) $vehicleRate->total_cost;

        /*
        |--------------------------------------------------------------------------
        | STEP 3: CALCULATE DISTANCE USING GOOGLE ROUTES API
        |--------------------------------------------------------------------------
        */

        $apiKey = config('services.google_maps.key');

        if (!$apiKey) {
            return response()->json([
                'status' => false,
                'message' => 'Google Maps API key is not configured.',
            ], 500);
        }

        try {

            return $response = Http::withHeaders([
                'X-Goog-Api-Key' => $apiKey,
                'X-Goog-FieldMask' => 'routes.distanceMeters',
            ])->post(
                'https://routes.googleapis.com/directions/v2:computeRoutes',
                [
                    'origin' => [
                        'address' => $pickup,
                    ],
                    'destination' => [
                        'address' => $drop,
                    ],
                    'travelMode' => 'DRIVE',
                    'routingPreference' => 'TRAFFIC_UNAWARE',
                ]
            );

            if (!$response->successful()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unable to calculate route distance. Please check the locations.',
                ], 422);
            }

            $distanceMeters = $response->json(
                'routes.0.distanceMeters'
            );

            if (!$distanceMeters) {
                return response()->json([
                    'status' => false,
                    'message' => 'No driving route found between these locations.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | STEP 4: CALCULATE TOTAL FARE
            |--------------------------------------------------------------------------
            */

            $distanceKm = $distanceMeters / 1000;

            $totalFare = $distanceKm * $ratePerKm;

            return response()->json([
                'status' => true,
                'fare_type' => 'distance',
                'message' => 'Distance calculated successfully.',
                'pickup_location' => $pickup,
                'drop_location' => $drop,
                'vehicle_category' => $vehicle,
                'distance' => round($distanceKm, 2),
                'rate_per_km' => $ratePerKm,
                'total_fare' => round($totalFare, 2),
                'pickup_date' => $request->pickup_date,
                'pickup_time' => $request->pickup_time,
            ]);

        } catch (\Exception $e) {

            \Log::error('Ride fare calculation error: '.$e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while calculating ride fare.',
            ], 500);
        }
    }

    public function continueBooking()
    {
        $booking = session('pending_ride_booking');

        if (!$booking) {
            return redirect()->route('user.dashboard')
                ->with('error', 'No pending booking found.');
        }

        // return view('frontend.ride.confirm-booking', compact('booking'));
    }

}
