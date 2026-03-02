<style>
    .site-footer {
    background-color: var(--footer-bg);
    color: var(--footer-text);
    padding: 80px 0 20px;
    font-family: 'Inter', sans-serif;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 40px;
    margin-bottom: 50px;
}

.footer-logo {
    color: var(--white);
    margin-bottom: 15px;
    font-size: 1.5rem;
}

.footer-column h4 {
    color: var(--white);
    margin-bottom: 20px;
    font-size: 1.1rem;
}

.footer-links {
    list-style: none;
    padding: 0;
}

.footer-links li {
    margin-bottom: 10px;
}

.footer-links a {
    color: var(--footer-text);
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: var(--accent);
}

/* Newsletter Input Style */
.newsletter {
    display: flex;
    gap: 5px;
}

.newsletter input {
    padding: 8px 12px;
    border-radius: 4px;
    border: 1px solid #334155;
    background: #1e293b;
    color: white;
    width: 100%;
}

.newsletter button {
    background: var(--accent);
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 600;
}

.footer-bottom {
    border-top: 1px solid #1e293b;
    padding-top: 20px;
    text-align: center;
    font-size: 0.85rem;
}
</style>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-column">
            <h3 class="footer-logo">Job Portal</h3>
            <p class="footer-desc">Connecting talent with opportunity. Your next career move starts here.</p>
        </div>

        <div class="footer-column">
            <h4>Company</h4>
            <ul class="footer-links">
                <li><a href="#">About Us</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>For Candidates</h4>
            <ul class="footer-links">
                <li><a href="#">Browse Jobs</a></li>
                <li><a href="#">Job Alerts</a></li>
                <li><a href="#">Career Advice</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Stay Updated</h4>
            <div class="newsletter">
                <input type="email" placeholder="Email address">
                <button type="submit">Join</button>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <p>&copy; {{ date('Y') }} Job Portal. All rights reserved.</p>
        </div>
    </div>
</footer>