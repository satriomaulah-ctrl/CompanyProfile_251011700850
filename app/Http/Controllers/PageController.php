<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function track(Request $request)
    {
        $code = strtoupper(trim((string) $request->query('kode', '')));
        $shipment = null;

        if ($code !== '') {
            $shipment = Shipment::with('events')->where('tracking_no', $code)->first();
        }

        return view('pages.track', [
            'code'     => $code,
            'shipment' => $shipment,
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
