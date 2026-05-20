@extends('layouts.app')

@section('title', 'Pricing — AutomateBolt CRM')
@section('description', 'Transparent monthly pricing for AutomateBolt CRM. Start a 14-day free trial — no credit card required.')

@section('content')

<section class="page-head">
    <div class="container">
        <span class="eyebrow eyebrow--orange">Honest, transparent pricing</span>
        <h1>Pay for seats, not surprises.</h1>
        <p class="lead">Three plans built to grow with you. No setup fees, no per-feature paywalls, no "talk to sales" tactics for anything under 50 seats.</p>
    </div>
</section>

<section class="section" style="padding-top: 30px;">
    <div class="container">
        <div class="price-grid">
            <div class="price-card">
                <span class="price-tag">Starter</span>
                <h3>For founders &amp; small teams</h3>
                <p class="desc">Everything you need to replace your spreadsheets and start selling like a grown-up.</p>
                <div class="price-cost">$19<small>/seat/month</small></div>
                <ul>
                    <li>Up to 5 user seats</li>
                    <li>Unlimited contacts &amp; deals</li>
                    <li>Two pipeline boards</li>
                    <li>Email &amp; calendar sync</li>
                    <li>30+ workflow recipes</li>
                    <li>Native iOS &amp; Android</li>
                    <li>Community support</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn--ghost">Start free trial</a>
            </div>

            <div class="price-card featured">
                <span class="price-tag">Most popular</span>
                <h3>Growth</h3>
                <p class="desc">For teams that have outgrown their CRM and want one that actually scales with them.</p>
                <div class="price-cost">$49<small>/seat/month</small></div>
                <ul>
                    <li>Unlimited seats</li>
                    <li>Unlimited pipeline boards</li>
                    <li>Full workflow studio (200+ recipes)</li>
                    <li>Unified conversations inbox</li>
                    <li>AI deal scoring &amp; daily briefings</li>
                    <li>Custom dashboards &amp; reports</li>
                    <li>Priority human support</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn--primary">Start free trial <span class="arrow">→</span></a>
            </div>

            <div class="price-card">
                <span class="price-tag">Enterprise</span>
                <h3>For multi-team revenue orgs</h3>
                <p class="desc">Security, governance, and dedicated services for teams running revenue at serious scale.</p>
                <div class="price-cost">Custom<small>annual</small></div>
                <ul>
                    <li>Everything in Growth</li>
                    <li>SSO, SAML &amp; SCIM provisioning</li>
                    <li>Custom roles &amp; granular permissions</li>
                    <li>Dedicated data residency (US / EU / AU)</li>
                    <li>Audit logs &amp; compliance exports</li>
                    <li>Solution architect &amp; CSM</li>
                    <li>99.99% SLA &amp; 24/7 support</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn--ghost">Talk to sales</a>
            </div>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow">What every plan includes</span>
            <h2>The baseline is generous on purpose.</h2>
            <p class="lead">No paywalls hiding the features you assumed were standard. These ship with every AutomateBolt plan, including the free trial.</p>
        </div>

        <div class="workflow">
            <div class="work-card"><h4>14-day free trial</h4><p>Full Growth-tier features. No credit card required, no auto-charge at the end.</p></div>
            <div class="work-card"><h4>White-glove import</h4><p>Our team imports your existing data from any CRM or spreadsheet, free, in the first week.</p></div>
            <div class="work-card"><h4>Open API &amp; webhooks</h4><p>Build, sync, and automate without paywalls. Same API our own product team uses.</p></div>
            <div class="work-card"><h4>SOC 2 &amp; GDPR</h4><p>Type II audited, encrypted in transit and at rest, with role-based access on every plan.</p></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--teal">Pricing FAQ</span>
            <h2>The honest answers, up front.</h2>
        </div>

        <div class="faq-grid">
            <details class="faq" open><summary>How long is the free trial?</summary><p>14 days of the full Growth plan with no credit card required. At the end of the trial your data stays — you simply choose a plan or downgrade to read-only.</p></details>
            <details class="faq"><summary>Are there usage limits or hidden charges?</summary><p>No. Unlimited contacts, deals, and emails on every paid plan. The only thing you pay for is active seats.</p></details>
            <details class="faq"><summary>Can I pay annually for a discount?</summary><p>Yes — annual billing comes with two months free. Enterprise customers can also align billing to their fiscal year.</p></details>
            <details class="faq"><summary>What happens to my data if I cancel?</summary><p>You can export everything in one click as CSV, JSON, or a backup archive. We delete your data on request within 30 days.</p></details>
            <details class="faq"><summary>Do you offer non-profit or startup pricing?</summary><p>Yes. Verified non-profits get 40% off, and YC / Techstars startups get six months of Growth free. Reach out and we'll get you set up.</p></details>
            <details class="faq"><summary>Do I get support on the Starter plan?</summary><p>Yes — community support and our full knowledge base. Growth adds priority chat with our support engineers, and Enterprise adds a dedicated CSM.</p></details>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-banner">
            <h2>Try AutomateBolt free for 14 days.</h2>
            <p>No credit card. Full feature access. Your team will know on day three whether it's the right fit.</p>
            <div class="cta-row cta-row--center">
                <a href="{{ route('contact') }}" class="btn btn--primary">Start free trial <span class="arrow">→</span></a>
                <a href="{{ route('contact') }}" class="btn btn--outline-light">Book a demo</a>
            </div>
        </div>
    </div>
</section>

@endsection
