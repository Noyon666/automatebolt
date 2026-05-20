@extends('layouts.app')

@section('title', 'About — AutomateBolt CRM')
@section('description', 'AutomateBolt was built by revenue operators who refused to keep apologizing for their CRM. Meet the team and our story.')

@section('content')

<section class="page-head">
    <div class="container">
        <span class="eyebrow eyebrow--teal">Our story</span>
        <h1>Built by operators who hated their CRM.</h1>
        <p class="lead">AutomateBolt started in 2021 with a simple question — why does every revenue team apologize for the CRM they pay six figures for? Four years later, the answer is replacing that CRM, in 60+ countries.</p>
    </div>
</section>

<section class="section" style="padding-top: 30px;">
    <div class="container">
        <div class="split">
            <div class="split-visual">
                <img src="{{ asset('images/about/office.jpg') }}" alt="AutomateBolt headquarters">
            </div>
            <div>
                <span class="eyebrow">Why we exist</span>
                <h2>CRMs were designed for managers. We're building one for reps.</h2>
                <p>The CRMs every team grew up with were really reporting tools wearing a friendly face. Reps tolerated them. Managers nagged. And the data — the actual thing the CRM was for — got more wrong each quarter.</p>
                <p>We decided the only way to fix that was to design from the rep's seat outward: a workspace they want to open in the morning, that does the busywork for them, and quietly produces clean data as a side effect.</p>
                <p>Today, more than 12,000 revenue teams across SaaS, real estate, agencies, finance, and healthcare run on AutomateBolt — and we are just getting started.</p>
            </div>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--orange">What we believe</span>
            <h2>Five principles we won't compromise on.</h2>
        </div>

        <div class="workflow">
            <div class="work-card">
                <h4>Reps before reports</h4>
                <p>If reps don't love it, the data is garbage and no manager dashboard will save you. Adoption is the only metric that matters.</p>
            </div>
            <div class="work-card">
                <h4>Calm interfaces win</h4>
                <p>A CRM that fights for attention is a CRM that gets ignored. We obsess over reducing visual noise on every screen.</p>
            </div>
            <div class="work-card">
                <h4>Automate the boring</h4>
                <p>If a human is typing a value that another system already knows, the CRM has failed. Period.</p>
            </div>
            <div class="work-card">
                <h4>Honest pricing</h4>
                <p>No paywall games, no surprise overage bills, no required annual contracts for the basics. Trust compounds.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">Leadership</span>
            <h2>The team that points the ship.</h2>
            <p class="lead">Operators, designers, and engineers who collectively spent two decades miserable in other CRMs — then decided to build the one they wished existed.</p>
        </div>

        <div class="team-grid">
            <div class="team-card">
                <div class="photo"><img src="{{ asset('images/team/founder.jpg') }}" alt="Founder portrait"></div>
                <div class="body">
                    <h4>Anika Velmurugan</h4>
                    <span>Co-founder &amp; CEO</span>
                    <p>Former VP Revenue at a 400-person SaaS. Built three pipelines before deciding to build a CRM instead.</p>
                </div>
            </div>
            <div class="team-card">
                <div class="photo"><img src="{{ asset('images/team/cto.jpg') }}" alt="CTO portrait"></div>
                <div class="body">
                    <h4>Tomás Arenas</h4>
                    <span>Co-founder &amp; CTO</span>
                    <p>Built distributed systems at two unicorns. Believes infrastructure should feel boring on purpose.</p>
                </div>
            </div>
            <div class="team-card">
                <div class="photo"><img src="{{ asset('images/team/cpo.jpg') }}" alt="CPO portrait"></div>
                <div class="body">
                    <h4>Reema Okafor</h4>
                    <span>Chief Product Officer</span>
                    <p>15 years designing tools for sellers, marketers, and CS teams who quietly hated every previous one.</p>
                </div>
            </div>
            <div class="team-card">
                <div class="photo"><img src="{{ asset('images/team/cmo.jpg') }}" alt="CMO portrait"></div>
                <div class="body">
                    <h4>Hugo Lindqvist</h4>
                    <span>Chief Marketing Officer</span>
                    <p>Spent a decade in B2B marketing teams that distrusted the CRM. Now in charge of one worth trusting.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--dark">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--light">By the numbers</span>
            <h2>A team built around customer outcomes.</h2>
        </div>
        <div class="stats">
            <div class="stat-card"><div class="stat-num">12,400+</div><div class="stat-label">Active customers</div><p class="stat-desc">Revenue teams in 62 countries trust AutomateBolt as their system of record.</p></div>
            <div class="stat-card"><div class="stat-num">$4.2B</div><div class="stat-label">Pipeline managed</div><p class="stat-desc">Annualized run-rate of pipeline flowing through AutomateBolt in 2025.</p></div>
            <div class="stat-card"><div class="stat-num">4.9 / 5</div><div class="stat-label">Customer rating</div><p class="stat-desc">Average across G2, Capterra, and verified review platforms.</p></div>
            <div class="stat-card"><div class="stat-num">220</div><div class="stat-label">People &amp; growing</div><p class="stat-desc">Engineers, designers, support, and field operators across six time zones.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-banner">
            <h2>Want to join us?</h2>
            <p>We're hiring across engineering, design, support, and revenue. Async-friendly, generous equity, and a team that takes the craft seriously.</p>
            <div class="cta-row cta-row--center">
                <a href="{{ route('contact') }}" class="btn btn--primary">See open roles <span class="arrow">→</span></a>
                <a href="{{ route('contact') }}" class="btn btn--outline-light">Get in touch</a>
            </div>
        </div>
    </div>
</section>

@endsection
