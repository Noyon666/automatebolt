@extends('layouts.app')

@section('title', 'Refund Policy — AutomateBolt')
@section('description', 'How AutomateBolt handles refunds, credits, and cancellations for our subscription plans.')

@section('content')

<div class="legal-wrap">
    <span class="eyebrow">Legal</span>
    <h1>Refund Policy</h1>
    <p class="updated">Last updated: 01 May 2026</p>

    <p>We want every AutomateBolt customer to feel confident about subscribing. This Refund Policy explains when and how we issue refunds, credits, or cancellations for our subscription plans.</p>

    <h2>1. The free trial</h2>
    <p>Every new workspace can start with a 14-day free trial of the Growth plan with full functionality. No credit card is required to begin the trial, and your card is never charged automatically. You only pay once you actively choose a plan.</p>

    <h2>2. Monthly subscriptions</h2>
    <p>Monthly Starter and Growth subscriptions can be cancelled any time from your workspace billing settings. Cancellation takes effect at the end of the current monthly cycle, and the remainder of that cycle is not refunded — you simply retain access until the period ends.</p>

    <h2>3. Annual subscriptions — the 30-day promise</h2>
    <p>If you upgrade to an annual Starter or Growth plan and decide within the first 30 days that AutomateBolt isn't right for your team, write to <a href="mailto:support@automatebolt.com">support@automatebolt.com</a> from a workspace admin email and we will refund the unused portion of the annual fee, prorated to the day you contact us. After 30 days, annual subscriptions are non-refundable but can be cancelled to prevent renewal.</p>

    <h2>4. Enterprise agreements</h2>
    <p>Refunds, credits, and termination rights for Enterprise customers are governed by the signed order form and master services agreement, which take precedence over this policy. Most Enterprise agreements include service-credit remedies tied to uptime SLAs rather than cash refunds.</p>

    <h2>5. Overcharges &amp; billing errors</h2>
    <p>If you spot a charge that looks wrong — a duplicate, an incorrect seat count, or a charge after cancellation — contact us within 60 days at <a href="mailto:support@automatebolt.com">support@automatebolt.com</a>. We will investigate and, where the charge is found to be in error, refund the affected amount within ten business days.</p>

    <h2>6. Service interruptions</h2>
    <p>Where AutomateBolt fails to meet a contractual uptime SLA in a given month, eligible customers may request a service credit applied to the next invoice, as set out in the relevant order form.</p>

    <h2>7. How to request a refund</h2>
    <p>Email <a href="mailto:support@automatebolt.com">support@automatebolt.com</a> from a workspace admin address with:</p>
    <ul>
        <li>The workspace name or account ID.</li>
        <li>The invoice number or charge date in question.</li>
        <li>A short note on the reason for the request.</li>
    </ul>
    <p>We respond to refund requests within five business days. Approved refunds are returned to the original payment method within ten business days, depending on your bank's processing time.</p>

    <h2>8. Changes to this policy</h2>
    <p>We may update this Refund Policy from time to time. The "Last updated" date above always reflects the current version. Refund eligibility for existing subscriptions is governed by the policy in force at the time the subscription was purchased.</p>

    <h2>9. Contact</h2>
    <p>Questions or a specific situation we haven't covered? We'd rather hear from you than have you guess — reach out at <a href="mailto:support@automatebolt.com">support@automatebolt.com</a>.</p>
</div>

@endsection
