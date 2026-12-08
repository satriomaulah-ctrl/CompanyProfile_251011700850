@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="admin-head">
    <h1>Dashboard</h1>
    <a href="{{ route('admin.shipments.create') }}" class="btn-sm btn-orange">+ New Shipment</a>
</div>

<div class="stat-grid">
    <div class="stat-card"><div class="num">{{ $totalShipments }}</div><div class="lbl">Total shipments</div></div>
    <div class="stat-card orange"><div class="num">{{ $inProgress }}</div><div class="lbl">In progress</div></div>
    <div class="stat-card green"><div class="num">{{ $delivered }}</div><div class="lbl">Delivered</div></div>
    <div class="stat-card red"><div class="num">{{ $unread }}</div><div class="lbl">Unread messages</div></div>
</div>

<div class="two-col">
    <div class="panel">
        <div class="panel-head"><h3>Latest shipments</h3><a href="{{ route('admin.shipments.index') }}" class="btn-sm btn-outline">View all</a></div>
        <div class="table-wrap">
            <table class="tbl">
                <thead><tr><th>Code</th><th>Route</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($shipments as $s)
                    <tr>
                        <td><a href="{{ route('admin.shipments.edit', $s) }}"><strong>{{ $s->tracking_no }}</strong></a></td>
                        <td class="muted">{{ $s->origin }} → {{ $s->destination }}</td>
                        <td>{{ $s->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted">No shipments yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><h3>Latest messages</h3><a href="{{ route('admin.messages.index') }}" class="btn-sm btn-outline">View all</a></div>
        <div class="table-wrap">
            <table class="tbl">
                <tbody>
                @forelse ($messages as $m)
                    <tr class="{{ $m->read_at ? '' : 'unread' }}">
                        <td><strong>{{ $m->name }}</strong> <span class="muted">· {{ $m->email }}</span>
                            <div class="msg-body">{{ \Illuminate\Support\Str::limit($m->body, 90) }}</div></td>
                        <td class="muted" style="white-space:nowrap">{{ $m->created_at->format('d M') }}</td>
                    </tr>
                @empty
                    <tr><td class="muted">No messages yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
