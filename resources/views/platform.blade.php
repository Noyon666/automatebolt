@extends('layouts.app')

@section('title', 'Platform — AutomateBolt CRM')
@section('description', 'Tour the AutomateBolt platform: pipeline, conversations, automation, analytics, and the AI assistant that ties them together.')

@section('content')

<section class="page-head">
    <div class="container">
        <span class="eyebrow eyebrow--teal">The AutomateBolt Platform</span>
        <h1>Five products. One revenue engine.</h1>
        <p class="lead">A connected CRM where every module talks to the others — so your customer data finally tells one coherent story instead of arguing across five tabs.</p>
    </div>
</section>

{{-- Pipeline --}}
<section class="section" id="pipeline">
    <div class="container">
        <div class="split">
            <div>
                <span class="eyebrow">01 · Pipeline</span>
                <h2>The pipeline your reps will actually keep clean.</h2>
                <p class="lead">Drag-and-drop deals across stages, see at a glance which conversations have gone cold, and let our AI assistant suggest the next best step on every record — automatically.</p>
                <ul class="split-list">
                    <li><span class="check">✓</span><div><b>Multi-pipeline boards</b><small>Separate flows for new business, expansion, and renewals — without juggling instances.</small></div></li>
                    <li><span class="check">✓</span><div><b>Deal scoring with AI</b><small>Win-probability calculated from past closes, activity signals, and persona fit.</small></div></li>
                    <li><span class="check">✓</span><div><b>One-click forecasting</b><small>Submit a rep, manager, or committed forecast in seconds — historical accuracy attached.</small></div></li>
                </ul>
            </div>
            <div class="split-visual">
                <img src="{{ asset('images/features/pipeline.jpg') }}" alt="Pipeline view">
            </div>
        </div>
    </div>
</section>

{{-- Conversations --}}
<section class="section section--alt" id="inbox">
    <div class="container">
        <div class="split split--reverse">
            <div>
                <span class="eyebrow eyebrow--teal">02 · Conversations</span>
                <h2>Every channel. One inbox. Zero context-switching.</h2>
                <p class="lead">Email, web chat, WhatsApp, SMS, inbound calls — all stream into one shared inbox that's automatically attached to the right deal, contact, and account.</p>
                <ul class="split-list">
                    <li><span class="check">✓</span><div><b>Shared team inbox</b><small>Assign, snooze, and collaborate without forwarding email threads.</small></div></li>
                    <li><span class="check">✓</span><div><b>AI reply drafts</b><small>One-click responses that sound like you, tuned to deal context and history.</small></div></li>
                    <li><span class="check">✓</span><div><b>Inbox-to-deal flow</b><small>Convert any conversation into a deal, task, or contact in two clicks.</small></div></li>
                </ul>
            </div>
            <div class="split-visual">
                <img src="{{ asset('images/features/collaboration.jpg') }}" alt="Conversations inbox">
            </div>
        </div>
    </div>
</section>

{{-- Automation --}}
<section class="section" id="automation">
    <div class="container">
        <div class="split">
            <div>
                <span class="eyebrow eyebrow--orange">03 · Automation</span>
                <h2>The workflow studio that finally feels like building, not coding.</h2>
                <p class="lead">Drag triggers, conditions, and actions onto a canvas. Build round-robin lead routing, multi-step nurture sequences, and renewal reminders without writing a single line of code.</p>
                <ul class="split-list">
                    <li><span class="check">✓</span><div><b>200+ pre-built recipes</b><small>Stage triggers, no-response nudges, expansion alerts — proven, opinionated, ready in one click.</small></div></li>
                    <li><span class="check">✓</span><div><b>Conditional logic</b><small>Branch by industry, region, value, or any custom field — without forking your flow.</small></div></li>
                    <li><span class="check">✓</span><div><b>Always-on monitoring</b><small>Run logs, error retries, and Slack alerts when something needs a human.</small></div></li>
                </ul>
            </div>
            <div class="split-visual">
                <img src="{{ asset('images/features/automation.jpg') }}" alt="Automation builder">
            </div>
        </div>
    </div>
</section>

