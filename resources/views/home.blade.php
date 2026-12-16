@extends('layouts.app')

@section('content')
<section class="hero" id="home">
    <div class="container hero-grid">
        <div>
            @if(($settings['availability'] ?? '0') === '1')<span class="eyebrow"><span class="pulse"></span> Available for opportunities</span>@endif
            <h1>{{ $settings['hero_title'] ?? '' }}</h1>
            <p>{{ $settings['hero_intro'] ?? '' }}</p>
            <p><strong>{{ $settings['full_name'] ?? '' }}</strong><br>{{ $settings['headline'] ?? '' }} · {{ $settings['location'] ?? '' }}</p>
            <div class="actions">
                <a class="btn primary" href="#projects">View My Projects</a>
                @if($settings['cv_path'] ?? false)<a class="btn outline" href="{{ route('cv.download') }}">Download My CV</a>@endif
                <a class="btn outline" href="#contact">Contact Me</a>
            </div>
            <div class="actions" style="margin-top:16px">
                @if($settings['whatsapp'] ?? false)<a class="small-btn" style="color:#fff;border-color:rgba(255,255,255,.3);background:rgba(255,255,255,.08)" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D+/', '', $settings['whatsapp']) }}">WhatsApp</a>@endif
                @if($settings['linkedin'] ?? false)<a class="small-btn" style="color:#fff;border-color:rgba(255,255,255,.3);background:rgba(255,255,255,.08)" target="_blank" rel="noopener" href="{{ $settings['linkedin'] }}">LinkedIn</a>@endif
                @if($settings['github'] ?? false)<a class="small-btn" style="color:#fff;border-color:rgba(255,255,255,.3);background:rgba(255,255,255,.08)" target="_blank" rel="noopener" href="{{ $settings['github'] }}">GitHub</a>@endif
            </div>
        </div>
        <div class="portrait">
            @if($settings['profile_photo'] ?? false)<img src="{{ Storage::disk('public')->url($settings['profile_photo']) }}" alt="Professional profile photograph of {{ $settings['full_name'] ?? 'MANYI-JI BIH FRU' }}">@else<span class="initials">MB</span>@endif
        </div>
    </div>
</section>

<section class="section" id="about">
    <div class="container grid2">
        <div><span class="kicker">About me</span><h2>Technology, communication and problem-solving in one professional profile.</h2></div>
        <div class="card flat">{!! nl2br(e($settings['about'] ?? '')) !!}</div>
    </div>
</section>

<section class="section alt" id="skills">
    <div class="container">
        <span class="kicker">Skills and expertise</span><h2>Practical capabilities across development, support, writing and operations.</h2>
        <div class="grid3">
            @foreach($skills as $category => $items)
                <div class="card"><h3>{{ $category }}</h3>@foreach($items as $skill)<span class="pill">{{ $skill->name }}</span>@endforeach</div>
            @endforeach
        </div>
    </div>
</section>

<section class="section" id="experience">
    <div class="container grid2">
        <div><span class="kicker">Professional experience</span><h2>Real project, support, administrative and writing experience.</h2><p class="muted">Internships are clearly identified as internships.</p></div>
        <div class="timeline">
            @foreach($experiences as $experience)
                <div class="timeline-item"><strong>{{ $experience->title }}</strong><br><span class="muted">{{ $experience->organization }} · {{ $experience->period }}</span><ul>@foreach(array_filter(explode("\n", $experience->responsibilities ?? '')) as $line)<li>{{ $line }}</li>@endforeach</ul></div>
            @endforeach
        </div>
    </div>
</section>

<section class="section alt" id="projects">
    <div class="container">
        <span class="kicker">Project portfolio</span><h2>Selected software and web development work.</h2>
        <div class="grid3">
            @foreach($projects as $project)
                <article class="card project">
                    <div class="preview">@if($project->screenshot_path)<img src="{{ Storage::disk('public')->url($project->screenshot_path) }}" alt="{{ $project->title }} preview">@else{{ strtoupper(substr($project->title,0,1)) }}@endif</div>
                    <div class="project-body">
                        <span class="kicker">{{ $project->category }}</span><h3>{{ $project->title }}</h3><p class="muted">{{ \Illuminate\Support\Str::limit($project->description, 150) }}</p>
                        @if($project->technologies)<div>@foreach(array_filter(array_map('trim', explode(',', $project->technologies))) as $tech)<span class="pill">{{ $tech }}</span>@endforeach</div>@endif
                        <div class="project-actions">
                            <a class="small-btn blue" href="{{ route('projects.show', $project) }}">Details</a>
                            @if($project->live_url)<a class="small-btn" target="_blank" rel="noopener" href="{{ $project->live_url }}">Live demo</a>@endif
                            @if($project->github_url)<a class="small-btn" target="_blank" rel="noopener" href="{{ $project->github_url }}">Source code</a>@endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" id="education">
    <div class="container grid2">
        <div><span class="kicker">Education</span><h2>Computer software engineering education with a strong science foundation.</h2></div>
        <div class="timeline">@foreach($education as $item)<div class="timeline-item"><strong>{{ $item->title }}</strong><br><span class="muted">{{ $item->institution }} · {{ $item->period }}</span><p>{{ $item->details }}</p></div>@endforeach</div>
    </div>
