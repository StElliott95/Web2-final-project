@extends('layouts.app')
@section('title', 'New movie night')
@section('app-content')
<section class="night-form-card" aria-labelledby="night-form-heading">
<h1 id="night-form-heading">Plan a movie night</h1>
<form action="{{ route('save-night') }}" method="POST" class="night-form">
       @csrf
<label for="title">Title</label>
<input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="255" placeholder="Friday horror night" required>
<div class="night-form-row">
<div>
<label for="date">Date</label>
<input type="date" id="date" name="date" value="{{ old('date') }}" min="{{ now()->format('Y-m-d') }}" required>
</div>
<div>
<label for="time">Time</label>
<input type="time" id="time" name="time" value="{{ old('time') }}" required>
</div>
</div>
<label for="location">Location <span class="night-muted">(optional)</span></label>
<input type="text" id="location" name="location" value="{{ old('location') }}" maxlength="255" placeholder="My place, Hamra">
<label for="meeting_link">Online meeting link <span class="night-muted">(optional)</span></label>
<input type="url" id="meeting_link" name="meeting_link" value="{{ old('meeting_link') }}" maxlength="255" placeholder="https://meet.google.com/...">
<div class="night-form-actions">
<button type="submit">Create</button>
<a href="{{ route('list-nights') }}">Cancel</a>
</div>
</form>
</section>
<style>
   .night-form-card { max-width: 560px; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 20px; }
   .night-form-card h1 { font-size: 22px; margin: 0 0 12px; }
   .night-form { display: grid; gap: 8px; }
   .night-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
   .night-form-row > div { display: grid; gap: 8px; }
   .night-form-actions { display: flex; align-items: center; gap: 16px; margin-top: 8px; }
   .night-muted { color: var(--muted); }
   @media (max-width: 520px) { .night-form-row { grid-template-columns: 1fr; } }
</style>
@endsection
