<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sea Side, Desert & Safari Trips</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="footer.css">

    <style>
        :root {
            --primary-color: #0b5ed7;
            --secondary-color: #f39c12;
            --dark-color: #063970;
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
            background-color: #eef4fb;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1300px;
            margin: auto;
            padding: 0 20px;
            flex: 1;
        }

        /* Header */
        header {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
            url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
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
            margin-bottom: 12px;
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

        /* Cards Layout (col-md-4 like) */
        .places-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 35px;
            margin-bottom: 60px;
        }

        @media (max-width: 992px) {
            .places-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .places-container {
                grid-template-columns: 1fr;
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
    </style>
</head>

<body>

<header>
    <div class="container">
        <h1><i class="fas fa-umbrella-beach"></i> Sea Side, Desert & Safari Trips</h1>
        <p>Discover beaches, deserts, jeep safaris & thrilling coastal adventures</p>
    </div>
</header>

<main class="container">

    <!-- Search & Filter -->
    <section class="search-filter">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search beaches, deserts, safari trips...">
        </div>
        <div class="filter-options">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="sea">Sea Side</button>
            <button class="filter-btn" data-filter="desert">Desert</button>
            <button class="filter-btn" data-filter="safari">Safari</button>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section">
        <div>
            <div class="stat-number">30+</div>
            <div class="stat-label">Beach Destinations</div>
        </div>
        <div>
            <div class="stat-number">15+</div>
            <div class="stat-label">Desert Trips</div>
        </div>
        <div>
            <div class="stat-number">20+</div>
            <div class="stat-label">Safari Tours</div>
        </div>
        <div>
            <div class="stat-number">97%</div>
            <div class="stat-label">Happy Travelers</div>
        </div>
    </section>

    <!-- Cards -->
    <section class="places-container">
        <?php
        $places = [
            [
                "name"=>"Gwadar Beach",
                "location"=>"Balochistan",
                "type"=>"sea",
                "badge"=>"Sea Side",
                "image"=>"https://images.unsplash.com/photo-1507525428034-b723cf961d3e",
                "desc"=>"Crystal clear waters and scenic coastal views at Pakistan’s famous port city.",
                "difficulty"=>"Easy"
            ],
            [
                "name"=>"Ormara Beach",
                "location"=>"Makran Coast",
                "type"=>"sea",
                "badge"=>"Beach",
                "image"=>"https://images.unsplash.com/photo-1500530855697-b586d89ba3ee",
                "desc"=>"A peaceful beach destination ideal for camping and sunsets.",
                "difficulty"=>"Easy"
            ],
            [
                "name"=>"Cholistan Desert",
                "location"=>"Punjab",
                "type"=>"desert",
                "badge"=>"Desert",
                "image"=>"https://images.unsplash.com/photo-1501785888041-af3ef285b470",
                "desc"=>"Vast desert known for jeep rally, culture and historic forts.",
                "difficulty"=>"Medium"
            ],
            [
                "name"=>"Thar Desert",
                "location"=>"Sindh",
                "type"=>"desert",
                "badge"=>"Desert",
                "image"=>"https://images.unsplash.com/photo-1504198453319-5ce911bafcde",
                "desc"=>"Golden sand dunes with vibrant culture and desert wildlife.",
                "difficulty"=>"Medium"
            ],
            [
                "name"=>"Hingol National Park Safari",
                "location"=>"Balochistan",
                "type"=>"safari",
                "badge"=>"Safari",
                "image"=>"https://images.unsplash.com/photo-1482192596544-9eb780fc7f66",
                "desc"=>"Wildlife safari featuring mountains, deserts and coastline.",
                "difficulty"=>"Medium"
            ],
            [
                "name"=>"Kirthar Safari Park",
                "location"=>"Sindh",
                "type"=>"safari",
                "badge"=>"Safari",
                "image"=>"https://images.unsplash.com/photo-1464822759023-fed622ff2c3b",
                "desc"=>"A famous safari park offering jeep tours and wildlife viewing.",
                "difficulty"=>"Easy"
            ]
        ];

        foreach ($places as $p) {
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

    buttons.forEach(btn => {
        btn.onclick = () => {
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filter();
        }
    });

    search.addEventListener('input', filter);

    function filter() {
        const type = document.querySelector('.filter-btn.active').dataset.filter;
        const q = search.value.toLowerCase();
        cards.forEach(card => {
            const matchType = type === 'all' || card.dataset.type === type;
            const matchText = card.textContent.toLowerCase().includes(q);
            card.style.display = matchType && matchText ? 'block' : 'none';
        });
    }
</script>

</body>
</html>
