<?php

namespace App\Http\Controllers;

use App\Services\PetroAppClient;
use Illuminate\Http\Request;

class PetroAppController extends Controller
{
    public function vehicles(Request $request, PetroAppClient $client)
    {
        $page  = (int) $request->input('page', 1);
        $plate = $request->input('plate');

        $data = $client->vehicles($page, $plate);
        return response()->json($data);
    }

    public function createTrip(Request $request, PetroAppClient $client)
    {
        $payload = $request->validate([
            'plate'                     => 'required|string',
            'trip_number'               => 'required|string',
            'max_trip_consumption_rial' => 'required|numeric|min:0',
            'start_date'                => 'required|date_format:Y-m-d',
            'end_date'                  => 'required|date_format:Y-m-d|after_or_equal:start_date',
        ]);

        $data = $client->insertTrip($payload);
        return response()->json($data);
    }
}
