@extends('layouts.app')

@section('title', 'Skills | Victor Edward')
@section('meta_description', 'Product design, full-stack development and creative direction services.')

@section('content')
<section class="page-hero shell">
    <div class="section-label reveal"><span>03</span> Skills &amp; services</div>
    <h1 class="reveal">From idea to<br><em>finished product.</em></h1>
</section>

<section class="page-section shell">
    <div class="skills-page-grid">
        <article class="skill-feature reveal">
            <span>01</span>
            <h2>Product design</h2>
            <p>Research, information architecture, wireframes, interface design, and scalable design systems.</p>
            <div class="tag-list"><b>UX research</b><b>UI design</b><b>Prototyping</b><b>Design systems</b></div>
        </article>
        <article class="skill-feature reveal">
            <span>02</span>
            <h2>Development</h2>
            <p>Fast, secure and maintainable applications built around clear product requirements.</p>
            <div class="tag-list"><b>Laravel</b><b>PHP</b><b>JavaScript</b><b>MySQL</b><b>REST APIs</b></div>
        </article>
        <article class="skill-feature reveal">
            <span>03</span>
            <h2>Creative direction</h2>
            <p>Strong visual systems and digital experiences that communicate a brand with confidence.</p>
            <div class="tag-list"><b>Strategy</b><b>Brand identity</b><b>Art direction</b><b>Content</b></div>
        </article>
    </div>
</section>

<section class="toolbelt">
    <div class="shell reveal">
        <p>Daily toolkit</p>
        <div class="tool-list"><span>Laravel</span><span>Livewire</span><span>Vue</span><span>Tailwind</span><span>Figma</span><span>Git</span></div>
    </div>
</section>
@endsection
