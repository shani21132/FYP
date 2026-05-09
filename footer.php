<style>
.footer {
    background-color: #f36c00;
    padding: 80px 0 30px;
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.footer-container {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 30px;
    margin-bottom: 60px;
}

/* Brand */
.footer-brand a {
    color: #ffffff;         
    text-decoration: none;   
    font-size: 26px;
    font-weight: 700;
    letter-spacing: 1px;
    transition: color 0.3s ease, opacity 0.3s ease;
}

.footer-brand a:hover {
    color: #ffe2cf;         
    opacity: 0.9;
}


/* Description */
.footer-description {
    font-size: 14px;
    line-height: 1.8;
    color: #fbe9dc;
    max-width: 300px;
}

/* Headings */
.footer-links h5 {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 18px;
    text-transform: uppercase;
}

/* Lists */
.footer-links ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 10px;
}

/* Links */
.footer-links a {
    font-size: 14px;
    color: #fde7d7;
    text-decoration: none;
    transition: all 0.3s ease;
}

.footer-links a:hover {
    color: #ffffff;
    padding-left: 5px;
}

/* Social Icons */
.social-links {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

.social-link {
    width: 38px;
    height: 38px;
    background-color: #ffffff;
    color: #f36c00;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    transition: 0.3s;
}

.social-link:hover {
    background-color: #222;
    color: #fff;
}

/* Footer Bottom */
.footer-bottom {
    margin-top: 60px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.3);
    text-align: center;
    font-size: 13px;
    color: #ffe2cf;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .footer-grid {
        grid-template-columns: repeat(4, 1fr);
    }
    .footer-grid > div:first-child {
        grid-column: span 4;
        margin-bottom: 30px;
    }
}

@media (max-width: 992px) {
    .footer-grid {
        grid-template-columns: repeat(3, 1fr);
    }
    .footer-grid > div:first-child {
        grid-column: span 3;
    }
}

@media (max-width: 768px) {
    .footer-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .footer-grid > div:first-child {
        grid-column: span 2;
    }
    .footer {
        padding: 60px 0 30px;
    }
}

@media (max-width: 576px) {
    .footer-grid {
        grid-template-columns: 1fr;
    }
    .footer-grid > div:first-child {
        grid-column: span 1;
    }
}
</style>

<!-- Footer -->
<footer class="footer" id="contact">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-column">
                <div class="footer-brand">
    <a href="index.php">LOCAL TRIPS</a>
</div>

                <p class="footer-description">Making travel planning effortless and memorable. Discover, plan, and share your adventures with the world.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com" class="social-link" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.twitter.com" class="social-link" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com" class="social-link" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h5>Company</h5>
                <ul>
                    <li><a href="about_Us.php">About Us</a></li>
                    
                    <li><a href="privacy_policy.php">Privacy Policy</a></li>
                    
                </ul>
            </div>
            
            <div class="footer-links">
                <h5>Help Center</h5>
                <ul>
                    
                    <li><a href="guidlines.php">Travel Guidelines & Emergency Assistance</a></li>
                    
                </ul>
            </div>
            
            <div class="footer-links">
                <h5>Features</h5>
                <ul>
                    <li><a href="foods.php">Foods</a></li>
                    <li><a href="hotels.php">Hotels</a></li>
                    <li><a href="transport.php">Transport</a></li>
                    <li><a href="shopping.php">Shopping</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h5>Places</h5>
                <ul>
                    <li><a href="adventure.php">Mountains and North areas to visit</a></li>
                    <li><a href="sea_desert.php">Sea side & Desert trips</a></li>
                    
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 LOCAL TRIPS. All rights reserved. | Designed by BC210400982 Qadeer Ajmal for Local Tours</p>
        </div>
    </div>
</footer>