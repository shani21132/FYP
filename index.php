<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> LOCAL TRIPS - Discover Your Next Adventure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --ocean-blue: #1E90FF;
            --sunset-coral: #FF6B6B;
            --light-blue: #90e0ef;
            --white: #ffffff;
            --light-gray: #f8f9fa;
            --dark-gray: #333333;
            --accent-color: #48cae4;
            --navy-blue: #0a192f;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
            color: var(--white);
            min-height: 100vh;
            background: linear-gradient(-45deg, var(--ocean-blue), var(--sunset-coral), var(--ocean-blue), var(--sunset-coral));
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            margin: 0;
            padding: 0;
            position: relative;
        }

        /* Floating background shapes */
        body:before, body:after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            filter: blur(50px);
            z-index: -1;
            animation: float 15s infinite ease-in-out;
        }

        body:before {
            top: 20%;
            left: 10%;
            background: rgba(30, 144, 255, 0.2);
        }

        body:after {
            bottom: 20%;
            right: 10%;
            background: rgba(255, 107, 107, 0.2);
            animation-delay: 5s;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
            100% {
                transform: translateY(0px);
            }
        }

        /* Navbar */
        .navbar {
            padding: 20px 0;
            transition: all 0.5s ease;
            background: rgba(10, 25, 47, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--white) !important;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 12px;
            position: relative;
            color: var(--white) !important;
            transition: all 0.3s ease;
        }

        .nav-link:after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            background: var(--sunset-coral);
            bottom: -2px;
            left: 0;
            transition: width 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .nav-link:hover:after,
        .nav-link.active:after {
            width: 100%;
        }

        /* Hero Carousel Section */
        .hero-carousel {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }

        #heroCarousel {
            height: 100%;
        }

        .carousel-inner {
            height: 100%;
        }

        .carousel-item {
            height: 100%;
            position: relative;
        }

        .carousel-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            filter: brightness(0.7);
        }

        .carousel-caption {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            width: 100%;
            padding: 0 20px;
        }

        .carousel-caption h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            animation: fadeInUp 1s ease;
        }

        .carousel-caption p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            animation: fadeInUp 1s ease 0.3s both;
        }

        .carousel-caption .btn {
            animation: fadeInUp 1s ease 0.6s both;
            padding: 15px 30px;
            font-size: 1.2rem;
            border-radius: 50px;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            border: none;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }

        .carousel-indicators button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 0 8px;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            padding: 100px 0 50px;
        }

        .hero-content {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, var(--white), var(--light-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInUp 1s ease;
        }

        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.8);
            animation: fadeInUp 1s ease 0.2s both;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 4px 20px rgba(30, 144, 255, 0.4);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-primary:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, var(--sunset-coral), var(--ocean-blue));
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: -1;
        }

        .btn-primary:hover {
            color: white;
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.5);
        }

        .btn-primary:hover:before {
            opacity: 1;
        }

        .btn-outline-light {
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: transparent;
        }

        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--white);
            transform: translateY(-2px);
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            position: relative;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            background: linear-gradient(45deg, var(--white), var(--light-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .feature-card:before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s ease;
            opacity: 0;
        }

        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
        }

        .feature-card:hover:before {
            opacity: 1;
            animation: shine 1.5s;
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: var(--sunset-coral);
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(10deg);
            color: var(--ocean-blue);
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--white);
        }

        .feature-description {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
        }

        /* Destinations Section */
        .destinations {
            padding: 100px 0;
            background: rgba(10, 25, 47, 0.3);
        }

        .destination-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.5s ease;
            position: relative;
        }

        .destination-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .destination-image {
            height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .destination-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent, rgba(10, 25, 47, 0.9));
            display: flex;
            align-items: flex-end;
            padding: 20px;
        }

        .destination-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--white);
            margin-bottom: 5px;
        }

        .destination-location {
            color: var(--accent-color);
            font-size: 0.9rem;
        }

        .destination-content {
            padding: 20px;
        }

        .destination-description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .destination-price {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--sunset-coral);
        }

        /* Trip Categories Marquee Section */
        .trip-categories {
            padding: 100px 0;
            background: rgba(10, 25, 47, 0.4);
            position: relative;
            overflow: hidden;
        }

        .section-subtitle {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 3rem auto;
            text-align: center;
        }

        /* Marquee Container */
        .marquee-container {
            position: relative;
            width: 100%;
            overflow: hidden;
            padding: 40px 0;
        }

        .marquee-track {
            display: flex;
            gap: 30px;
            transition: transform 0.8s cubic-bezier(0.165, 0.84, 0.44, 1);
            cursor: grab;
        }

        .marquee-track:active {
            cursor: grabbing;
        }

        /* Professional Trip Cards with Minimal Hover Info */
        .category-card {
            flex: 0 0 320px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.15);
            transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            height: 400px;
            cursor: pointer;
        }

        .category-card::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral), var(--ocean-blue));
            border-radius: 22px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .category-card:hover {
            transform: translateY(-15px) scale(1.05);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .category-card:hover::before {
            opacity: 1;
            animation: rotate 3s linear infinite;
        }

        .category-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            transition: all 0.6s ease;
            z-index: 1;
        }

        /* Transparent Bottom Overlay on Hover */
        .category-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(to top, rgba(10, 25, 47, 0.95), transparent);
            padding: 30px 25px 25px 25px;
            transform: translateY(100%);
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
            z-index: 2;
        }

        .category-card:hover .category-overlay {
            transform: translateY(0);
        }

        .category-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .category-description {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .category-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .category-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--sunset-coral);
        }

        .category-rating {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #FFD700;
            font-size: 0.9rem;
        }

        /* Navigation Controls */
        .marquee-controls {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin-top: 30px;
        }

        .marquee-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: white;
            font-size: 1.3rem;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .marquee-btn:hover {
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(30, 144, 255, 0.4);
            border-color: transparent;
        }

        .marquee-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .marquee-btn:disabled:hover {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: none;
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* Animations */
        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        /* Stats Section */
        .stats {
            padding: 80px 0;
            text-align: center;
        }

        .stat-item {
            padding: 30px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(45deg, var(--ocean-blue), var(--sunset-coral));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* CTA Section */
        .cta {
            padding: 100px 0;
            text-align: center;
            background: rgba(10, 25, 47, 0.3);
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            background: linear-gradient(45deg, var(--white), var(--light-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cta-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.8);
        }

        /* Footer */
        .footer {
            background: rgba(10, 25, 47, 0.95);
            padding: 60px 0 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-brand {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--white);
        }

        .footer-description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .footer-links h5 {
            color: var(--white);
            margin-bottom: 20px;
            font-weight: 600;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--accent-color);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--ocean-blue);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            margin-top: 40px;
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shine {
            0% {
                left: -100%;
            }
            20% {
                left: 100%;
            }
            100% {
                left: 100%;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .carousel-caption h1 {
                font-size: 2.5rem;
            }
            
            .carousel-caption p {
                font-size: 1.2rem;
            }
            
            .carousel-caption .btn {
                padding: 12px 25px;
                font-size: 1rem;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .feature-card {
                padding: 30px 20px;
            }

            .category-card {
                flex: 0 0 280px;
                height: 350px;
            }

            .category-overlay {
                padding: 25px 20px 20px 20px;
            }

            .category-title {
                font-size: 1.3rem;
            }

            .category-description {
                font-size: 0.85rem;
            }
        }

        @media (max-width: 576px) {
            .carousel-caption h1 {
                font-size: 2rem;
            }
            
            .carousel-caption p {
                font-size: 1rem;
            }
            
            .hero-carousel {
                height: 70vh;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .btn-primary,
            .btn-outline-light {
                padding: 10px 20px;
                font-size: 0.9rem;
            }

            .category-card {
                flex: 0 0 250px;
                height: 320px;
            }

            .category-overlay {
                padding: 20px 15px 15px 15px;
            }

            .category-title {
                font-size: 1.2rem;
            }

            .category-description {
                font-size: 0.8rem;
            }

            .marquee-btn {
                width: 50px;
                height: 50px;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"> LOCAL TRIPS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#destinations">Destinations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#trip-categories">Trip Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Carousel Section -->
    <section class="hero-carousel" id="home">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
            </div>
            
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="carousel-image" style="background-image: url('uploads/download.jpg');"></div>
                    <div class="carousel-caption">
                        <h1>Discover Beautiful Landscapes</h1>
                        <p>Explore the world's most breathtaking natural wonders</p>
                        <!-- <a href="register.php" class="btn btn-primary btn-lg">Start Your Journey</a> -->
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="carousel-image" style="background-image: url('uploads/nz.jpg');"></div>
                    <div class="carousel-caption">
                        <h1>Urban Adventures</h1>
                        <p>Experience vibrant cities and cultural hotspots</p>
                        <!-- <a href="user_locations.php" class="btn btn-primary btn-lg">Explore Cities</a> -->
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="carousel-item">
                    <div class="carousel-image" style="background-image: url('uploads/saif.jpg');"></div>
                    <div class="carousel-caption">
                        <h1>Beach Paradise</h1>
                        <p>Relax on pristine beaches with crystal clear waters</p>
                        <!-- <a href="create_trip.php" class="btn btn-primary btn-lg">Plan Your Trip</a> -->
                    </div>
                </div>
                
                <!-- Slide 4 -->
                <div class="carousel-item">
                    <div class="carousel-image" style="background-image: url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
                    <div class="carousel-caption">
                        <h1>Mountain Escapes</h1>
                        <p>Challenge yourself with epic mountain adventures</p>
                        <!-- <a href="user_trips.php" class="btn btn-primary btn-lg">View Trips</a> -->
                    </div>
                </div>
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title">Why Choose  LOCAL TRIPS?</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-route"></i>
                        </div>
                        <h3 class="feature-title">Personalized Itineraries</h3>
                        <p class="feature-description">Get custom travel plans tailored to your preferences, budget, and interests. Every journey is unique to you.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <h3 class="feature-title">Smart Recommendations</h3>
                        <p class="feature-description">Discover hidden gems and popular spots with our AI-powered location recommendations based on your travel style.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="feature-title">Group Planning</h3>
                        <p class="feature-description">Plan trips with friends and family seamlessly. Share itineraries, split expenses, and create memories together.</p>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <h3 class="feature-title">Budget Tracking</h3>
                        <p class="feature-description">Keep track of your expenses and stay within budget with our intuitive expense management tools.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="feature-title">Mobile Friendly</h3>
                        <p class="feature-description">Access your travel plans anywhere, anytime with our responsive design that works perfectly on all devices.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="feature-title">Secure & Reliable</h3>
                        <p class="feature-description">Your data is protected with enterprise-grade security. Travel with peace of mind knowing your information is safe.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Destinations Section -->
    <section class="destinations" id="destinations">
        <div class="container">
            <h2 class="section-title">Popular Destinations</h2>
            <div class="row">
                <?php
                require_once 'connection.php';
                $published_locations = $conn->query("
                    SELECT * FROM locations 
                    WHERE status = 'published' 
                    ORDER BY created_at DESC 
                    LIMIT 6
                ")->fetch_all(MYSQLI_ASSOC);
                
                foreach ($published_locations as $location): 
                ?>
                <div class="col-md-4 mb-4">
                    <div class="destination-card">
                        <div class="destination-image" style="background-image: url('<?php echo $location['image_url'] ?: 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80'; ?>');">
                            <div class="destination-overlay">
                                <div>
                                    <h4 class="destination-title"><?php echo htmlspecialchars($location['title']); ?></h4>
                                    <p class="destination-location">
                                        <i class="fas fa-map-marker-alt me-1"></i> 
                                        <?php echo htmlspecialchars($location['city']); ?>, <?php echo htmlspecialchars($location['country']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="destination-content">
                            <p class="destination-description"><?php echo htmlspecialchars($location['short_description']); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="destination-price"><?php echo htmlspecialchars($location['price_range']); ?></span>
                                <span class="badge badge-primary"><?php echo ucfirst($location['category']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-5">
                <a href="user_locations.php" class="btn btn-primary">
                    <i class="fas fa-globe-americas me-2"></i>View All Destinations
                </a>
            </div>
        </div>
    </section>

    <!-- Trip Categories Marquee Section -->
    <section class="trip-categories" id="trip-categories">
        <div class="container">
            <h2 class="section-title">Explore Trip Categories</h2>
            <p class="section-subtitle">Discover amazing travel experiences curated by category</p>
            
            <div class="marquee-container">
                <div class="marquee-track" id="marquee-track">
                    <!-- Adventure Trips -->
                    <div class="category-card">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1551632811-561732d1e306?ixlib=rb-4.0.3&auto=format&fit=crop&w=1770&q=80');"></div>
                        <div class="category-overlay">
                            <h4 class="category-title">Mountain Trekking</h4>
                            <p class="category-description">Experience breathtaking mountain views and challenging trails in the world's most spectacular ranges.</p>
                            <div class="category-meta">
                                <span class="category-price">From $899</span>
                                <div class="category-rating">
                                    <i class="fas fa-star"></i>
                                    <span>4.8</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Beach Trips -->
                    <div class="category-card">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
                        <div class="category-overlay">
                            <h4 class="category-title">Tropical Beaches</h4>
                            <p class="category-description">Relax on pristine white sand beaches with crystal clear turquoise waters and palm trees.</p>
                            <div class="category-meta">
                                <span class="category-price">From $649</span>
                                <div class="category-rating">
                                    <i class="fas fa-star"></i>
                                    <span>4.9</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cultural Trips -->
                    <div class="category-card">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
                        <div class="category-overlay">
                            <h4 class="category-title">Cultural Heritage</h4>
                            <p class="category-description">Immerse yourself in rich cultural experiences, ancient temples, and traditional festivals.</p>
                            <div class="category-meta">
                                <span class="category-price">From $799</span>
                                <div class="category-rating">
                                    <i class="fas fa-star"></i>
                                    <span>4.7</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Luxury Trips -->
                    <div class="category-card">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
                        <div class="category-overlay">
                            <h4 class="category-title">Luxury Resorts</h4>
                            <p class="category-description">Indulge in premium accommodations, gourmet dining, and exclusive experiences.</p>
                            <div class="category-meta">
                                <span class="category-price">From $1,299</span>
                                <div class="category-rating">
                                    <i class="fas fa-star"></i>
                                    <span>4.9</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Family Trips -->
                    <div class="category-card">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2080&q=80');"></div>
                        <div class="category-overlay">
                            <h4 class="category-title">Family Adventures</h4>
                            <p class="category-description">Create lasting memories with family-friendly activities and accommodations for all ages.</p>
                            <div class="category-meta">
                                <span class="category-price">From $549</span>
                                <div class="category-rating">
                                    <i class="fas fa-star"></i>
                                    <span>4.8</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Wildlife Trips -->
                    <div class="category-card">
                        <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1559827260-dc66d52bef19?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');"></div>
                        <div class="category-overlay">
                            <h4 class="category-title">Wildlife Safari</h4>
                            <p class="category-description">Encounter amazing wildlife in their natural habitats with expert guides and comfortable lodges.</p>
                            <div class="category-meta">
                                <span class="category-price">From $1,099</span>
                                <div class="category-rating">
                                    <i class="fas fa-star"></i>
                                    <span>4.9</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Controls -->
            <div class="marquee-controls">
                <button class="marquee-btn" id="prev-btn" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="marquee-btn" id="next-btn">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Happy Travelers</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Destinations</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">15K+</div>
                        <div class="stat-label">Trips Planned</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Satisfaction Rate</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="about">
        <div class="container">
            <h2 class="cta-title">Ready to Start Your Journey?</h2>
            <p class="cta-subtitle">Join thousands of travelers who trust  LOCAL TRIPS to plan their perfect adventures.</p>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-primary me-3">
                    <i class="fas fa-user-plus me-2"></i>Sign Up Free
                </a>
              
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand"> LOCAL TRIPS</div>
                    <p class="footer-description">Making travel planning effortless and memorable. Discover, plan, and share your adventures with the world.</p>
                    <div class="social-links">
                        <a href="www.facebook.com" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="wwww.twitter.com" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="www.instagram.com" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="wwww.linkdin.com" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Company</h5>
                        <ul>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Contact Us</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Services</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Help Center</h5>
                        <ul>
                            <li><a href="#">FAQs</a></li>
                            <li><a href="#">Travel Guidlines</a></li>
                            <li><a href="#">Emergency Assistance </a></li>
                         
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Features</h5>
                        <ul>
                            <li><a href="#">Foods</a></li>
                            <li><a href="#">Hotels</a></li>
                            <li><a href="#">Transport</a></li>
                            <li><a href="#">Shopping</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-links">
                        <h5>Places</h5>
                        <ul>
                            <li><a href="#">Mountains and North areas to visit</a></li>
                            <li><a href="#">Sea side trips</a></li>
                            <li><a href="#">Historical Trips</a></li>
                            <li><a href="#">Adventures and Trekking </a></li>
                            <li><a href="#">Desert and Safari </a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025  LOCAL TRIPS. All rights reserved. | Designed by BC210400982 Qadeer Ajmal for Local Tours</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.style.background = 'rgba(10, 25, 47, 0.98)';
                navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.3)';
            } else {
                navbar.style.background = 'rgba(10, 25, 47, 0.95)';
                navbar.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animation on scroll
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.feature-card, .destination-card, .stat-item, .category-card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1
            });
            
            elements.forEach(element => {
                element.style.opacity = '0';
                observer.observe(element);
            });
        };

        // Marquee functionality
        class MarqueeSlider {
            constructor() {
                this.track = document.getElementById('marquee-track');
                this.prevBtn = document.getElementById('prev-btn');
                this.nextBtn = document.getElementById('next-btn');
                this.cards = document.querySelectorAll('.category-card');
                this.cardWidth = 350; // 320px card + 30px gap
                this.currentPosition = 0;
                this.maxPosition = (this.cards.length - 1) * this.cardWidth;
                
                this.init();
            }
            
            init() {
                // Add event listeners
                this.prevBtn.addEventListener('click', () => this.move(-1));
                this.nextBtn.addEventListener('click', () => this.move(1));
                
                // Add drag functionality
                this.addDragFunctionality();
                
                // Update button states
                this.updateButtonStates();
            }
            
            move(direction) {
                const moveAmount = this.cardWidth * direction;
                this.currentPosition += moveAmount;
                
                // Clamp position between 0 and maxPosition
                this.currentPosition = Math.max(0, Math.min(this.currentPosition, this.maxPosition));
                
                this.track.style.transform = `translateX(-${this.currentPosition}px)`;
                this.updateButtonStates();
            }
            
            addDragFunctionality() {
                let isDragging = false;
                let startPosition = 0;
                let currentTranslate = 0;
                let prevTranslate = 0;
                
                const dragStart = (e) => {
                    isDragging = true;
                    startPosition = getPositionX(e);
                    this.track.style.cursor = 'grabbing';
                    this.track.style.transition = 'none';
                }
                
                const drag = (e) => {
                    if (!isDragging) return;
                    e.preventDefault();
                    const currentPosition = getPositionX(e);
                    currentTranslate = prevTranslate + currentPosition - startPosition;
                    
                    // Clamp translation
                    currentTranslate = Math.max(0, Math.min(currentTranslate, this.maxPosition));
                    
                    this.track.style.transform = `translateX(-${currentTranslate}px)`;
                }
                
                const dragEnd = () => {
                    isDragging = false;
                    this.track.style.cursor = 'grab';
                    this.track.style.transition = 'transform 0.8s cubic-bezier(0.165, 0.84, 0.44, 1)';
                    
                    // Snap to nearest card
                    const snappedPosition = Math.round(currentTranslate / this.cardWidth) * this.cardWidth;
                    currentTranslate = snappedPosition;
                    this.currentPosition = snappedPosition;
                    prevTranslate = snappedPosition;
                    
                    this.track.style.transform = `translateX(-${snappedPosition}px)`;
                    this.updateButtonStates();
                }
                
                const getPositionX = (e) => {
                    return e.type.includes('mouse') ? e.pageX : e.touches[0].clientX;
                }
                
                this.track.addEventListener('mousedown', dragStart);
                this.track.addEventListener('touchstart', dragStart);
                
                this.track.addEventListener('mouseup', dragEnd);
                this.track.addEventListener('touchend', dragEnd);
                
                this.track.addEventListener('mousemove', drag);
                this.track.addEventListener('touchmove', drag);
            }
            
            updateButtonStates() {
                this.prevBtn.disabled = this.currentPosition === 0;
                this.nextBtn.disabled = this.currentPosition >= this.maxPosition;
            }
        }

        // Initialize animations on load
        window.addEventListener('load', () => {
            animateOnScroll();
            new MarqueeSlider();
        });
    </script>
</body>
</html>