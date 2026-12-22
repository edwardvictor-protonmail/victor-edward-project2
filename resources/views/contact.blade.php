@extends('layouts.app')

@section('title', 'Contact | Victor Edward')
@section('meta_description', 'Contact Victor Edward about a project, collaboration or new idea.')

@section('content')
<section class="contact-page">
    <div class="shell contact-page-grid">
        <div class="contact-page-copy reveal">
            <div class="section-label"><span>04</span> Contact</div>
            <h1>Have an idea?<br><em>Let’s talk.</em></h1>
            <p>Tell me a little about your project, where you are in the process, and what success looks like.</p>
            <a class="contact-email" href="mailto:hello@victoredward.dev">hello@victoredward.dev <span>&nearr;</span></a>
        </div>

        @if (config('app.static_export'))
            <div class="contact-form reveal">
                <p>For project enquiries and collaborations, send Victor an email.</p>
                <a class="button button-primary" href="mailto:hello@victoredward.dev">Email Victor <span>&nearr;</span></a>
            </div>
        @else
            <form class="contact-form reveal" method="POST" action="{{ route('contact.store') }}">
                @csrf
                @if (session('success'))
                    <div class="form-success" role="status">{{ session('success') }}</div>
                @endif
                <label>
                    <span>Name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required>
                    @error('name')<small>{{ $message }}</small>@enderror
                </label>
                <label>
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<small>{{ $message }}</small>@enderror
                </label>
                <label>
                    <span>Subject</span>
                    <input type="text" name="subject" value="{{ old('subject') }}" required>
                    @error('subject')<small>{{ $message }}</small>@enderror
                </label>
                <label>
                    <span>Message</span>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                    @error('message')<small>{{ $message }}</small>@enderror
                </label>
                <button class="button button-primary" type="submit">Send message <span>&nearr;</span></button>
            </form>
        @endif
    </div>
</section>
@endsection
