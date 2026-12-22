@extends('layouts.app')

@section('title', 'Projects | Victor Edward')
@section('meta_description', 'Selected web, mobile and SaaS projects by Victor Edward.')

@section('content')
<section class="page-hero shell">
    <div class="section-label reveal"><span>02</span> Selected work</div>
    <h1 class="reveal">Projects with<br><em>purpose.</em></h1>
</section>

<section class="work page-projects">
    <div class="shell">
        <div class="project-list">
            <article class="project-card project-orange reveal">
                <div class="project-preview"><div class="browser-window"><div class="browser-bar"><i></i><i></i><i></i></div><div class="dashboard"><aside><b></b><i></i><i></i><i></i><i></i></aside><div class="dashboard-main"><div class="dash-top"><span></span><b></b></div><div class="chart-bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></div></div></div></div>
                <div class="project-info"><p>01 / Web application</p><h3>Pulse Analytics</h3><span>Laravel &bull; Vue &bull; Data visualization</span><a href="{{ route('contact') }}" aria-label="Discuss a similar project">&nearr;</a></div>
            </article>
            <article class="project-card project-ink reveal">
                <div class="project-preview"><div class="phone phone-left"><div class="phone-notch"></div><div class="phone-screen"><span>Good morning</span><b>$12,480</b><i></i><i></i><i></i></div></div><div class="phone phone-right"><div class="phone-notch"></div><div class="phone-screen"><span>Balance</span><b>$8,240</b><i></i><i></i><i></i></div></div></div>
                <div class="project-info"><p>02 / Mobile product</p><h3>North Finance</h3><span>UX strategy &bull; Prototyping &bull; Laravel</span><a href="{{ route('contact') }}" aria-label="Discuss a similar project">&nearr;</a></div>
            </article>
            <article class="project-card project-cobalt reveal">
                <div class="project-preview"><div class="editor-card"><div class="editor-sidebar"><i></i><i></i><i></i></div><div class="editor-main"><span></span><span></span><span></span><span></span><b></b></div></div></div>
                <div class="project-info"><p>03 / SaaS platform</p><h3>Studio Workflow</h3><span>Livewire &bull; Alpine.js &bull; Product design</span><a href="{{ route('contact') }}" aria-label="Discuss a similar project">&nearr;</a></div>
            </article>
        </div>
    </div>
</section>
@endsection