</section>

<section class="section alt">
    <div class="container grid2">
        <div class="card"><span class="kicker">Volunteer experience</span>@foreach($volunteers as $item)<h3>{{ $item->title }}</h3><p class="muted">{{ $item->period }}</p><ul>@foreach(array_filter(explode("\n", $item->description ?? '')) as $line)<li>{{ $line }}</li>@endforeach</ul>@endforeach</div>
        <div class="card"><span class="kicker">Achievements</span>@foreach($achievements as $item)<h3>{{ $item->title }}</h3><p class="muted">{{ $item->period }}</p><p>{{ $item->description }}</p>@endforeach</div>
    </div>
</section>

<section class="section" id="services">
    <div class="container">
        <span class="kicker">Services I offer</span><h2>Development, writing and digital support services for clients and businesses.</h2>
        @foreach($services as $category => $items)
            <h3>{{ $category }}</h3><div class="grid3" style="margin-bottom:28px">@foreach($items as $service)<div class="card flat"><h4>{{ $service->title }}</h4><p class="muted">{{ $service->description }}</p><a class="small-btn blue" href="#contact" data-service="{{ $service->title }}">Make an inquiry</a></div>@endforeach</div>
        @endforeach
    </div>
</section>

<section class="section alt" id="cv">
    <div class="container grid2">
        <div><span class="kicker">Downloadable CV</span><h2>A concise professional CV for employers and clients.</h2><p class="muted">The CV is publicly downloadable and can be replaced from the secure administration area.</p></div>
        <div class="cv-box"><h3>{{ $settings['full_name'] ?? '' }}</h3><p>{{ $settings['headline'] ?? '' }}</p><p class="muted">{{ $settings['location'] ?? '' }} · {{ $settings['email'] ?? '' }}</p>@if($settings['cv_path'] ?? false)<iframe title="CV preview" src="{{ Storage::disk('public')->url($settings['cv_path']) }}" style="width:100%;height:360px;border:1px solid var(--line);border-radius:16px;background:white"></iframe><p><a class="btn primary" href="{{ route('cv.download') }}">Download CV PDF</a></p>@else<p class="muted">CV PDF will be available here after upload.</p>@endif</div>
    </div>
</section>

<section class="section" id="contact">
    <div class="container contact-grid">
        <div>
            <span class="kicker">Contact</span><h2>Let’s discuss opportunities, projects or support needs.</h2>
            <div class="card flat"><p><strong>Email</strong><br><a href="mailto:{{ $settings['email'] ?? '' }}">{{ $settings['email'] ?? '' }}</a></p><p><strong>Phone</strong><br>{{ $settings['phone'] ?? '' }}</p><p><strong>Location</strong><br>{{ $settings['location'] ?? '' }}</p><p>@if($settings['whatsapp'] ?? false)<a class="small-btn blue" target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D+/', '', $settings['whatsapp']) }}">WhatsApp</a>@endif @if($settings['linkedin'] ?? false)<a class="small-btn" target="_blank" rel="noopener" href="{{ $settings['linkedin'] }}">LinkedIn</a>@endif @if($settings['github'] ?? false)<a class="small-btn" target="_blank" rel="noopener" href="{{ $settings['github'] }}">GitHub</a>@endif</p></div>
        </div>
        <div class="card">
            @if(session('success'))<div class="flash">{{ session('success') }}</div>@endif
            <form method="post" action="{{ route('contact.store') }}">
                @csrf
                <input class="hidden" type="text" name="website" tabindex="-1" autocomplete="off">
                <div class="field"><label for="name">Full Name</label><input id="name" name="name" value="{{ old('name') }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="email">Email Address</label><input id="email" type="email" name="email" value="{{ old('email') }}" required>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="subject">Subject</label><input id="subject" name="subject" value="{{ old('subject') }}" required>@error('subject')<div class="error">{{ $message }}</div>@enderror</div>
                <div class="field"><label for="message">Message</label><textarea id="message" name="message" required>{{ old('message') }}</textarea>@error('message')<div class="error">{{ $message }}</div>@enderror</div>
                <button class="btn primary" type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>
@endsection
