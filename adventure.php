<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mountains, Northern Areas & Adventures</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="footer.css">

    <style>
        :root {
            --primary-color: #1e6b52;
            --secondary-color: #ff7e00;
            --dark-color: #1a3c2f;
            --light-color: #f8f9fa;
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --border-radius: 12px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f5f3;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            max-width: 1300px;
            margin: auto;
            padding: 0 20px;
            flex: 1;
        }

        /* Header */
        header {
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)),
            url('https://images.unsplash.com/photo-1501785888041-af3ef285b470');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 70px 0;
            text-align: center;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            margin-bottom: 40px;
        }

        header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        header p {
            font-size: 1.3rem;
            opacity: 0.9;
        }

        /* Search & Filter */
        .search-filter {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 40px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .search-box {
            flex: 1;
            min-width: 280px;
        }

        .search-box input {
            width: 100%;
            padding: 14px 20px;
            border-radius: 50px;
            border: 2px solid #ddd;
        }

        .filter-options {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .filter-btn {
            padding: 12px 22px;
            border-radius: 50px;
            border: 2px solid var(--primary-color);
            background: white;
            color: var(--primary-color);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--primary-color);
            color: white;
        }

        /* Stats */
        .stats-section {
            background: white;
            padding: 40px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
            text-align: center;
        }

        .stat-number {
            font-size: 2.4rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .stat-label {
            color: #666;
        }

      .places-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr); /* 3 cards per row */
    gap: 35px;
    margin-bottom: 60px;
}

/* Tablet (md) */
@media (max-width: 992px) {
    .places-container {
        grid-template-columns: repeat(2, 1fr); /* 2 cards */
    }
}

/* Mobile */
@media (max-width: 576px) {
    .places-container {
        grid-template-columns: 1fr; /* 1 card */
    }
}


        .place-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .place-card:hover {
            transform: translateY(-10px);
        }

        .place-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 4px solid var(--secondary-color);
        }

        .place-content {
            padding: 25px;
        }

        .badge {
            background: var(--secondary-color);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            float: right;
        }

        .place-title {
            font-size: 1.6rem;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .place-location {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .place-desc {
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 20px;
        }

        .place-footer {
            border-top: 1px solid #eee;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .difficulty {
            font-weight: 600;
            color: var(--primary-color);
        }

        .explore-btn {
            background: var(--primary-color);
            color: white;
            padding: 10px 22px;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }

        .explore-btn:hover {
            background: var(--secondary-color);
        }

        @media(max-width:768px){
            header h1 { font-size: 2.3rem; }
            .places-container { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<header>
    <div class="container">
        <h1><i class="fas fa-mountain"></i> Mountains & Northern Adventures</h1>
        <p>Explore Pakistan’s majestic mountains, northern areas, trekking routes & thrilling adventures</p>
    </div>
</header>

<main class="container">

    <!-- Search & Filter -->
    <section class="search-filter">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search places, mountains, trekking routes...">
        </div>
        <div class="filter-options">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="mountain">Mountains</button>
            <button class="filter-btn" data-filter="north">Northern Areas</button>
            <button class="filter-btn" data-filter="trek">Trekking</button>
            <button class="filter-btn" data-filter="adventure">Adventure</button>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section">
        <div>
            <div class="stat-number">60+</div>
            <div class="stat-label">Tourist Destinations</div>
        </div>
        <div>
            <div class="stat-number">25+</div>
            <div class="stat-label">Trekking Routes</div>
        </div>
        <div>
            <div class="stat-number">15</div>
            <div class="stat-label">Major Mountains</div>
        </div>
        <div>
            <div class="stat-number">98%</div>
            <div class="stat-label">Traveler Satisfaction</div>
        </div>
    </section>

    <!-- Cards -->
    <section class="places-container" id="placesContainer">
        <?php
        $places = [
            [
                "name"=>"Fairy Meadows",
                "location"=>"Gilgit-Baltistan",
                "type"=>"north",
                "badge"=>"Northern Area",
                "image"=>"https://images.unsplash.com/photo-1501785888041-af3ef285b470",
                "desc"=>"A dream destination offering breathtaking views of Nanga Parbat and lush green meadows.",
                "difficulty"=>"Easy"
            ],
            [
                "name"=>"K2 Base Camp",
                "location"=>"Skardu",
                "type"=>"trek",
                "badge"=>"Trekking",
                "image"=>"https://images.unsplash.com/photo-1464822759023-fed622ff2c3b",
                "desc"=>"One of the world’s most challenging and iconic trekking routes.",
                "difficulty"=>"Hard"
            ],
            [
                "name"=>"Hunza Valley",
                "location"=>"Gilgit-Baltistan",
                "type"=>"north",
                "badge"=>"Valley",
                "image"=>"https://images.unsplash.com/photo-1500530855697-b586d89ba3ee",
                "desc"=>"Famous for its culture, mountains, glaciers and stunning landscapes.",
                "difficulty"=>"Easy"
            ],
            [
                "name"=>"Nanga Parbat",
                "location"=>"Diamer",
                "type"=>"mountain",
                "badge"=>"Mountain",
                "image"=>"https://images.unsplash.com/photo-1482192596544-9eb780fc7f66",
                "desc"=>"Known as the Killer Mountain, the 9th highest peak in the world.",
                "difficulty"=>"Extreme"
            ],
            [
                "name"=>"Deosai Plains",
                "location"=>"Skardu",
                "type"=>"adventure",
                "badge"=>"Adventure",
                "image"=>"https://images.unsplash.com/photo-1504198453319-5ce911bafcde",
                "desc"=>"The second highest plateau in the world, famous for wildlife and vast landscapes.",
                "difficulty"=>"Medium"
            ],
            [
                "name"=>"Rakaposhi Trek",
                "location"=>"Nagar Valley",
                "type"=>"trek",
                "badge"=>"Trekking",
                "image"=>"https://images.unsplash.com/photo-1507525428034-b723cf961d3e",
                "desc"=>"A scenic trek with close-up views of Rakaposhi Glacier.",
                "difficulty"=>"Medium"
            ]
        ];

        foreach($places as $p){
            echo "
            <div class='place-card' data-type='{$p['type']}'>
                <img src='{$p['image']}' class='place-img'>
                <div class='place-content'>
                    <span class='badge'>{$p['badge']}</span>
                    <h3 class='place-title'>{$p['name']}</h3>
                    <div class='place-location'><i class='fas fa-map-marker-alt'></i> {$p['location']}</div>
                    <p class='place-desc'>{$p['desc']}</p>
                    <div class='place-footer'>
                        <span class='difficulty'>Difficulty: {$p['difficulty']}</span>
                        <button class='explore-btn'>Explore</button>
                    </div>
                </div>
            </div>";
        }
        ?>
    </section>
</main>

<?php include_once 'footer.php'; ?>

<script>
    const buttons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.place-card');
    const search = document.getElementById('searchInput');

    buttons.forEach(btn=>{
        btn.onclick=()=>{
            buttons.forEach(b=>b.classList.remove('active'));
            btn.classList.add('active');
            filter();
        }
    });

    search.addEventListener('input', filter);

    function filter(){
        const type=document.querySelector('.filter-btn.active').dataset.filter;
        const q=search.value.toLowerCase();
        cards.forEach(card=>{
            const matchType = type==='all'||card.dataset.type===type;
            const matchText = card.textContent.toLowerCase().includes(q);
            card.style.display = matchType && matchText ? 'block':'none';
        });
    }
</script>

</body>
</html>
