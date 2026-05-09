<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Privacy Policy | Local Trip Organizer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root{
            --primary:#f39c12;
            --dark:#1f2937;
            --light:#f9fafb;
            --shadow:0 10px 25px rgba(0,0,0,0.12);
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
            line-height:1.8;
        }

        /* HERO */
        .hero{
            background:linear-gradient(rgba(0,0,0,0.65),rgba(0,0,0,0.65)),
            url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee');
            background-size:cover;
            background-position:center;
            color:white;
            text-align:center;
            padding:90px 20px;
            border-radius:0 0 var(--radius) var(--radius);
        }

        .hero h1{
            font-size:3rem;
            margin-bottom:10px;
        }

        .hero p{
            font-size:1.2rem;
            opacity:0.9;
        }

        .container{
            max-width:1100px;
            margin:auto;
            padding:40px 20px;
        }

        .policy-section{
            background:white;
            padding:35px;
            border-radius:var(--radius);
            box-shadow:var(--shadow);
            margin-bottom:30px;
        }

        .policy-header{
            display:flex;
            align-items:center;
            gap:15px;
            margin-bottom:15px;
        }

        .policy-header i{
            font-size:2rem;
            color:var(--primary);
        }

        .policy-header h2{
            color:var(--primary);
            font-size:1.7rem;
        }

        .policy-section p{
            color:#555;
            font-size:1.05rem;
            margin-bottom:10px;
        }

        .policy-section ul{
            margin-left:20px;
        }

        .policy-section li{
            margin-bottom:8px;
            color:#555;
        }

        .image-box{
            margin:25px 0;
            border-radius:var(--radius);
            overflow:hidden;
        }

        .image-box img{
            width:100%;
            height:280px;
            object-fit:cover;
            display:block;
        }

        .contact-box{
            background:var(--light);
            padding:25px;
            border-radius:var(--radius);
            text-align:center;
        }

        .contact-box i{
            font-size:2.2rem;
            color:var(--primary);
            margin-bottom:10px;
        }

        .contact-box a{
            color:var(--primary);
            text-decoration:none;
            font-weight:600;
        }

        .contact-box a:hover{
            text-decoration:underline;
        }

        @media(max-width:768px){
            .hero h1{
                font-size:2.2rem;
            }
            .image-box img{
                height:200px;
            }
        }
    </style>
</head>
<body>

<!-- HERO -->
<section class="hero">
    <h1>Privacy Policy</h1>
    <p>Your trust matters. Learn how we protect your information.</p>
</section>

<div class="container">

    <!-- INTRO -->
    <div class="policy-section">
        <p>
            At <strong>Local Trip Organizer</strong>, your privacy is a top priority. 
            This Privacy Policy explains how we collect, use, store, and protect your personal information 
            while you use our platform for planning and managing trips.
        </p>
    </div>

    <!-- IMAGE -->
    <div class="image-box">
        <img src="https://images.unsplash.com/photo-1526772662000-3f88f10405ff" alt="Travel Planning">
    </div>

    <!-- INFORMATION COLLECTION -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-database"></i>
            <h2>Information We Collect</h2>
        </div>
        <ul>
            <li><strong>Personal Details:</strong> Name, email address, phone number, and login credentials.</li>
            <li><strong>Trip Data:</strong> Destinations, itineraries, budgets, and preferences created by users.</li>
            <li><strong>System Information:</strong> Device type, browser details, and activity logs for system improvement.</li>
        </ul>
    </div>

    <!-- USAGE -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-cogs"></i>
            <h2>How We Use Your Information</h2>
        </div>
        <ul>
            <li>To provide personalized trip planning and itinerary management.</li>
            <li>To improve platform performance, security, and user experience.</li>
            <li>To communicate important updates related to your account or trips.</li>
        </ul>
    </div>

    <!-- IMAGE -->
    <div class="image-box">
        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7" alt="Secure Data">
    </div>

    <!-- DATA SHARING -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-shield-alt"></i>
            <h2>Data Protection & Sharing</h2>
        </div>
        <p>
            We do not sell or misuse your personal information. Data may only be shared when required 
            to operate system features, comply with legal obligations, or protect platform integrity.
        </p>
    </div>

    <!-- USER RIGHTS -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-user-lock"></i>
            <h2>Your Rights</h2>
        </div>
        <ul>
            <li>Access and review your personal information.</li>
            <li>Request updates or corrections.</li>
            <li>Request account deletion and data removal.</li>
        </ul>
    </div>

    <!-- CHILDREN -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-child"></i>
            <h2>Children’s Privacy</h2>
        </div>
        <p>
            Local Trip Organizer is intended for general users and does not knowingly collect 
            information from children under the age of 13.
        </p>
    </div>

    <!-- CONTACT -->
    <div class="policy-section contact-box">
        <i class="fas fa-envelope"></i>
        <h2>Contact Us</h2>
        <p>
            If you have any questions regarding this Privacy Policy, feel free to contact us at:
        </p>
        <p>
            <a href="about_Us.php">Click Here</a>
        </p>
    </div>

</div>

<?php include_once 'footer.php'; ?>

</body>
</html>
