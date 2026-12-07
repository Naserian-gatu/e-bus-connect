@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <section class="page-header">
        <div class="container">
            <span class="eyebrow">Contact</span>
            <h1>Contact Us</h1>
            <p>We'd love to hear from you.</p>
        </div>
    </section>

    <section class="section" style="padding-top:40px;">
        <div class="container">
            <div class="grid grid-2" style="gap:32px;align-items:start;">
                <div>
                    <ul class="contact-list">
                        <li>
                            <span class="icon-wrap round">@include('partials.icon', ['name' => 'phone'])</span>
                            <div><strong>Phone</strong><span>+254 700 000 000</span></div>
                        </li>
                        <li>
                            <span class="icon-wrap round">@include('partials.icon', ['name' => 'mail'])</span>
                            <div><strong>Email</strong><span>info@ebuskenya.co.ke</span></div>
                        </li>
                        <li>
                            <span class="icon-wrap round">@include('partials.icon', ['name' => 'pin'])</span>
                            <div><strong>Office</strong><span>Nairobi, Kenya</span></div>
                        </li>
                        <li>
                            <span class="icon-wrap round">@include('partials.icon', ['name' => 'clock'])</span>
                            <div><strong>Hours</strong><span>Mon – Sat, 8:00 AM – 6:00 PM</span></div>
                        </li>
                    </ul>
                    <div class="city-visual"></div>
                </div>

                <div class="card" style="padding:30px;">
                    <h3 style="font-size:1.5rem;">Send us a message</h3>
                    <p class="text-muted" style="margin-bottom:22px;">Questions, feedback or route suggestions. We usually reply within one working day.</p>

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ url('/contact') }}">
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Your Name</label>
                                <input class="input" id="name" name="name" value="{{ old('name') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input class="input" id="subject" name="subject" value="{{ old('subject') }}">
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea class="textarea" id="message" name="message" required>{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block btn-lg">@include('partials.icon', ['name' => 'send']) Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
