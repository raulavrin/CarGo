<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Appointment;
use App\Models\User;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total counts
        $totalCars = Car::count();
        $totalAppointments = Appointment::count();
        $totalUsers = User::count();
        $totalContacts = ContactMessage::count();
        $unreadContacts = ContactMessage::where('status', 'unread')->count();
        
        // Cars by type
        $carsByType = Car::select('car_type', DB::raw('count(*) as count'))
            ->groupBy('car_type')
            ->get();
        
        // Appointments by status
        $appointmentsByStatus = Appointment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();
        
        // Additional statistics
        $activeCars = Car::where('isActive', true)->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $approvedAppointments = Appointment::where('status', 'approved')->count();
        
        return view('pages.admin.index', compact(
            'totalCars',
            'totalAppointments',
            'totalUsers',
            'totalContacts',
            'unreadContacts',
            'carsByType',
            'appointmentsByStatus',
            'activeCars',
            'pendingAppointments',
            'approvedAppointments'
        ));
    }
}
