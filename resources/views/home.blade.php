@extends('layouts.app')

@section('title', 'AutomateBolt — The Revenue CRM Built for Modern Teams')
@section('description', 'Capture every lead, automate the busywork, and close more revenue. AutomateBolt is the unified CRM trusted by fast-growing teams worldwide.')

@section('content')

{{-- ========== Hero ========== --}}
<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div>
                <span class="eyebrow">★ Trusted by 12,400+ revenue teams</span>
                <h1>Where customer relationships <span class="grad">become predictable revenue.</span></h1>
                <p class="hero-lead">AutomateBolt unifies your pipeline, conversations, and customer data into one calm workspace — so your team stops chasing tabs and starts closing more deals, faster.</p>
                <div class="cta-row">
                    <a href="{{ route('contact') }}" class="btn btn--primary">Start 14-day free trial <span class="arrow">→</span></a>
                    <a href="{{ route('platform') }}" class="btn btn--ghost">Tour the platform</a>
                </div>
                <div class="hero-trust">
                    <span class="stars">★★★★★</span>
                    <span>4.9 average rating across 2,800+ verified reviews</span>
                </div>
            </div>

            <div class="hero-visual">
                <img src="{{ asset('images/hero/hero-dashboard.jpg') }}" alt="Modern team using AutomateBolt CRM">
                <div class="hero-badge">
                    <span class="dot"></span>
                    <div>
                        <strong>+38% pipeline velocity</strong>
                        <span>Average for new customers in 90 days</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== Logo strip ========== --}}
<section class="logo-strip">
    <div class="container">
        <p class="logo-strip-label">Powering revenue teams at companies you know</p>
        <div class="logo-row">
            <div class="logo">NORTHWIND<small>SAAS</small></div>
            <div class="logo">Lumen<small>FINTECH</small></div>
            <div class="logo">Brightway<small>AGENCY</small></div>
            <div class="logo">Kavari<small>RETAIL</small></div>
            <div class="logo">Orbital<small>STUDIOS</small></div>
            <div class="logo">Holtz &amp; Co<small>CONSULTING</small></div>
        </div>
    </div>
</section>

