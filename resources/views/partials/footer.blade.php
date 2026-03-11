<footer class="site-footer">
    <div class="container">
        <div class="row g-5">
            <!-- Brand & About -->
            <div class="col-lg-4 col-md-6 mb-4 mb-md-0 animate-fadeInUp">
                <a href="{{ route('home') }}" class="footer-brand text-decoration-none">
                    <i class="bi bi-cart3 brand-icon"></i>
                    <span>PureSoft</span>
                </a>
                <p class="footer-text mt-3">
                    Your premium destination for buying and selling quality products. We focus on visual excellence, security, and a seamless shopping experience for all our customers and sellers.
                </p>
                <div class="social-links mt-4">
                    <a href="#" class="social-link" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-link" title="Twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-link" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-link" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 mb-4 mb-md-0 animate-fadeInUp" style="animation-delay: 0.1s;">
                <h5 class="footer-heading">Quick Links</h5>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}"><i class="bi bi-chevron-right small"></i> Shop</a></li>
                    @auth
                        <li><a href="{{ route('cart') }}"><i class="bi bi-chevron-right small"></i> My Cart</a></li>
                        <li><a href="{{ route('my-orders') }}"><i class="bi bi-chevron-right small"></i> Order History</a></li>
                        <li><a href="{{ route('my-products') }}"><i class="bi bi-chevron-right small"></i> Seller Dashboard</a></li>
                    @else
                        <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right small"></i> Login</a></li>
                        <li><a href="{{ route('register') }}"><i class="bi bi-chevron-right small"></i> Register</a></li>
                    @endauth
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="col-lg-3 col-md-6 mb-4 mb-md-0 animate-fadeInUp" style="animation-delay: 0.2s;">
                <h5 class="footer-heading">Customer Service</h5>
                <ul class="footer-links">
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Help Center</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Track Your Order</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Return Policy</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Delivery Info</a></li>
                    <li><a href="#"><i class="bi bi-chevron-right small"></i> Privacy Policy</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6 animate-fadeInUp" style="animation-delay: 0.3s;">
                <h5 class="footer-heading">Contact Us</h5>
                <ul class="footer-links">
                    <li class="text-white-50 mb-3 d-flex gap-2">
                        <i class="bi bi-geo-alt text-primary mt-1"></i>
                        <span>123 Technology Park,<br>Cairo, Egypt.</span>
                    </li>
                    <li class="text-white-50 mb-3 d-flex gap-2">
                        <i class="bi bi-envelope text-primary mt-1"></i>
                        <span>support@puresoft.com</span>
                    </li>
                    <li class="text-white-50 d-flex gap-2">
                        <i class="bi bi-telephone text-primary mt-1"></i>
                        <span>+20 100 123 4567</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div>
                &copy; {{ date('Y') }} PureSoft E-commerce. Built with <i class="bi bi-heart-fill text-danger mx-1"></i> for visual excellence.
            </div>
            <div class="payment-icons">
                <i class="bi bi-credit-card-2-front" title="Credit Card"></i>
                <i class="bi bi-cash-stack" title="Cash on Delivery"></i>
                <i class="bi bi-phone-vibrate" title="Digital Wallets"></i>
                <i class="bi bi-paypal" title="PayPal"></i>
            </div>
        </div>
    </div>
</footer>
