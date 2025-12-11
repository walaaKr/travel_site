<?php
/**
 * Footer with Animated Content
 * Displays on scroll animation triggered by CSS sticky positioning
 * CSS animations are defined in style.css with @keyframes
 */
?>

<footer class="footer" role="contentinfo" aria-label="Site footer">
    <div class="footer-background">
        <!-- Animated food/travel image strip (parallax effect via CSS) -->
        <div class="footer-image-strip" aria-hidden="true"></div>
    </div>
    
    <div class="footer-content">
        <!-- Footer CTA Section -->
        <div class="footer-cta" role="region" aria-label="Call to action">
            <h2 class="footer-heading">Ready for Your Next Adventure?</h2>
            <p class="footer-subtext">Discover amazing travel packages and book your dream trip today.</p>
            <a href="/travel_site/pages/packages.php" class="btn btn-primary footer-cta-btn" aria-label="Explore all travel packages">
                Start Exploring
            </a>
        </div>
        
        <!-- Footer Links Section -->
        <div class="footer-links" role="navigation" aria-label="Footer navigation">
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul role="list">
                    <li><a href="/travel_site/index.php">Home</a></li>
                    <li><a href="/travel_site/pages/about.php">About Us</a></li>
                    <li><a href="/travel_site/pages/packages.php">Packages</a></li>
                    <li><a href="/travel_site/pages/map.php">Explore Map</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Support</h3>
                <ul role="list">
                    <li><a href="/travel_site/pages/contact.php">Contact Us</a></li>
                    <li><a href="/travel_site/pages/chatbot.php">Chat Bot</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Connect</h3>
                <ul role="list">
                    <li><a href="#" aria-label="Follow on Facebook">Facebook</a></li>
                    <li><a href="#" aria-label="Follow on Twitter">Twitter</a></li>
                    <li><a href="#" aria-label="Follow on Instagram">Instagram</a></li>
                    <li><a href="#" aria-label="Follow on LinkedIn">LinkedIn</a></li>
                </ul>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; 2025 Voyagely Travel Explorer. All rights reserved.</p>
            <p class="footer-credit">Built with ❤️ for travel enthusiasts</p>
        </div>
    </div>
</footer>

<!-- Closing body and html tags will be in the page that includes this -->
</body>
</html>