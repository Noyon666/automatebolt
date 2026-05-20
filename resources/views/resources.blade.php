@extends('layouts.app')

@section('title', 'Resources — AutomateBolt CRM')
@section('description', 'Playbooks, guides, and operator notes from the AutomateBolt team. Built to help revenue teams ship a calmer CRM.')

@section('content')

<section class="page-head">
    <div class="container">
        <span class="eyebrow">Resources</span>
        <h1>Playbooks for revenue teams who like calm operations.</h1>
        <p class="lead">Field notes from our operators, case studies from our customers, and opinionated guides on building a CRM your team actually respects.</p>
    </div>
</section>

<section class="section" style="padding-top: 30px;">
    <div class="container">
        <div class="posts-grid">
            <article class="post-card">
                <div class="thumb"><img src="{{ asset('images/blog/post-1.jpg') }}" alt=""></div>
                <div class="body">
                    <span class="tag">Playbook</span>
                    <h3>The seven habits of CRMs that reps actually use.</h3>
                    <p>What separates the CRM your team logs into daily from the one they avoid until the Friday pipeline review. A practical checklist.</p>
                    <div class="meta"><span>11 min read</span><span>By Anika Velmurugan</span></div>
                </div>
            </article>

            <article class="post-card">
                <div class="thumb"><img src="{{ asset('images/blog/post-2.jpg') }}" alt=""></div>
                <div class="body">
                    <span class="tag">Case study</span>
                    <h3>How Lumen Fintech replaced three tools with one.</h3>
                    <p>Inside Lumen's migration off Salesforce + Outreach + Intercom — and the 38% pipeline lift they posted in their first quarter on AutomateBolt.</p>
                    <div class="meta"><span>9 min read</span><span>Customer story</span></div>
                </div>
            </article>

            <article class="post-card">
                <div class="thumb"><img src="{{ asset('images/blog/post-3.jpg') }}" alt=""></div>
                <div class="body">
                    <span class="tag">Operator notes</span>
                    <h3>Why your forecast keeps lying to you.</h3>
                    <p>The three structural reasons forecast accuracy stays stuck around 60% — and the operational fixes that close the gap without more meetings.</p>
                    <div class="meta"><span>7 min read</span><span>By Reema Okafor</span></div>
                </div>
            </article>

            <article class="post-card">
                <div class="thumb"><img src="{{ asset('images/blog/post-4.jpg') }}" alt=""></div>
                <div class="body">
                    <span class="tag">Automation</span>
                    <h3>Twelve workflow recipes worth turning on today.</h3>
                    <p>From silent-deal nudges to renewal alerts, these are the automations we see customers ship in week one — and never turn off.</p>
                    <div class="meta"><span>6 min read</span><span>Workflow library</span></div>
                </div>
            </article>

            <article class="post-card">
                <div class="thumb"><img src="{{ asset('images/blog/post-5.jpg') }}" alt=""></div>
                <div class="body">
                    <span class="tag">Analytics</span>
                    <h3>The four dashboards every B2B team should run.</h3>
                    <p>Strip the noise. These are the four views — pipeline coverage, stage conversion, rep activity, and forecast accuracy — that explain almost everything.</p>
                    <div class="meta"><span>8 min read</span><span>By Hugo Lindqvist</span></div>
                </div>
            </article>

            <article class="post-card">
                <div class="thumb"><img src="{{ asset('images/blog/post-6.jpg') }}" alt=""></div>
                <div class="body">
                    <span class="tag">Engineering</span>
                    <h3>How we ship updates without breaking your pipeline.</h3>
                    <p>The infrastructure pattern that lets AutomateBolt ship to production 80+ times a week without an "uh-oh" message in our customer Slack channels.</p>
                    <div class="meta"><span>10 min read</span><span>By Tomás Arenas</span></div>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <div class="section-head">
            <span class="eyebrow eyebrow--orange">Newsletter</span>
            <h2>One field-tested CRM idea, every other Tuesday.</h2>
            <p class="lead">Short, opinionated, and never about features. 18,000+ revenue operators read it. Unsubscribe in one click, anytime.</p>
        </div>
        <form class="newsletter" style="max-width: 480px; margin: 0 auto;" onsubmit="event.preventDefault(); this.querySelector('input').value=''; this.querySelector('button').textContent='Subscribed';">
            <input type="email" placeholder="Work email" required>
            <button type="submit">Subscribe</button>
        </form>
    </div>
</section>

@endsection
