<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Shipment;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalShipments' => Shipment::count(),
            'delivered'      => Shipment::where('status', 'Delivered')->count(),
            'inProgress'     => Shipment::whereNotIn('status', ['Delivered', 'Cancelled'])->count(),
            'unread'         => Message::whereNull('read_at')->count(),
            'shipments'      => Shipment::latest()->take(5)->get(),
            'messages'       => Message::latest()->take(5)->get(),
        ]);
    }
}
