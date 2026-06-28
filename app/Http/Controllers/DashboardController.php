<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Appointment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::count();
        $totalServices = Service::count();
        $totalAppointments = Appointment::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $confirmedAppointments = Appointment::where('status', 'confirmed')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();

        return view('dashboard', compact(
            'totalCustomers',
            'totalServices',
            'totalAppointments',
            'pendingAppointments',
            'confirmedAppointments',
            'cancelledAppointments'
        ));
    }
}
