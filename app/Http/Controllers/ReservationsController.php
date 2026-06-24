<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationRequest;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationsController extends Controller
{
    public function reservation(ReservationRequest $request)
    {
        Reservation::create($request->all());

        return redirect()->route('home')->with('success', 'Your reservation done.');
    }

    public function showReservation()
    {
        $reservations = Reservation::all();
        $pageTitle = 'Customer Reservations';
        return view('admin.reservations', compact('reservations', 'pageTitle'));
    }
}
