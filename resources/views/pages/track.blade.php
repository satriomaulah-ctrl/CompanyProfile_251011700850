@extends('layouts.app')

@section('title', 'Track Delivery')

@section('content')

<div class="track-wrap">
    <div class="track-card">
        <h2>Tracking Here</h2>
        <p class="sub">Enter your tracking code to get delivery updates</p>

        <form method="GET" action="{{ route('track') }}" autocomplete="off">
            <div class="input-wrap">
                <i class="fas fa-search icon"></i>
                <input type="text" name="kode" id="kodeInput" placeholder="Enter tracking code (e.g., TRK-001)" value="{{ $code }}">
                <button type="button" class="clear-btn" id="clearBtn" title="Clear">✕</button>
            </div>
            <button type="submit" class="track-btn">Track Package</button>
        </form>

        <div class="hint-box">
            <strong>Need a tracking code?</strong>
            <p>Your tracking code should have been provided when you shipped your package. It typically starts with "TRK" followed by numbers (e.g., TRK-001, TRK-002).</p>
        </div>
    </div>
</div>

@if ($code !== '')
<div class="result-section">
    @if ($shipment)
        @php
            $badge = match (strtolower($shipment->status)) {
                'delivered' => 'status-green',
                'processing' => 'status-blue',
                'pending' => 'status-amber',
                'delayed', 'cancelled' => 'status-red',
                default => 'status-green',
            };
        @endphp
        <div class="result-grid">
            <div class="info-panel">
                <div class="info-panel-header"><h3>Information Shipment</h3></div>
                <div class="info-body">
                    <div class="info-recipient">{{ $shipment->mode }}</div>
                    <div class="info-desc">{{ $shipment->origin }} → {{ $shipment->destination }}</div>

                    <div class="info-row">
                        <div>
                            <div class="info-label">Tracking Code:</div>
                            <span class="tracking-code-badge">{{ $shipment->tracking_no }}</span>
                        </div>
                        <div>
                            <div class="info-label">Current Status:</div>
                            <span class="status-badge {{ $badge }}">{{ $shipment->status }}</span>
                        </div>
                    </div>
                    <div class="info-row">
                        <div>
                            <div class="info-label">Origin:</div>
                            <div class="info-value muted">{{ $shipment->origin }}</div>
                        </div>
                        <div>
                            <div class="info-label">Destination:</div>
                            <div class="info-value muted">{{ $shipment->destination }}</div>
                        </div>
                    </div>
                    <div class="info-row">
                        <div>
                            <div class="info-label">Created:</div>
                            <div class="info-value">{{ $shipment->created_at?->format('d M Y, H:i') ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="info-label">Estimated Arrival:</div>
                            <div class="info-value">{{ $shipment->eta?->format('d M Y') ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="history-panel">
                <div class="history-panel-header"><h3>History Tracking</h3></div>
                <div class="info-body">
                    <ol class="timeline">
                        @forelse ($shipment->events as $event)
                            <li>
                                <strong>{{ $event->description }}</strong>
                                <span>{{ $event->location }} · {{ $event->occurred_at->format('d M Y, H:i') }}</span>
                            </li>
                        @empty
                            <li><strong>No updates yet.</strong></li>
                        @endforelse
                    </ol>
                </div>
            </div>
        </div>
    @else
        <div class="not-found">
            <i class="fas fa-box-open"></i>
            <h3>Tracking code not found</h3>
            <p>We couldn't find <strong>{{ $code }}</strong>. Please check the code and try again, or contact us.</p>
        </div>
    @endif
</div>
@endif

@endsection
