@extends('layouts.app')
@section('title', 'Movie nights')
@section('app-content')
<div class="nights-head">
<h1>Movie nights</h1>
<a href="{{ route('create-night') }}" class="btn">+ New movie night</a>
</div>
<h2 class="nights-title">Hosted by me</h2>
<div class="nights-grid">
   @forelse($hosted as $row)
<a href="{{ route('show-night', $row->id) }}" class="night-card">
<strong>{{ $row->title }}</strong>
<span class="night-muted">{{ $row->scheduled_at->format('D d M Y · H:i') }}</span>
           @if($row->isFinalized())
<span class="night-badge night-badge-done">Winner: {{ $row->getWinner?->title }}</span>
           @else
<span class="night-badge">Voting open</span>
           @endif
</a>
   @empty
<p class="night-muted">You are not hosting any movie night yet.</p>
   @endforelse
</div>
<h2 class="nights-title">Invitations</h2>
<div class="nights-grid">
   @forelse($invitations as $inv)
<a href="{{ route('show-night', $inv->getNight->id) }}" class="night-card">
<strong>{{ $inv->getNight->title }}</strong>
<span class="night-muted">by {{ $inv->getNight->getHost->name }} · {{ $inv->getNight->scheduled_at->format('D d M Y · H:i') }}</span>
<span class="night-badge">{{ ucfirst($inv->status) }}</span>
</a>
   @empty
<p class="night-muted">No invitations yet.</p>
   @endforelse
</div>
<style>
   .nights-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 16px; }
   .nights-head h1 { margin: 0; }
   .nights-title { font-size: 20px; margin: 24px 0 12px; }
   .nights-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
   .night-card { display: flex; flex-direction: column; gap: 6px; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 16px; color: var(--text); text-decoration: none; min-width: 0; }
   .night-card:hover { border-color: var(--accent); }
   .night-card strong { overflow-wrap: anywhere; }
   .night-muted { color: var(--muted); }
   .night-badge { align-self: flex-start; font-size: 13px; padding: 2px 10px; border-radius: 99px; background: var(--surface-raised); color: var(--accent); }
   .night-badge-done { color: var(--success); }
</style>
@endsection