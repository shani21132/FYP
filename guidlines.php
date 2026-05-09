<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Travel Guidelines & Emergency Assistance | Local Trip Organizer</title>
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

        .section{
            background:white;
            padding:35px;
            border-radius:var(--radius);
            box-shadow:var(--shadow);
            margin-bottom:30px;
        }

        .section-header{
            display:flex;
            align-items:center;
            gap:15px;
            margin-bottom:15px;
        }

        .section-header i{
            font-size:2rem;
            color:var(--primary);
        }

        .section-header h2{
            color:var(--primary);
            font-size:1.8rem;
        }

        .section p{
            color:#555;
            font-size:1.05rem;
            margin-bottom:10px;
        }

        .section ul{
            margin-left:20px;
        }

        .section li{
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
        }

        .emergency-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
            gap:20px;
            margin-top:20px;
        }

        .emergency-card{
            background:var(--light);
            padding:25px;
            border-radius:var(--radius);
            text-align:center;
            box-shadow:var(--shadow);
        }

        .emergency-card i{
            font-size:2.5rem;
            color:var(--primary);
            margin-bottom:10px;
        }

        .emergency-card h4{
            margin-bottom:5px;
            color:var(--dark);
        }

        .emergency-card span{
            font-weight:bold;
            color:#333;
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
    <h1>Travel Guidelines</h1>
    <p>Stay Safe & Informed While Traveling Across Pakistan</p>
</section>

<div class="container">

    <!-- INTRO -->
    <div class="section">
        <p>
            Traveling across Pakistan offers breathtaking landscapes, cultural diversity, 
            and unforgettable experiences. To ensure a safe and enjoyable journey, 
            <strong>Local Trip Organizer</strong> provides essential travel guidelines 
            and emergency assistance information tailored specifically for travelers within Pakistan.
        </p>
    </div>

    <!-- IMAGE -->
    <div class="image-box">
        <img src="https://images.unsplash.com/photo-1548013146-72479768bada" alt="Travel Pakistan">
    </div>

    <!-- GENERAL GUIDELINES -->
    <div class="section">
        <div class="section-header">
            <i class="fas fa-map-marked-alt"></i>
            <h2>General Travel Guidelines</h2>
        </div>
        <ul>
            <li>Always carry a valid CNIC or identification during travel.</li>
            <li>Inform family or friends about your travel plans and destinations.</li>
            <li>Follow local laws, cultural norms, and regional traditions.</li>
            <li>Check weather conditions before traveling to northern or desert areas.</li>
            <li>Use reliable transport services and avoid traveling at night in unfamiliar regions.</li>
        </ul>
    </div>

    <!-- HEALTH & SAFETY -->
    <div class="section">
        <div class="section-header">
            <i class="fas fa-first-aid"></i>
            <h2>Health & Safety Precautions</h2>
        </div>
        <ul>
            <li>Carry basic medicines and a personal first-aid kit.</li>
            <li>Drink clean or bottled water, especially in remote areas.</li>
            <li>Wear appropriate clothing for climate and terrain.</li>
            <li>In mountainous regions, avoid risky paths and follow local guides.</li>
        </ul>
    </div>

    <!-- IMAGE -->
    <div class="image-box">
        <img src="https://images.unsplash.com/photo-1601758125946-6ec2ef64daf8" alt="Emergency Support">
    </div>

    <!-- EMERGENCY ASSISTANCE -->
    <div class="section">
        <div class="section-header">
            <i class="fas fa-phone-volume"></i>
            <h2>Emergency Assistance (Pakistan)</h2>
        </div>

        <div class="emergency-grid">
            <div class="emergency-card">
                <i class="fas fa-police-car"></i>
                <h4>Police</h4>
                <span>15</span>
            </div>

            <div class="emergency-card">
                <i class="fas fa-ambulance"></i>
                <h4>Ambulance / Rescue</h4>
                <span>1122</span>
            </div>

            <div class="emergency-card">
                <i class="fas fa-fire-extinguisher"></i>
                <h4>Fire Brigade</h4>
                <span>16</span>
            </div>

            <div class="emergency-card">
                <i class="fas fa-hospital"></i>
                <h4>Nearest Hospital</h4>
                <span>Local Emergency Desk</span>
            </div>
        </div>
    </div>

    <!-- PLATFORM SUPPORT -->
    <div class="section">
        <div class="section-header">
            <i class="fas fa-headset"></i>
            <h2>Platform Support</h2>
        </div>
        <p>
            In case of issues related to trip planning, itinerary management, or system usage,
            users can contact the Local Trip Organizer support team through the platform’s 
            official contact channels.
        </p>
    </div>

</div>

<?php include_once 'footer.php'; ?>

</body>
</html>
