@extends('layouts.app')

@section('title', 'Cookie Policy — AutomateBolt')
@section('description', 'How AutomateBolt uses cookies and similar technologies on automatebolt.com.')

@section('content')

<div class="legal-wrap">
    <span class="eyebrow">Legal</span>
    <h1>Cookie Policy</h1>
    <p class="updated">Last updated: 01 May 2026</p>

    <p>This Cookie Policy explains how AutomateBolt, Inc. ("AutomateBolt", "we") uses cookies and similar tracking technologies when you visit automatebolt.com or use our web application. It should be read alongside our <a href="{{ route('legal.privacy') }}">Privacy Policy</a>.</p>

    <h2>1. What is a cookie?</h2>
    <p>A cookie is a small text file stored in your browser by the websites you visit. Cookies let sites remember things like your sign-in state, language preference, or recently viewed pages between visits. Some cookies also help site owners understand how their site is being used.</p>

    <h2>2. The cookies we use</h2>
    <p>AutomateBolt uses four broad categories of cookies:</p>
    <h3>Strictly necessary</h3>
    <p>Required for the site to function. They sign you into your account, remember your workspace, and protect against common security attacks. These cannot be disabled.</p>
    <h3>Functional</h3>
    <p>Remember your preferences — language, time zone, theme — so the product feels personalized between sessions.</p>
    <h3>Analytics</h3>
    <p>Help us understand which pages are visited, which features are used, and where users get stuck. We use these in aggregate to make the product better. Where required, we ask for your consent before setting them.</p>
    <h3>Marketing</h3>
    <p>Used on our public website (not inside the product) to measure the effectiveness of campaigns and to show relevant ads on partner platforms. We only set these with your consent.</p>

    <h2>3. Third-party cookies</h2>
    <p>Some pages embed services from third parties — for example, a YouTube video on a blog post or a chat widget on the marketing site. Those third parties may set their own cookies, governed by their own policies.</p>

    <h2>4. Managing your cookie preferences</h2>
    <p>The first time you visit automatebolt.com from a region requiring consent, we present a banner letting you accept all cookies, reject non-essential cookies, or fine-tune each category. You can change your choice anytime via the "Cookie settings" link in our footer.</p>
    <p>Most browsers also let you block or delete cookies in their privacy settings. Blocking strictly necessary cookies may break parts of the AutomateBolt product.</p>

    <h2>5. Do-not-track signals</h2>
    <p>Different browsers handle "Do Not Track" signals differently and there is no consensus standard. AutomateBolt honors the Global Privacy Control signal where applicable, treating it as a request to opt out of marketing cookies.</p>

    <h2>6. Updates to this policy</h2>
    <p>We may update this Cookie Policy from time to time. The "Last updated" date above always reflects the current version. Material changes will be highlighted on our blog or via in-product notice.</p>

    <h2>7. Contact</h2>
    <p>Questions about cookies or your preferences? Email <a href="mailto:support@automatebolt.com">support@automatebolt.com</a>.</p>
</div>

@endsection
