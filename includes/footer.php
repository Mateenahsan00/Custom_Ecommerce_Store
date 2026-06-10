<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col footer-about">
                <a href="index.php">
                    <img src="assets/images/logo.png" alt="3M STORE" class="footer-logo" style="filter: brightness(0) invert(1); margin-bottom: 25px;">
                </a>
                <p>Premium electronics and lifestyle store curated for the modern enthusiast. We focus on quality, innovation, and exceptional design.</p>
                <div class="social-links">
                    <a href="https://facebook.com" class="social-icon" title="Facebook" target="_blank">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                    <a href="https://instagram.com" class="social-icon" title="Instagram" target="_blank">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                    <a href="https://twitter.com" class="social-icon" title="Twitter" target="_blank">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                    </a>
                    <a href="https://pinterest.com" class="social-icon" title="Pinterest" target="_blank">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="14.31" y1="8" x2="20.05" y2="17.94"></line><line x1="9.69" y1="8" x2="21.17" y2="8"></line><line x1="7.38" y1="12" x2="13.12" y2="2.06"></line><line x1="9.69" y1="16" x2="3.95" y2="6.06"></line><line x1="14.31" y1="16" x2="2.83" y2="16"></line><line x1="16.62" y1="12" x2="10.88" y2="21.94"></line></svg>
                    </a>
                    <a href="https://tiktok.com" class="social-icon" title="TikTok" target="_blank">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path></svg>
                    </a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Customer Service</h4>
                <ul class="footer-links">
                    <li><a href="faq.php">FAQ</a></li>
                    <li><a href="returns.php">Return Policy</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Legal</h4>
                <ul class="footer-links">
                    <li><a href="terms.php">Terms & Conditions</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="refund.php">Refund Policy</a></li>
                </ul>
            </div>

            <div class="footer-col newsletter-box">
                <h4>Newsletter</h4>
                <p>Subscribe to receive updates, access to exclusive deals, and more.</p>
                <form id="subscribeForm" class="subscribe-form">
                    <input type="email" name="email" id="subEmail" placeholder="Your email address" required>
                    <button type="submit" class="btn" id="subBtn">Join</button>
                </form>
                <div id="subMessage" style="margin-top: 15px; font-size: 13px; display: none;"></div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-copy">
                &copy; <?php echo date('Y'); ?> 3M STORE. All rights reserved.
            </div>
            <div class="footer-legal">
                <a href="terms.php">Terms & Conditions</a>
                <a href="privacy.php">Privacy Policy</a>
                <a href="refund.php">Refund Policy</a>
                <a href="faq.php">FAQ</a>
            </div>
        </div>
    </div>
</footer>

<div id="toastContainer" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;"></div>

<script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
