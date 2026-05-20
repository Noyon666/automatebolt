@extends('layouts.app')

@section('title', 'Solutions — AutomateBolt CRM by Industry')
@section('description', 'AutomateBolt CRM is tuned for SaaS, real estate, e-commerce, agencies, financial services, and healthcare — out of the box.')

@section('content')

<section class="page-head">
    <div class="container">
        <span class="eyebrow">Solutions by industry</span>
        <h1>One CRM. Six industries. Zero rebuilds.</h1>
        <p class="lead">Pre-tuned pipelines, automations, and dashboards that respect how your industry actually sells — built with input from operators who lived the workflow.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="industry-grid">
            <div class="industry-card" id="saas">
                <img src="{{ asset('images/solutions/saas.jpg') }}" alt="SaaS team">
                <div class="industry-body">
                    <span class="pill">SAAS &amp; TECH</span>
                    <h3>Growth-stage SaaS</h3>
                    <p>Trial-to-paid conversion tracking, PLG signal scoring, expansion alerts, and renewal forecasts your CFO will trust.</p>
                </div>
            </div>
            <div class="industry-card" id="realestate">
                <img src="{{ asset('images/solutions/realestate.jpg') }}" alt="Real estate professionals">
                <div class="industry-body">
                    <span class="pill">REAL ESTATE</span>
                    <h3>Brokers &amp; agents</h3>
                    <p>Property-aware pipelines, showing follow-ups, drip nurtures for cold leads, and a mobile app built for the road.</p>
                </div>
            </div>
            <div class="industry-card" id="ecommerce">
                <img src="{{ asset('images/solutions/ecommerce.jpg') }}" alt="E-commerce team">
                <div class="industry-body">
                    <span class="pill">E-COMMERCE</span>
                    <h3>Direct-to-consumer brands</h3>
                    <p>Order timelines, win-back sequences, subscription renewals, and post-purchase journeys that lift LTV.</p>
                </div>
            </div>
            <div class="industry-card" id="agencies">
                <img src="{{ asset('images/solutions/agencies.jpg') }}" alt="Agency team">
                <div class="industry-body">
                    <span class="pill">AGENCIES</span>
                    <h3>Creative &amp; digital agencies</h3>
                    <p>Project-shaped deals, retainer tracking, client portals, and polished proposals — all in one workspace.</p>
                </div>
            </div>
            <div class="industry-card" id="finance">
                <img src="{{ asset('images/solutions/finance.jpg') }}" alt="Financial services">
                <div class="industry-body">
                    <span class="pill">FINANCIAL SERVICES</span>
                    <h3>Advisors &amp; brokerages</h3>
                    <p>Compliance-friendly logging, household relationship views, and review-meeting reminders that never miss.</p>
                </div>
            </div>
            <div class="industry-card" id="healthcare">
                <img src="{{ asset('images/solutions/healthcare.jpg') }}" alt="Healthcare practice">
                <div class="industry-body">
                    <span class="pill">HEALTHCARE</span>
                    <h3>Clinics &amp; practices</h3>
                    <p>HIPAA-aware patient journeys, intake automation, and recall campaigns that fill the appointment book.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--teal">Why teams pick AutomateBolt</span>
            <h2>The same platform, dressed for your reality.</h2>
            <p class="lead">No matter which template you start from, you get the same calm interface — only the language, fields, and automations are tuned to how your team already speaks.</p>
        </div>

        <div class="workflow">
            <div class="work-card">
                <h4>Templates that fit</h4>
                <p>Pipeline stages, deal fields, and dashboards prebuilt around your industry's actual workflow.</p>
            </div>
            <div class="work-card">
                <h4>Compliance built in</h4>
                <p>SOC 2 Type II, GDPR-ready data residency, and HIPAA controls for healthcare deployments.</p>
            </div>
            <div class="work-card">
                <h4>Integrations that matter</h4>
                <p>MLS feeds, Shopify orders, ad platforms, billing — every industry pack ships with its critical connectors.</p>
            </div>
            <div class="work-card">
                <h4>Implementation included</h4>
                <p>A dedicated onboarding specialist who's run the workflow before, not a junior reading from a checklist.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-banner">
            <h2>Don't see your industry?</h2>
            <p>We work with vertical SaaS, logistics, manufacturing, education, non-profits and more. Let's see if AutomateBolt fits the way you sell.</p>
            <div class="cta-row cta-row--center">
                <a href="{{ route('contact') }}" class="btn btn--primary">Talk to a specialist <span class="arrow">→</span></a>
                <a href="{{ route('platform') }}" class="btn btn--outline-light">Tour the platform</a>
            </div>
        </div>
    </div>
</section>

@endsection