{{-- Analytics --}}
<section class="section section--alt" id="analytics">
    <div class="container">
        <div class="split split--reverse">
            <div>
                <span class="eyebrow">04 · Analytics</span>
                <h2>Dashboards your VP trusts. Insights your reps act on.</h2>
                <p class="lead">Live pipeline coverage, conversion at every stage, rep activity, and forecast accuracy — all rendered in dashboards that explain themselves and stay accurate without manual cleanup.</p>
                <ul class="split-list">
                    <li><span class="check">✓</span><div><b>Live revenue dashboards</b><small>Pipeline coverage, won/lost trends, cycle time — refreshed in seconds, not nightly.</small></div></li>
                    <li><span class="check">✓</span><div><b>Custom report builder</b><small>Slice, group, and pivot without exporting to a spreadsheet. Share or schedule in one click.</small></div></li>
                    <li><span class="check">✓</span><div><b>Win-loss intelligence</b><small>Tag deal outcomes and let AutomateBolt summarize patterns you'd never spot manually.</small></div></li>
                </ul>
            </div>
            <div class="split-visual">
                <img src="{{ asset('images/features/analytics.jpg') }}" alt="Analytics dashboard">
            </div>
        </div>
    </div>
</section>

{{-- Mobile --}}
<section class="section" id="mobile">
    <div class="container">
        <div class="split">
            <div>
                <span class="eyebrow eyebrow--teal">05 · Mobile &amp; AI Assistant</span>
                <h2>A CRM that travels with you, and an assistant that does the busywork.</h2>
                <p class="lead">Update deals from the parking lot, log notes via voice, and let our AI assistant prep your day with a one-page briefing that highlights the deals worth your attention.</p>
                <ul class="split-list">
                    <li><span class="check">✓</span><div><b>Native iOS &amp; Android apps</b><small>Push notifications for hot leads, offline-first deal updates, click-to-call from anywhere.</small></div></li>
                    <li><span class="check">✓</span><div><b>AI daily briefing</b><small>Wake up to a one-page summary of which deals slipped, which prospects opened your email, and what to do next.</small></div></li>
                    <li><span class="check">✓</span><div><b>Voice notes &amp; transcription</b><small>Dictate notes after a meeting — they auto-attach to the right deal with a clean summary.</small></div></li>
                </ul>
            </div>
            <div class="split-visual">
                <img src="{{ asset('images/features/mobile.jpg') }}" alt="Mobile CRM">
            </div>
        </div>
    </div>
</section>

{{-- Integrations --}}
<section class="section section--alt" id="integrations">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--orange">Integrations</span>
            <h2>160+ native apps. One open API.</h2>
            <p class="lead">Connect your inbox, calendar, billing, ad platforms, and support stack in a few clicks. We sync the messy parts so your team doesn't have to.</p>
        </div>
        <div class="logo-row">
            <div class="logo">Gmail<small>EMAIL</small></div>
            <div class="logo">Outlook<small>EMAIL</small></div>
            <div class="logo">Slack<small>CHAT</small></div>
            <div class="logo">Zoom<small>MEETINGS</small></div>
            <div class="logo">Stripe<small>BILLING</small></div>
            <div class="logo">HubSpot<small>MARKETING</small></div>
        </div>
        <div class="logo-row" style="margin-top: 32px;">
            <div class="logo">DocuSign<small>SIGNATURES</small></div>
            <div class="logo">QuickBooks<small>FINANCE</small></div>
            <div class="logo">Twilio<small>MESSAGING</small></div>
            <div class="logo">Segment<small>DATA</small></div>
            <div class="logo">Zapier<small>AUTOMATION</small></div>
            <div class="logo">Snowflake<small>WAREHOUSE</small></div>
        </div>
    </div>
</section>

{{-- Final CTA --}}
<section class="section">
    <div class="container">
        <div class="cta-banner">
            <h2>Tour the platform on a 20-minute call.</h2>
            <p>We'll walk through your exact workflow — pipeline, conversations, automations — and show you what week one looks like.</p>
            <div class="cta-row cta-row--center">
                <a href="{{ route('contact') }}" class="btn btn--primary">Book a guided demo <span class="arrow">→</span></a>
                <a href="{{ route('pricing') }}" class="btn btn--outline-light">See pricing</a>
            </div>
        </div>
    </div>
</section>

@endsection
