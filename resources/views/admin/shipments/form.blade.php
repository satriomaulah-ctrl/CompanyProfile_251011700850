@extends('layouts.admin')

@php $isEdit = $shipment->exists; @endphp

@section('title', $isEdit ? 'Edit Shipment' : 'New Shipment')

@section('content')
<div class="admin-head">
    <h1>{{ $isEdit ? 'Edit ' . $shipment->tracking_no : 'New Shipment' }}</h1>
    <a href="{{ route('admin.shipments.index') }}" class="btn-sm btn-outline">← Back</a>
</div>

<div class="panel">
    <div class="panel-head"><h3>Shipment information</h3></div>
    <div class="panel-body">
        <form class="admin-form" method="POST" action="{{ $isEdit ? route('admin.shipments.update', $shipment) : route('admin.shipments.store') }}">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <div class="form-grid">
                <div class="form-group">
                    <label for="tracking_no">Tracking code</label>
                    <input type="text" id="tracking_no" name="tracking_no" value="{{ old('tracking_no', $shipment->tracking_no) }}" placeholder="TRK-003" required class="{{ $errors->has('tracking_no') ? 'invalid' : '' }}">
                    @error('tracking_no') <small class="field-error">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label for="mode">Mode</label>
                    <input type="text" id="mode" name="mode" list="modes" value="{{ old('mode', $shipment->mode) }}" required class="{{ $errors->has('mode') ? 'invalid' : '' }}">
                    <datalist id="modes">@foreach ($modes as $m)<option value="{{ $m }}">@endforeach</datalist>
                    @error('mode') <small class="field-error">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label for="origin">Origin</label>
                    <input type="text" id="origin" name="origin" value="{{ old('origin', $shipment->origin) }}" required class="{{ $errors->has('origin') ? 'invalid' : '' }}">
                    @error('origin') <small class="field-error">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label for="destination">Destination</label>
                    <input type="text" id="destination" name="destination" value="{{ old('destination', $shipment->destination) }}" required class="{{ $errors->has('destination') ? 'invalid' : '' }}">
                    @error('destination') <small class="field-error">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        @foreach ($statuses as $st)
                            <option value="{{ $st }}" @selected(old('status', $shipment->status ?: 'Pending') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                    @error('status') <small class="field-error">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label for="eta">Estimated arrival</label>
                    <input type="date" id="eta" name="eta" value="{{ old('eta', $shipment->eta?->format('Y-m-d')) }}">
                    @error('eta') <small class="field-error">{{ $message }}</small> @enderror
                </div>
            </div>

            <button type="submit" class="btn-sm" style="padding:12px 28px;font-size:14px">{{ $isEdit ? 'Save changes' : 'Create shipment' }}</button>
        </form>
    </div>
</div>

@if ($isEdit)
<div class="panel">
    <div class="panel-head"><h3>History tracking</h3></div>
    <div class="panel-body">
        <form class="admin-form" method="POST" action="{{ route('admin.shipments.events.store', $shipment) }}">
            @csrf
            <div class="form-grid" style="grid-template-columns: 1fr 1.5fr 1fr;">
                <div class="form-group"><label for="location">Location</label><input type="text" id="location" name="location" value="{{ old('location') }}" required></div>
                <div class="form-group"><label for="description">Update</label><input type="text" id="description" name="description" value="{{ old('description') }}" placeholder="e.g. Cleared customs" required></div>
                <div class="form-group"><label for="occurred_at">Time (optional)</label><input type="datetime-local" id="occurred_at" name="occurred_at" value="{{ old('occurred_at') }}"></div>
            </div>
            @if ($errors->hasAny(['location', 'description', 'occurred_at']))
                <small class="field-error" style="margin-bottom:12px">Please fill in location and update.</small>
            @endif
            <button type="submit" class="btn-sm">Add history entry</button>
        </form>
    </div>
    <div class="table-wrap">
        <table class="tbl">
            <thead><tr><th>Time</th><th>Location</th><th>Update</th><th></th></tr></thead>
            <tbody>
            @forelse ($shipment->events as $e)
                <tr>
                    <td class="muted" style="white-space:nowrap">{{ $e->occurred_at->format('d M Y, H:i') }}</td>
                    <td>{{ $e->location }}</td>
                    <td>{{ $e->description }}</td>
                    <td>
                        <form action="{{ route('admin.shipments.events.destroy', [$shipment, $e]) }}" method="POST" onsubmit="return confirm('Delete this entry?')">
                            @csrf @method('DELETE')
                            <button class="btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">No history yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
