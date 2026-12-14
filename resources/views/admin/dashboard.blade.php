@extends('layouts.admin')
@section('content')
<div class="top"><div><h1>Dashboard</h1><p class="muted">Manage the public portfolio without editing source code.</p></div><a class="btn" target="_blank" href="{{ route('home') }}">View website</a></div>
<div class="grid">@foreach($counts as $label=>$count)<div class="card"><div class="stat">{{ $count }}</div><div>{{ $label }}</div></div>@endforeach</div>
<div class="card" style="margin-top:22px"><h2>Content management</h2><p>Use the menu to update your profile, availability, projects, skills, experience, education, services, achievements, volunteer work, CV and contact messages.</p></div>
@endsection
