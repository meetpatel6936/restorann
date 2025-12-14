<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
class UserPanelController extends Controller
{
    public function userindex(){
        return view('userpanel.userindex');
    }
    public function about(){
        return view('userpanel.about');
    }
    public function booking(){
        return view('userpanel.booking');
    }
     public function storeBooking(Request $request)
{
    $data = $request->validate([
        'name'           => 'required|string|max:255',
        'email'          => 'required|email|max:255',
        'datetime'       => 'required|date|after:now',
        'no_of_people'   => 'required|integer|min:1|max:20',
        'special_request'=> 'nullable|string|max:1000',
    ]);
    try{
    $booking = \App\Models\Booking::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'datetime' => $data['datetime'],
        'no_of_people' => $data['no_of_people'],
        'special_request' => $data['special_request'] ?? null,
        'status' => 'pending',
    ]);


            // Redirect with success message
            return redirect()->back()->with('success', 'Your table has been booked successfully! Your Booking ID is: ' . $booking->id);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
    public function contact(){
        return view('userpanel.contact');
    }
    public function menu(){
        return view('userpanel.menu');
    }
    public function service(){
        return view('userpanel.service');
    }
}
