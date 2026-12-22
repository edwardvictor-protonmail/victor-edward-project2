@extends('layouts.app')

@section('title', 'About | Victor Edward')
@section('meta_description', 'Learn about Victor Edward, his approach to design and development.')

@section('content')
<section class="page-hero shell">
    <div class="section-label reveal"><span>01</span> About me</div>
    <h1 class="reveal">Curious mind.<br><em>Thoughtful builder.</em></h1>
</section>

<section class="page-intro">
    <div class="shell about-page-grid">
        <div class="about-portrait reveal">
            <div class="portrait-mark">VE</div>
            <span>Based everywhere work takes me</span>
        </div>
        <div class="about-page-copy reveal">
            <p class="page-lead">I’m a developer and designer focused on creating digital products that feel clear, useful, and genuinely human.</p>
            <p>My work sits between design and engineering. That means I can translate a rough idea into a tested prototype, refine every interaction, and build a dependable product behind it.</p>
            <p>I care about honest collaboration, considered decisions, and the small details that turn a functional interface into an experience people remember.</p>
        </div>
    </div>
</section>

<section class="page-section shell">
    <div class="section-heading reveal">
        <div class="section-label"><span>02</span> How I work</div>
    </div>
    <div class="process-grid">
        <article class="reveal"><span>01</span><h2>Understand</h2><p>Listen closely, ask useful questions, and define the real problem before choosing a solution.</p></article>
        <article class="reveal"><span>02</span><h2>Shape</h2><p>Turn ideas into clear flows and prototypes that make direction visible early.</p></article>
        <article class="reveal"><span>03</span><h2>Build</h2><p>Create robust, accessible experiences with a strong foundation and careful finishing.</p></article>
    </div>
</section>

<section class="contact page-contact">
    <div class="shell contact-inner reveal">
        <p class="eyebrow"><span></span> Available for thoughtful collaborations</p>
        <h2>Let&rsquo;s build something <em>meaningful.</em></h2>
        <a class="button button-light" href="{{ route('contact') }}">Start a conversation <span>&nearr;</span></a>
    </div>
</section>
@endsection
