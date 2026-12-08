<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    public const STATUSES = ['Pending', 'Processing', 'On Time', 'Landed', 'Delayed', 'Delivered', 'Cancelled'];
    public const MODES = ['Air Freight', 'Sea Freight', 'Door to Door', 'Inland Transport'];

    public function index()
    {
        return view('admin.shipments.index', [
            'shipments' => Shipment::latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.shipments.form', ['shipment' => new Shipment(), 'statuses' => self::STATUSES, 'modes' => self::MODES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $shipment = Shipment::create($this->validated($request));
        $shipment->events()->create([
            'location'     => $shipment->origin,
            'description'  => 'Shipment created — status: ' . $shipment->status,
            'occurred_at'  => now(),
        ]);

        return redirect()->route('admin.shipments.edit', $shipment)->with('success', 'Shipment created.');
    }

    public function edit(Shipment $shipment)
    {
        return view('admin.shipments.form', [
            'shipment' => $shipment->load('events'),
            'statuses' => self::STATUSES,
            'modes'    => self::MODES,
        ]);
    }

    public function update(Request $request, Shipment $shipment): RedirectResponse
    {
        $oldStatus = $shipment->status;
        $shipment->update($this->validated($request, $shipment));

        if ($oldStatus !== $shipment->status) {
            $shipment->events()->create([
                'location'    => $shipment->origin,
                'description' => "Status changed: {$oldStatus} → {$shipment->status}",
                'occurred_at' => now(),
            ]);
        }

        return redirect()->route('admin.shipments.edit', $shipment)->with('success', 'Shipment updated.');
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        $shipment->delete();

        return redirect()->route('admin.shipments.index')->with('success', 'Shipment deleted.');
    }

    private function validated(Request $request, ?Shipment $shipment = null): array
    {
        $request->merge(['tracking_no' => strtoupper(trim((string) $request->input('tracking_no')))]);

        return $request->validate([
            'tracking_no' => ['required', 'string', 'max:50', Rule::unique('shipments', 'tracking_no')->ignore($shipment)],
            'mode'        => ['required', 'string', 'max:50'],
            'origin'      => ['required', 'string', 'max:100'],
            'destination' => ['required', 'string', 'max:100'],
            'status'      => ['required', Rule::in(self::STATUSES)],
            'eta'         => ['nullable', 'date'],
        ]);
    }
}
