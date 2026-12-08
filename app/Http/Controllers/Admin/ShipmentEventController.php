<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ShipmentEventController extends Controller
{
    public function store(Request $request, Shipment $shipment): RedirectResponse
    {
        $data = $request->validate([
            'location'    => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:255'],
            'occurred_at' => ['nullable', 'date'],
        ]);

        $shipment->events()->create([
            'location'    => $data['location'],
            'description' => $data['description'],
            'occurred_at' => $data['occurred_at'] ?? now(),
        ]);

        return redirect()->route('admin.shipments.edit', $shipment)->with('success', 'History entry added.');
    }

    public function destroy(Shipment $shipment, ShipmentEvent $event): RedirectResponse
    {
        abort_unless($event->shipment_id === $shipment->id, 404);
        $event->delete();

        return redirect()->route('admin.shipments.edit', $shipment)->with('success', 'History entry deleted.');
    }
}
