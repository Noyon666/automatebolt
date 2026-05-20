<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col footer-brand">
                <a href="{{ route('home') }}" class="brand">
                    <img src="{{ asset('images/brands/logo-light.png') }}" alt="AutomateBolt" class="brand-img">
                </a>
                <p>The unified revenue CRM that helps modern teams capture every lead, automate the busywork, and close more conversations into customers.</p>
                <form class="newsletter" onsubmit="event.preventDefault(); this.querySelector('input').value=''; this.querySelector('button').textContent='Subscribed';">
                    <input type="email" placeholder="Work email" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>

            <div class="footer-col">
                <h5>Platform</h5>
                <ul>
                    <li><a href="{{ route('platform') }}#pipeline">Sales Pipeline</a></li>
                    <li><a href="{{ route('platform') }}#automation">Workflow Automation</a></li>
                    <li><a href="{{ route('platform') }}#inbox">Conversations Inbox</a></li>
                    <li><a href="{{ route('platform') }}#analytics">Revenue Analytics</a></li>
                    <li><a href="{{ route('platform') }}#integrations">Integrations</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Solutions</h5>
                <ul>
                    <li><a href="{{ route('solutions') }}#saas">SaaS &amp; Tech</a></li>
                    <li><a href="{{ route('solutions') }}#realestate">Real Estate</a></li>
                    <li><a href="{{ route('solutions') }}#ecommerce">E-commerce</a></li>
                    <li><a href="{{ route('solutions') }}#agencies">Agencies</a></li>
                    <li><a href="{{ route('solutions') }}#finance">Financial Services</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Company</h5>
                <ul>
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('resources') }}">Resources</a></li>
                    <li><a href="{{ route('pricing') }}">Pricing</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('contact') }}">Careers</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h5>Legal</h5>
                <ul>
                    <li><a href="{{ route('legal.privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('legal.terms') }}">Terms of Service</a></li>
                    <li><a href="{{ route('legal.cookies') }}">Cookie Policy</a></li>
                    <li><a href="{{ route('legal.refund') }}">Refund Policy</a></li>
                </ul>
            </div>
        </div>

        <div class="foot-bar">
            <div>© {{ date('Y') }} AutomateBolt. Crafted for teams who hate spreadsheets.</div>
            <div class="foot-legal">
                <a href="{{ route('legal.privacy') }}">Privacy</a>
                <a href="{{ route('legal.terms') }}">Terms</a>
                <a href="{{ route('legal.cookies') }}">Cookies</a>
            </div>
        </div>
    </div>
</footer>
