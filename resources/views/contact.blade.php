@extends('layouts.app')

@section('title', 'Contact — AutomateBolt CRM')
@section('description', 'Talk to AutomateBolt sales, support, or partnerships. We respond within four business hours, every business day.')

@section('content')

<section class="page-head">
    <div class="container">
        <span class="eyebrow eyebrow--orange">Get in touch</span>
        <h1>Tell us what you're solving. We'll help you solve it.</h1>
        <p class="lead">Whether you're trialing AutomateBolt, scoping an enterprise rollout, or just want a second opinion on your CRM stack — we'd love to hear from you.</p>
    </div>
</section>

<section class="section" style="padding-top: 30px;">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <div class="info-card">
                    <div class="ico">@</div>
                    <div>
                        <b>Email us</b>
                        <span>support@automatebolt.com</span>
                    </div>
                </div>
                <div class="info-card">
                    <div class="ico">☏</div>
                    <div>
                        <b>Call sales</b>
                        <span>+1 (415) 555-0199 · Mon–Fri 8am–6pm PT</span>
                    </div>
                </div>
                <div class="info-card">
                    <div class="ico">⌂</div>
                    <div>
                        <b>HQ office</b>
                        <span>340 Bryant Street, Floor 4<br>San Francisco, CA 94107</span>
                    </div>
                </div>
                <div class="info-card">
                    <div class="ico">🌍</div>
                    <div>
                        <b>Global support</b>
                        <span>24/7 priority chat on Growth &amp; Enterprise plans</span>
                    </div>
                </div>
                <div class="info-card">
                    <div class="ico">⚑</div>
                    <div>
                        <b>Partnerships</b>
                        <span>partners@automatebolt.com</span>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <h3 style="margin-bottom: 8px;">Let's talk.</h3>
                <p style="color: var(--muted); margin-bottom: 26px;">A real human reads every message. We typically respond within four business hours.</p>

                <form onsubmit="event.preventDefault(); var msg=document.getElementById('form-status'); msg.style.display='block'; this.reset();">
                    <div class="form-row">
                        <div class="field">
                            <label for="fname">First name</label>
                            <input id="fname" type="text" placeholder="Jordan" required>
                        </div>
                        <div class="field">
                            <label for="lname">Last name</label>
                            <input id="lname" type="text" placeholder="Mercer" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label for="email">Work email</label>
                            <input id="email" type="email" placeholder="jordan@company.com" required>
                        </div>
                        <div class="field">
                            <label for="company">Company</label>
                            <input id="company" type="text" placeholder="Your company" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="field">
                            <label for="size">Team size</label>
                            <select id="size">
                                <option>1–5 reps</option>
                                <option>6–20 reps</option>
                                <option>21–50 reps</option>
                                <option>50+ reps</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="topic">I'd like to talk about</label>
                            <select id="topic">
                                <option>Starting a free trial</option>
                                <option>Booking a demo</option>
                                <option>Pricing &amp; enterprise plans</option>
                                <option>Partnership opportunity</option>
                                <option>Support &amp; technical question</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row form-row--full">
                        <div class="field">
                            <label for="msg">Tell us more</label>
                            <textarea id="msg" placeholder="What's the current setup, what's not working, and what would success look like for you?"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn--primary" style="width: 100%;">Send message <span class="arrow">→</span></button>
                    <p id="form-status" style="display:none; color: var(--highlight); margin-top: 18px; font-family: var(--font-display); font-weight: 600;">✓ Thanks — your message is on its way. We'll be in touch shortly.</p>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
