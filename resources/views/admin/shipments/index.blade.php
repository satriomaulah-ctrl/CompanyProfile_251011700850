@extends('layouts.admin')

@section('title', 'Shipments')

@section('content')
<div class="admin-head">
    <h1>Shipments</h1>
    <a href="{{ route('admin.shipments.create') }}" class="btn-sm btn-orange">+ New Shipment</a>
</div>

<div class="panel">
    <div class="table-wrap">
        <table class="tbl">
            <thead><tr><th>Tracking code</th><th>Mode</th><th>Origin</th><th>Destination</th><th>Status</th><th>ETA</th><th></th></tr></thead>
            <tbody>
            @forelse ($shipments as $s)
                <tr>
                    <td><strong>{{ $s->tracking_no }}</strong></td>
                    <td>{{ $s->mode }}</td>
                    <td>{{ $s->origin }}</td>
                    <td>{{ $s->destination }}</td>
                    <td>{{ $s->status }}</td>
                    <td class="muted">{{ $s->eta?->format('d M Y') ?? '-' }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.shipments.edit', $s) }}" class="btn-sm">Edit</a>
                            <form action="{{ route('admin.shipments.destroy', $s) }}" method="POST" onsubmit="return confirm('Delete {{ $s->tracking_no }}?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm btn-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">No shipments yet. Click “New Shipment” to add one.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($shipments->hasPages())
        <div class="pager">
            @foreach ($shipments->getUrlRange(1, $shipments->lastPage()) as $page => $url)
                @if ($page == $shipments->currentPage()) <span class="current">{{ $page }}</span>
                @else <a href="{{ $url }}">{{ $page }}</a> @endif
            @endforeach
        </div>
    @endif
</div>
@endsection
