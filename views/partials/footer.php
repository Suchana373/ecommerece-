    <footer class="simple-footer">
        <div class="footer-content">
            <div>
                <h3>ShopName</h3>
                <p>Your one-stop shop for great products.</p>
            </div>
            <div>
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="/home">Home</a></li>
                    <li><a href="/about">About</a></li>
                    <li><a href="/blog">Blog</a></li>
                    <li><a href="/product">Product</a></li>
                </ul>
            </div>
            <div>
                <h3>Contact</h3>
                <p>Get in touch with us.</p>
            </div>
        </div>

        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> ShopName. All rights reserved.</p>
        </div>
    </footer>
    <script>
        (function() {
            var toggle = document.querySelector('.nav-toggle');
            var menu = document.getElementById('mobileMenu');
            if (toggle && menu) {
                toggle.addEventListener('click', function() {
                    var open = menu.classList.toggle('active');
                    toggle.setAttribute('aria-expanded', open);
                    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
                    toggle.querySelector('i').className = open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
                });
            }
        })();
    </script>
</body>
</html>
