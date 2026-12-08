@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
<div class="admin-head"><h1>Messages</h1></div>

<div class="panel">
    <div class="table-wrap">
        <table class="tbl">
            <thead><tr><th>From</th><th>Message</th><th>Received</th><th></th></tr></thead>
            <tbody>
            @forelse ($messages as $m)
                <tr class="{{ $m->read_at ? '' : 'unread' }}">
                    <td style="white-space:nowrap"><strong>{{ $m->name }}</strong><br><a href="mailto:{{ $m->email }}" class="muted">{{ $m->email }}</a></td>
                    <td><div class="msg-body" style="margin:0">{{ $m->body ?: '—' }}</div></td>
                    <td class="muted" style="white-space:nowrap">{{ $m->created_at->format('d M Y, H:i') }}</td>
                    <td>
                        <div class="actions">
                            <form action="{{ route('admin.messages.update', $m) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn-sm btn-outline" type="submit">{{ $m->read_at ? 'Mark unread' : 'Mark read' }}</button>
                            </form>
                            <form action="{{ route('admin.messages.destroy', $m) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                                @csrf @method('DELETE')
                                <button class="btn-sm btn-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">No messages yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($messages->hasPages())
        <div class="pager">
            @foreach ($messages->getUrlRange(1, $messages->lastPage()) as $page => $url)
                @if ($page == $messages->currentPage()) <span class="current">{{ $page }}</span>
                @else <a href="{{ $url }}">{{ $page }}</a> @endif
            @endforeach
        </div>
    @endif
</div>
@endsection