{{-- ========== Feature grid ========== --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--teal">A complete revenue platform</span>
            <h2>Every conversation, contact, and deal — finally in one calm place.</h2>
            <p class="lead">Stop bouncing between five tools to do one job. AutomateBolt replaces the spreadsheets, sticky notes, and disconnected inboxes with one workspace your team will actually enjoy opening.</p>
        </div>

        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-thumb"><img src="{{ asset('images/features/contacts.jpg') }}" alt=""></div>
                <h3>Contacts that remember everything</h3>
                <p>A complete 360° view of every customer — emails, calls, deals, support tickets, and quiet birthdays. Your team will never ask "who is this person again?"</p>
                <div class="feature-meta">Smart contact intelligence →</div>
            </div>
            <div class="feature-card">
                <div class="feature-thumb"><img src="{{ asset('images/features/pipeline.jpg') }}" alt=""></div>
                <h3>Pipeline that moves itself</h3>
                <p>Drag-and-drop deals across stages, set probability and win odds with AI hints, and forecast next quarter without opening a single spreadsheet.</p>
                <div class="feature-meta">Visual pipeline boards →</div>
            </div>
            <div class="feature-card">
                <div class="feature-thumb"><img src="{{ asset('images/features/automation.jpg') }}" alt=""></div>
                <h3>Automation without the duct tape</h3>
                <p>Build follow-up sequences, lead routing, and task assignments with a no-code editor. If you can sketch it on a whiteboard, you can ship it before lunch.</p>
                <div class="feature-meta">Workflow studio →</div>
            </div>
            <div class="feature-card">
                <div class="feature-thumb"><img src="{{ asset('images/features/analytics.jpg') }}" alt=""></div>
                <h3>Revenue analytics that explain themselves</h3>
                <p>Live dashboards for pipeline, conversion, and rep performance. Click any number and AutomateBolt tells you why it moved — in plain English.</p>
                <div class="feature-meta">Insight reports →</div>
            </div>
            <div class="feature-card">
                <div class="feature-thumb"><img src="{{ asset('images/features/collaboration.jpg') }}" alt=""></div>
                <h3>One inbox for every conversation</h3>
                <p>Email, WhatsApp, web chat, and inbound calls stream into a single shared inbox with assignment, snooze, and full deal context attached.</p>
                <div class="feature-meta">Unified inbox →</div>
            </div>
            <div class="feature-card">
                <div class="feature-thumb"><img src="{{ asset('images/features/mobile.jpg') }}" alt=""></div>
                <h3>Mobile-first, deal-anywhere</h3>
                <p>Update deals from the parking lot, log notes after a coffee meeting, and respond to leads instantly — our native apps were designed for sellers on the move.</p>
                <div class="feature-meta">iOS &amp; Android →</div>
            </div>
        </div>
    </div>
</section>

{{-- ========== Split / Showcase 1 ========== --}}
<section class="section section--alt">
    <div class="container">
        <div class="split">
            <div>
                <span class="eyebrow">Why teams switch</span>
                <h2>Reps actually use AutomateBolt — and that changes everything.</h2>
                <p class="lead">Traditional CRMs were built for managers who run reports. AutomateBolt was built for the reps who run revenue. The result is data hygiene that doesn't require nagging, dashboards your VP trusts, and a sales floor that feels less like data entry and more like deal making.</p>

                <ul class="split-list">
                    <li>
                        <span class="check">✓</span>
                        <div>
                            <b>Two-minute onboarding</b>
                            <small>New reps create their first deal in under three minutes — no training session needed.</small>
                        </div>
                    </li>
                    <li>
                        <span class="check">✓</span>
                        <div>
                            <b>Auto-captured activity</b>
                            <small>Calls, emails, and meetings log themselves. Your reps stop typing notes and start having conversations.</small>
                        </div>
                    </li>
                    <li>
                        <span class="check">✓</span>
                        <div>
                            <b>Coaching built in</b>
                            <small>Deal scorecards, win-loss insights, and recorded calls help managers coach in flow, not in retrospect.</small>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="split-visual">
                <img src="{{ asset('images/about/team-meeting.jpg') }}" alt="Revenue team in a coaching session">
            </div>
        </div>
    </div>
</section>

{{-- ========== Workflow / How it works ========== --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--orange">From signup to first closed deal</span>
            <h2>Up and running in a single afternoon.</h2>
            <p class="lead">No agency invoices. No six-month rollout. AutomateBolt was designed to feel useful in hour one and indispensable by week two.</p>
        </div>

        <div class="workflow">
            <div class="work-card">
                <h4>Connect your data</h4>
                <p>Import contacts from a spreadsheet, sync your inbox, or pull from your existing CRM. We map the messy parts for you.</p>
            </div>
            <div class="work-card">
                <h4>Design your pipeline</h4>
                <p>Start from a proven template for SaaS, agencies, real estate, or e-commerce — or build your own in minutes.</p>
            </div>
            <div class="work-card">
                <h4>Switch on automation</h4>
                <p>Turn on lead routing, follow-up nudges, and meeting reminders. Your reps stop forgetting and your prospects stop ghosting.</p>
            </div>
            <div class="work-card">
                <h4>Watch revenue compound</h4>
                <p>Track conversion at every stage, coach reps in the deals that matter, and forecast next quarter with confidence.</p>
            </div>
        </div>
    </div>
</section>

{{-- ========== Stats / Dark section ========== --}}
<section class="section section--dark">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--light">Numbers our customers report</span>
            <h2>Faster pipelines. Better forecasts. Happier humans.</h2>
            <p class="lead" style="color: rgba(255, 250, 247, .82);">A snapshot of average results 90 days after switching to AutomateBolt, across 1,400+ customers we benchmarked in 2025.</p>
        </div>
        <div class="stats">
            <div class="stat-card">
                <div class="stat-num">+38%</div>
                <div class="stat-label">Pipeline velocity</div>
                <p class="stat-desc">Deals move through stages faster thanks to auto-routing and follow-up nudges.</p>
            </div>
            <div class="stat-card">
                <div class="stat-num">12 hrs</div>
                <div class="stat-label">Saved per rep per week</div>
                <p class="stat-desc">Auto-captured calls, emails, and meeting notes mean less typing, more selling.</p>
            </div>
            <div class="stat-card">
                <div class="stat-num">94%</div>
                <div class="stat-label">Adoption in week one</div>
                <p class="stat-desc">An interface reps actually want to open every morning. No more shadow spreadsheets.</p>
            </div>
            <div class="stat-card">
                <div class="stat-num">2.3×</div>
                <div class="stat-label">Forecast accuracy</div>
                <p class="stat-desc">AI deal scoring narrows the gap between optimistic projections and what actually closes.</p>
            </div>
        </div>
    </div>
</section>

{{-- ========== Industries / Solutions Preview ========== --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--teal">Built for the way you sell</span>
            <h2>One CRM, shaped by your industry.</h2>
            <p class="lead">Pre-tuned pipelines, automations, and dashboards for the way real teams actually sell — not the way last decade's CRMs assumed you would.</p>
        </div>

        <div class="industry-grid">
            <div class="industry-card">
                <img src="{{ asset('images/solutions/saas.jpg') }}" alt="SaaS team">
                <div class="industry-body">
                    <span class="pill">SaaS &amp; TECH</span>
                    <h3>Growth-stage SaaS</h3>
                    <p>Trial conversions, expansion tracking, and renewal forecasts that PLG teams genuinely use.</p>
                </div>
            </div>
            <div class="industry-card">
                <img src="{{ asset('images/solutions/realestate.jpg') }}" alt="Real estate professionals">
                <div class="industry-body">
                    <span class="pill">REAL ESTATE</span>
                    <h3>Brokers &amp; agents</h3>
                    <p>Property pipelines, drip nurtures for cold leads, and showing follow-ups that don't fall through.</p>
                </div>
            </div>
            <div class="industry-card">
                <img src="{{ asset('images/solutions/agencies.jpg') }}" alt="Agency team at work">
                <div class="industry-body">
                    <span class="pill">AGENCIES</span>
                    <h3>Creative &amp; digital agencies</h3>
                    <p>Project-based deals, retainer tracking, and client portals that make your team look polished.</p>
                </div>
            </div>
        </div>
        <div class="cta-row cta-row--center" style="margin-top: 40px;">
            <a href="{{ route('solutions') }}" class="btn btn--purple">Explore all industries <span class="arrow">→</span></a>
        </div>
    </div>
</section>

{{-- ========== Testimonials ========== --}}
<section class="section section--alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">What customers say</span>
            <h2>The CRM teams actually thank their ops lead for.</h2>
        </div>

        <div class="tg">
            <div class="testimonial testimonial--large">
                <p class="quote">"We tried four other CRMs in three years. AutomateBolt is the first one our reps stopped complaining about — and the first one our forecast actually matches. The team built more pipeline in our first quarter on it than the entire previous half-year."</p>
                <div class="tperson">
                    <img src="{{ asset('images/testimonials/person-1.jpg') }}" alt="">
                    <div>
                        <strong>Priya Ramaswamy</strong>
                        <span>VP Revenue Operations, Lumen Fintech</span>
                    </div>
                </div>
            </div>

            <div class="tg-small">
                <div class="testimonial testimonial--small">
                    <p class="quote">"The conversations inbox alone saved us from buying a separate help-desk. Everything is just… in the right place."</p>
                    <div class="tperson">
                        <img src="{{ asset('images/testimonials/person-2.jpg') }}" alt="">
                        <div>
                            <strong>Marcus Holloway</strong>
                            <span>Head of Sales, Brightway Agency</span>
                        </div>
                    </div>
                </div>
                <div class="testimonial testimonial--small">
                    <p class="quote">"Our forecast accuracy went from 'gut feeling' to 'board-ready' in about six weeks. I sleep better."</p>
                    <div class="tperson">
                        <img src="{{ asset('images/testimonials/person-3.jpg') }}" alt="">
                        <div>
                            <strong>Yuki Tanaka</strong>
                            <span>CRO, Northwind SaaS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ========== Integrations strip ========== --}}
<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--orange">160+ native integrations</span>
            <h2>Plays nicely with the tools you already use.</h2>
            <p class="lead">Connect your inbox, calendar, ad platforms, billing, and support in a few clicks. No engineering ticket required.</p>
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
            <div class="logo">QuickBooks<small>FINANCE</small></div>
            <div class="logo">DocuSign<small>CONTRACTS</small></div>
            <div class="logo">WhatsApp<small>MESSAGING</small></div>
            <div class="logo">Calendly<small>SCHEDULING</small></div>
            <div class="logo">Intercom<small>SUPPORT</small></div>
            <div class="logo">Zapier<small>AUTOMATION</small></div>
        </div>
    </div>
</section>

{{-- ========== Final CTA Banner ========== --}}
<section class="section">
    <div class="container">
        <div class="cta-banner">
            <span class="eyebrow eyebrow--light">No credit card. Cancel anytime.</span>
            <h2>Bring calm to your revenue team this week.</h2>
            <p>Start a 14-day free trial — your data is yours, our team imports it for you, and your reps will thank you on day one.</p>
            <div class="cta-row cta-row--center">
                <a href="{{ route('contact') }}" class="btn btn--primary">Start free trial <span class="arrow">→</span></a>
                <a href="{{ route('contact') }}" class="btn btn--outline-light">Book a 20-min demo</a>
            </div>
        </div>
    </div>
</section>

@endsection
