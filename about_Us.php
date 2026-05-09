<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Local Trip Organizer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root{
            --primary:#f39c12; /* orange theme */
            --dark:#1f2937;
            --light:#f9fafb;
            --shadow:0 8px 20px rgba(0,0,0,0.1);
            --radius:14px;
        }

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            background:#eef4fb;
            color:#333;
            line-height:1.7;
        }

        .container{
            max-width:1200px;
            margin:auto;
            padding:40px 20px;
        }

        /* HERO */
        .hero{
            background:linear-gradient(rgba(0,0,0,0.65),rgba(0,0,0,0.65)),
            url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
            background-size:cover;
            background-position:center;
            color:white;
            text-align:center;
            padding:90px 20px;
            border-radius:0 0 var(--radius) var(--radius);
        }

        .hero h1{
            font-size:3rem;
            margin-bottom:15px;
        }

        .hero p{
            font-size:1.2rem;
            opacity:0.9;
        }

        /* SECTION */
        .section{
            background:white;
            border-radius:var(--radius);
            box-shadow:var(--shadow);
            padding:40px;
            margin-top:40px;
        }

        .section h2{
            color:var(--primary);
            margin-bottom:20px;
            font-size:2rem;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .section p{
            font-size:1.05rem;
            color:#555;
        }

        /* ABOUT GRID */
        .about-grid{
            display:grid;
            grid-template-columns:2fr 1fr;
            gap:40px;
            align-items:center;
        }

        .profile-box{
            background:var(--light);
            border-radius:var(--radius);
            padding:30px;
            text-align:center;
        }

        .profile-box i{
            font-size:4rem;
            color:var(--primary);
            margin-bottom:15px;
        }

        .profile-box h3{
            font-size:1.4rem;
            margin-bottom:5px;
        }

        .profile-box span{
            color:#666;
            font-size:0.95rem;
        }

        /* SERVICES */
        .services-list{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:25px;
            margin-top:20px;
        }

        .service-item{
            display:flex;
            align-items:flex-start;
            gap:20px;
            background:var(--light);
            padding:20px 25px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition:0.3s;
        }

        .service-item:hover{
            transform: translateY(-5px);
        }

        .service-item i{
            font-size:2rem;
            color: var(--primary);
            flex-shrink:0;
        }

        .service-item h4{
            margin-bottom:8px;
            font-size:1.2rem;
            color: var(--dark);
        }

        .service-item p{
            font-size:0.95rem;
            color:#555;
            line-height:1.5;
        }

        /* CONTACT */
        .contact-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:30px;
        }

        .contact-item{
            display:flex;
            align-items:center;
            gap:15px;
            background:var(--light);
            padding:20px;
            border-radius:var(--radius);
            box-shadow:var(--shadow);
        }

        .contact-item i{
            font-size:1.8rem;
            color:var(--primary);
        }

        /* SOCIAL ICONS */
        .social-icons {
            display: flex;
            gap: 20px;
            margin-top: 15px;
        }

        .social-icons a {
            font-size: 1.8rem;
            color: var(--primary);       /* Icon color = orange */
            background: white;           /* Background = white */
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: transform 0.3s, background 0.3s, color 0.3s;
            text-decoration: none;
        }

        /* Hover effect */
        .social-icons a:hover i {
            color: white;                /* Icon turns white */
        }

        .social-icons a:hover {
            background: var(--primary);  /* Background turns orange */
            transform: scale(1.15);      /* Slightly enlarge the circle */
        }

        @media(max-width:768px){
            .about-grid,
            .contact-grid{
                grid-template-columns:1fr;
            }
            .hero h1{
                font-size:2.3rem;
            }
        }
    </style>
</head>

<body>

<!-- HERO -->
<section class="hero">
    <h1>About Us</h1>
    <p>Local Trip Organizer – Plan Smart, Travel Better</p>
</section>

<div class="container">

    <!-- ABOUT -->
    <div class="section">
        <h2><i class="fas fa-user"></i> About Me</h2>

        <div class="about-grid">
            <div>
                <p>
                    My name is <strong>Qadeer Ajmal</strong>. I am currently studying 
                    <strong>BS Software Engineering</strong> and I am a student of the 
                    <strong>final semester</strong> at the 
                    <strong>Virtual University of Pakistan (Federal Government University)</strong>.
                </p>
                <br>
                <p>
                    I am working on my <strong>Final Year Project</strong> titled 
                    <strong>“Local Trip Organizer”</strong>. This project helps users 
                    explore destinations, plan trips, and create customized travel plans 
                    efficiently.
                </p>
            </div>

            <div class="profile-box">
                <i class="fas fa-graduation-cap"></i>
                <h3>Qadeer Ajmal</h3>
                <span>BS Software Engineering<br>Final Semester</span>
            </div>
        </div>
    </div>

   <!-- SERVICES -->
<div class="section">
    <h2><i class="fas fa-cogs"></i> Our Services</h2>

    <div class="services-list">
        <div class="service-item">
            <i class="fas fa-route"></i>
            <div>
                <h4>Personalized Itineraries</h4>
                <p>Get custom travel plans tailored to your preferences, budget, and interests. Every journey is unique to you.</p>
            </div>
        </div>

        <div class="service-item">
            <i class="fas fa-lightbulb"></i>
            <div>
                <h4>Smart Recommendations</h4>
                <p>Discover hidden gems and popular spots with AI-powered location recommendations based on your travel style.</p>
            </div>
        </div>

        <div class="service-item">
            <i class="fas fa-users"></i>
            <div>
                <h4>Group Planning</h4>
                <p>Plan trips with friends and family seamlessly. Share itineraries, split expenses, and create memories together.</p>
            </div>
        </div>

        <div class="service-item">
            <i class="fas fa-wallet"></i>
            <div>
                <h4>Budget Tracking</h4>
                <p>Keep track of your expenses and stay within budget with our intuitive expense management tools.</p>
            </div>
        </div>

        <div class="service-item">
            <i class="fas fa-mobile-alt"></i>
            <div>
                <h4>Mobile Friendly</h4>
                <p>Access your travel plans anywhere, anytime with our responsive design that works perfectly on all devices.</p>
            </div>
        </div>

        <div class="service-item">
            <i class="fas fa-shield-alt"></i>
            <div>
                <h4>Secure & Reliable</h4>
                <p>Your data is protected with enterprise-grade security. Travel with peace of mind knowing your information is safe.</p>
            </div>
        </div>
    </div>
</div>

    <!-- CONTACT -->
    <div class="section">
        <h2><i class="fas fa-phone"></i> Contact Us</h2>

        <div class="contact-grid">
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <div>
                    <strong>Phone Numbers</strong><br>
                    0313-184900<br>
                    0321-5239442
                </div>
            </div>

            <div class="contact-item">
                <i class="fas fa-share-alt"></i>
                <div>
                    <strong>Connect with Us</strong>
                    <div class="social-icons">
                        <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.whatsapp.com" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include_once 'footer.php'; ?>

</body>
</html>
