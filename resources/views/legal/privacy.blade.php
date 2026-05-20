@extends('layouts.app')

@section('title', 'Privacy Policy — AutomateBolt')
@section('description', 'How AutomateBolt collects, stores, and protects the data you trust us with.')

@section('content')

<div class="legal-wrap">
    <span class="eyebrow">Legal</span>
    <h1>Privacy Policy</h1>
    <p class="updated">Last updated: 01 May 2026</p>

    <p>At AutomateBolt ("AutomateBolt", "we", "our", "us") we treat your data the way we'd want a vendor to treat ours — minimally collected, securely stored, and never sold. This Privacy Policy explains what information we gather when you visit automatebolt.com or use our products, why we gather it, and the choices you have.</p>

    <h2>1. Information we collect</h2>
    <p>We collect three categories of information:</p>
    <ul>
        <li><b>Account information</b> you give us directly — your name, work email, company, role, and password hash. This lets us sign you in and bill you correctly.</li>
        <li><b>Customer data</b> you choose to store inside AutomateBolt — contacts, deals, conversations, notes, attachments. You remain the controller of this data at all times.</li>
        <li><b>Diagnostic information</b> generated automatically — browser type, device, IP address, pages visited, and timestamps. We use this to keep the service fast and secure.</li>
    </ul>

    <h2>2. How we use your information</h2>
    <p>We use the information we collect to:</p>
    <ul>
        <li>Provide, maintain, and improve the AutomateBolt product.</li>
        <li>Process billing, send service updates, and respond to support requests.</li>
        <li>Detect, investigate, and prevent fraud, abuse, or security incidents.</li>
        <li>Comply with applicable legal and regulatory obligations.</li>
    </ul>
    <p>We do not sell your personal information. We do not use customer data stored inside AutomateBolt to train general-purpose AI models.</p>

    <h2>3. Sharing your information</h2>
    <p>We share information only with sub-processors who help us run the service — for example, our cloud hosting provider, our payment processor, and our customer support tooling. Every sub-processor is contractually bound to AutomateBolt's security and confidentiality standards.</p>
    <p>A current list of sub-processors is available on request from <a href="mailto:support@automatebolt.com">support@automatebolt.com</a>.</p>

    <h2>4. How long we keep data</h2>
    <p>While your AutomateBolt account is active we retain your data so the product works. When you delete your account, we delete or anonymize personal data within 30 days, except where applicable law requires longer retention (for example, billing records for tax purposes).</p>

    <h2>5. Your privacy rights</h2>
    <p>Depending on where you live, you may have the right to:</p>
    <ul>
        <li>Access, correct, or download the personal data we hold about you.</li>
        <li>Ask us to delete or restrict our processing of that data.</li>
        <li>Object to certain uses of your data, including direct marketing.</li>
        <li>Lodge a complaint with your local data protection authority.</li>
    </ul>
    <p>To exercise any of these rights, email <a href="mailto:support@automatebolt.com">support@automatebolt.com</a> from the address associated with your account. We typically respond within 14 days.</p>

    <h2>6. International data transfers</h2>
    <p>AutomateBolt operates from data centers in the United States, the European Union, and Australia. Customers on Enterprise plans can choose the residency region for their workspace. Where data is transferred internationally, we rely on EU Standard Contractual Clauses and equivalent safeguards.</p>

    <h2>7. Security</h2>
    <p>We protect your data with encryption in transit (TLS 1.3) and at rest (AES-256), least-privilege access controls, audited logging, and continuous security testing. AutomateBolt holds SOC 2 Type II certification and undergoes annual penetration testing by an independent firm.</p>

    <h2>8. Children's privacy</h2>
    <p>AutomateBolt is not intended for children under 16, and we do not knowingly collect personal data from anyone under that age. If you believe a child has shared data with us, please contact us so we can remove it.</p>

    <h2>9. Changes to this policy</h2>
    <p>We will post any updates to this policy on this page and, where the change is material, notify you by email. The "Last updated" date above always reflects the current version.</p>

    <h2>10. Contact us</h2>
    <p>Questions about this Privacy Policy or our practices? Reach our Data Protection team at <a href="mailto:support@automatebolt.com">support@automatebolt.com</a> or write to AutomateBolt, 340 Bryant Street, Floor 4, San Francisco, CA 94107, USA.</p>
</div>

@endsection
