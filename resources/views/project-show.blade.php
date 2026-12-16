@extends('layouts.app')
@section('title', $project->title.' | MaryDev')
@section('content')
<section class="section">
    <div class="container">
        <a class="small-btn" href="{{ route('home') }}#projects">Back to projects</a>
        <div class="grid2" style="margin-top:28px;align-items:start">
            <div class="card project" style="padding:0"><div class="preview" style="height:340px">@if($project->screenshot_path)<img src="{{ Storage::disk('public')->url($project->screenshot_path) }}" alt="{{ $project->title }} preview">@else{{ strtoupper(substr($project->title,0,1)) }}@endif</div></div>
            <div>
                <span class="kicker">{{ $project->category }}</span><h2>{{ $project->title }}</h2><p>{{ $project->description }}</p>
                @if($project->contribution)<h3>My contribution</h3><p>{!! nl2br(e($project->contribution)) !!}</p>@endif
                @if($project->technologies)<h3>Technologies</h3>@foreach(array_filter(array_map('trim', explode(',', $project->technologies))) as $tech)<span class="pill">{{ $tech }}</span>@endforeach @endif
                <div class="actions">@if($project->live_url)<a class="btn primary" target="_blank" rel="noopener" href="{{ $project->live_url }}">View live website</a>@endif @if($project->github_url)<a class="btn soft" target="_blank" rel="noopener" href="{{ $project->github_url }}">View source code</a>@endif</div>
            </div>
        </div>
    </div>
</section>
@endsection
