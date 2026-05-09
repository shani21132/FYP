<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pakistani Hotels - Tourist Accommodations Across Pakistan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
            flex: 1;
        }
        
        /* Header Styles */
        header {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 60px 0;
            text-align: center;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            margin-bottom: 40px;
            box-shadow: var(--shadow);
        }
        
        .header-content {
            max-width: 900px;
            margin: 0 auto;
        }
        
        header h1 {
            font-size: 3.2rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        header p {
            font-size: 1.3rem;
            margin-bottom: 25px;
            opacity: 0.9;
        }
        
        /* Search and Filter Section */
        .search-filter {
            background-color: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 40px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: center;
            justify-content: space-between;
        }
        
        .search-box {
            flex: 1;
            min-width: 300px;
        }
        
        .search-box input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #ddd;
            border-radius: 50px;
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        .filter-options {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .filter-btn {
            padding: 12px 25px;
            background-color: white;
            border: 2px solid var(--primary-color);
            border-radius: 50px;
            color: var(--primary-color);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .filter-btn:hover, .filter-btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        /* Hotel Cards Grid */
        .hotels-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 35px;
            margin-bottom: 50px;
        }
        
        .hotel-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
        }
        
        .hotel-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .hotel-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--secondary-color);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }
        
        .hotel-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 4px solid var(--secondary-color);
        }
        
        .hotel-content {
            padding: 25px;
        }
        
        .hotel-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .hotel-title {
            font-size: 1.6rem;
            color: var(--dark-color);
            font-weight: 700;
        }
        
        .hotel-location {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .hotel-description {
            color: #555;
            margin-bottom: 20px;
            font-size: 0.95rem;
            line-height: 1.7;
        }
        
        .hotel-features {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .feature {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 0.9rem;
        }
        
        .feature i {
            color: var(--primary-color);
        }
        
        .hotel-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .hotel-price {
            color: var(--dark-color);
        }
        
        .price-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .price-period {
            font-size: 0.9rem;
            color: #777;
        }
        
        .book-btn {
            padding: 12px 25px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .book-btn:hover {
            background-color: var(--secondary-color);
            transform: scale(1.05);
        }
        
        .rating {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #ffc107;
            margin-bottom: 10px;
        }
        
        /* Statistics Section */
        .stats-section {
            background-color: white;
            padding: 40px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 50px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            text-align: center;
        }
        
        .stat-item {
            padding: 20px;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #666;
        }
        
        /* No Results Message */
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            font-size: 1.3rem;
            color: #777;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }
        
        /* Map Link */
        .map-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: 10px;
            transition: var(--transition);
        }
        
        .map-link:hover {
            color: var(--secondary-color);
        }
        
        /* Ensure footer is at bottom and doesn't get affected by main styles */
        main {
            flex: 1;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .hotels-container {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
            
            header h1 {
                font-size: 2.5rem;
            }
            
            .search-filter {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box {
                min-width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .hotels-container {
                grid-template-columns: 1fr;
            }
            
            .filter-options {
                justify-content: center;
            }
            
            .stats-section {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }
        
        @media (max-width: 480px) {
            header {
                padding: 40px 0;
            }
            
            header h1 {
                font-size: 2rem;
            }
            
            .hotel-card {
                margin: 0 10px;
            }
            
            .filter-btn {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="header-content">
                <h1><i class="fas fa-hotel"></i> Pakistani Hotels</h1>
                <p>Discover the best accommodations across Pakistan's top tourist destinations. From luxury resorts in the mountains to comfortable stays in historic cities.</p>
                <div class="rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                    <span style="color: white; margin-left: 10px;">4.5/5 Average Rating</span>
                </div>
            </div>
        </div>
    </header>
    
    <main class="container">
        <!-- Search and Filter Section -->
        <section class="search-filter">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search hotels by name, location, or feature...">
            </div>
            <div class="filter-options">
                <button class="filter-btn active" data-filter="all">
                    <i class="fas fa-layer-group"></i> All Hotels
                </button>
                <button class="filter-btn" data-filter="northern">
                    <i class="fas fa-mountain"></i> Northern Areas
                </button>
                <button class="filter-btn" data-filter="punjab">
                    <i class="fas fa-landmark"></i> Punjab
                </button>
                <button class="filter-btn" data-filter="sindh">
                    <i class="fas fa-umbrella-beach"></i> Sindh
                </button>
                <button class="filter-btn" data-filter="kpk">
                    <i class="fas fa-tree"></i> KPK
                </button>
                <button class="filter-btn" data-filter="balochistan">
                    <i class="fas fa-desert"></i> Balochistan
                </button>
            </div>
        </section>
        
        <!-- Statistics Section -->
        <section class="stats-section">
            <div class="stat-item">
                <div class="stat-number">150+</div>
                <div class="stat-label">Hotels Listed</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">25</div>
                <div class="stat-label">Cities Covered</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">4.5</div>
                <div class="stat-label">Average Rating</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">95%</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
        </section>
        
        <!-- Hotels Grid -->
        <section class="hotels-container" id="hotelsContainer">
            <?php
            // Pakistani hotels data array
            $hotels = [
                [
                    'id' => 1,
                    'name' => 'Shangrila Resort',
                    'location' => 'Skardu, Gilgit-Baltistan',
                    'region' => 'northern',
                    'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Luxury resort with breathtaking views of the Karakoram mountains. Features traditional architecture with modern amenities.',
                    'price' => 25000,
                    'rating' => 4.8,
                    'features' => ['Free WiFi', 'Swimming Pool', 'Spa', 'Mountain View', 'Fine Dining'],
                    'type' => 'Luxury Resort',
                    'popular_for' => 'Honeymoon, Family Vacation, Adventure Tourism'
                ],
                [
                    'id' => 2,
                    'name' => 'Pearl Continental',
                    'location' => 'Lahore, Punjab',
                    'region' => 'punjab',
                    'image' => 'https://images.unsplash.com/photo-1564501049418-3c27787d01e8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Five-star hotel in the heart of Lahore with easy access to historical sites like Badshahi Mosque and Lahore Fort.',
                    'price' => 18000,
                    'rating' => 4.6,
                    'features' => ['Free WiFi', 'Swimming Pool', 'Business Center', 'Gym', 'Multiple Restaurants'],
                    'type' => 'Business & Luxury',
                    'popular_for' => 'Business Travel, Weddings, City Tours'
                ],
                [
                    'id' => 3,
                    'name' => 'Hunza Embassy Hotel',
                    'location' => 'Karimabad, Hunza',
                    'region' => 'northern',
                    'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Situated in the beautiful Hunza Valley with panoramic views of Rakaposhi and Ultar Sar peaks.',
                    'price' => 12000,
                    'rating' => 4.4,
                    'features' => ['Free WiFi', 'Garden View', 'Local Cuisine', 'Tour Arrangement', 'Cultural Shows'],
                    'type' => 'Boutique Hotel',
                    'popular_for' => 'Trekking, Cultural Experience, Photography'
                ],
                [
                    'id' => 4,
                    'name' => 'Bhurban Resort',
                    'location' => 'Bhurban, Murree',
                    'region' => 'punjab',
                    'image' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Premium hill resort located in the scenic hills of Murree, offering golf course and luxury amenities.',
                    'price' => 22000,
                    'rating' => 4.5,
                    'features' => ['Golf Course', 'Spa', 'Conference Hall', 'Kids Club', 'Fine Dining'],
                    'type' => 'Hill Resort',
                    'popular_for' => 'Weekend Getaway, Golf, Family Vacations'
                ],
                [
                    'id' => 5,
                    'name' => 'Serena Hotel',
                    'location' => 'Faisalabad, Punjab',
                    'region' => 'punjab',
                    'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Luxury hotel in the industrial hub of Punjab, offering excellent business facilities and comfortable stays.',
                    'price' => 15000,
                    'rating' => 4.3,
                    'features' => ['Business Center', 'Gym', 'Pool', 'Airport Shuttle', '24/7 Room Service'],
                    'type' => 'Business Hotel',
                    'popular_for' => 'Business Travel, Conferences, Industrial Visits'
                ],
                [
                    'id' => 6,
                    'name' => 'PC Bhurban',
                    'location' => 'Murree Hills',
                    'region' => 'punjab',
                    'image' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Luxurious hotel nestled in the picturesque hills of Murree with colonial architecture and modern amenities.',
                    'price' => 20000,
                    'rating' => 4.7,
                    'features' => ['Mountain View', 'Heated Pool', 'Spa', 'Fine Dining', 'Kids Activities'],
                    'type' => 'Luxury Hotel',
                    'popular_for' => 'Honeymoon, Family Trips, Winter Vacations'
                ],
                [
                    'id' => 7,
                    'name' => 'Marriott Hotel',
                    'location' => 'Karachi, Sindh',
                    'region' => 'sindh',
                    'image' => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Internationally renowned hotel in the business district of Karachi, offering world-class services.',
                    'price' => 22000,
                    'rating' => 4.6,
                    'features' => ['Sea View', 'Multiple Restaurants', 'Business Center', 'Luxury Spa', 'Rooftop Pool'],
                    'type' => 'International Chain',
                    'popular_for' => 'Business Travel, Luxury Stays, Beach Access'
                ],
                [
                    'id' => 8,
                    'name' => 'Swat Serena Hotel',
                    'location' => 'Mingora, Swat',
                    'region' => 'kpk',
                    'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Beautiful hotel in the Swat Valley surrounded by mountains and rivers, featuring traditional architecture.',
                    'price' => 16000,
                    'rating' => 4.5,
                    'features' => ['River View', 'Cultural Decor', 'Garden Restaurant', 'Tour Desk', 'Local Crafts Shop'],
                    'type' => 'Cultural Hotel',
                    'popular_for' => 'Valley Tours, Hiking, Cultural Tourism'
                ],
                [
                    'id' => 9,
                    'name' => 'Quetta Serena Hotel',
                    'location' => 'Quetta, Balochistan',
                    'region' => 'balochistan',
                    'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Premier hotel in Quetta offering comfort and security with beautiful views of the surrounding mountains.',
                    'price' => 14000,
                    'rating' => 4.2,
                    'features' => ['Mountain View', 'Secure Parking', 'Conference Facilities', 'Local Cuisine', 'Business Center'],
                    'type' => 'Business Hotel',
                    'popular_for' => 'Business Travel, Government Visits, Exploration'
                ],
                [
                    'id' => 10,
                    'name' => 'Rama Meadows Resort',
                    'location' => 'Astore, Gilgit-Baltistan',
                    'region' => 'northern',
                    'image' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Eco-friendly resort located near the breathtaking Rama Meadows with views of Nanga Parbat.',
                    'price' => 10000,
                    'rating' => 4.3,
                    'features' => ['Eco-Friendly', 'Mountain View', 'Trekking Guides', 'Campfire Nights', 'Local Food'],
                    'type' => 'Eco Resort',
                    'popular_for' => 'Trekking, Camping, Nature Photography'
                ],
                [
                    'id' => 11,
                    'name' => 'Beach Luxury Hotel',
                    'location' => 'Karachi, Sindh',
                    'region' => 'sindh',
                    'image' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Historic hotel with beachfront location, offering views of the Arabian Sea and close to Clifton Beach.',
                    'price' => 17000,
                    'rating' => 4.4,
                    'features' => ['Beach Access', 'Pool', 'Sea View Rooms', 'Wedding Hall', 'Multiple Dining Options'],
                    'type' => 'Beach Hotel',
                    'popular_for' => 'Beach Vacations, Weddings, Family Gatherings'
                ],
                [
                    'id' => 12,
                    'name' => 'Fairy Meadows Cottages',
                    'location' => 'Fairy Meadows, Gilgit-Baltistan',
                    'region' => 'northern',
                    'image' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'description' => 'Basic but charming cottages at the base of Nanga Parbat, offering the most spectacular mountain views.',
                    'price' => 6000,
                    'rating' => 4.1,
                    'features' => ['Mountain View', 'Basic Amenities', 'Camping Facilities', 'Local Guides', 'Organic Food'],
                    'type' => 'Cottage Stay',
                    'popular_for' => 'Adventure Tourism, Trekking Base, Photography'
                ]
            ];
            
            // Function to display hotel cards
            function displayHotels($hotelsArray) {
                foreach ($hotelsArray as $hotel) {
                    // Generate star rating HTML
                    $stars = '';
                    $fullStars = floor($hotel['rating']);
                    $halfStar = ($hotel['rating'] - $fullStars) >= 0.5;
                    
                    for ($i = 0; $i < $fullStars; $i++) {
                        $stars .= '<i class="fas fa-star"></i>';
                    }
                    
                    if ($halfStar) {
                        $stars .= '<i class="fas fa-star-half-alt"></i>';
                    }
                    
                    // Generate features HTML
                    $featuresHtml = '';
                    foreach ($hotel['features'] as $feature) {
                        $featuresHtml .= '<div class="feature"><i class="fas fa-check-circle"></i> ' . $feature . '</div>';
                    }
                    
                    echo '<div class="hotel-card" data-region="' . $hotel['region'] . '" data-name="' . strtolower($hotel['name']) . '">';
                    echo '<div class="hotel-badge">' . $hotel['type'] . '</div>';
                    echo '<img src="' . $hotel['image'] . '" alt="' . $hotel['name'] . '" class="hotel-img">';
                    echo '<div class="hotel-content">';
                    echo '<div class="hotel-header">';
                    echo '<h3 class="hotel-title">' . $hotel['name'] . '</h3>';
                    echo '<div class="rating">' . $stars . ' <span style="color: #666; margin-left: 5px;">' . $hotel['rating'] . '</span></div>';
                    echo '</div>';
                    echo '<div class="hotel-location"><i class="fas fa-map-marker-alt"></i> ' . $hotel['location'] . '</div>';
                    echo '<p class="hotel-description">' . $hotel['description'] . '</p>';
                    echo '<div class="hotel-features">' . $featuresHtml . '</div>';
                    echo '<div class="hotel-footer">';
                    echo '<div class="hotel-price">';
                    echo '<div class="price-amount">Rs. ' . number_format($hotel['price']) . '</div>';
                    echo '<div class="price-period">per night</div>';
                    echo '</div>';
                    echo '<button class="book-btn" onclick="window.location.href=\'create_trip.php?hotel_id=' . $hotel['id'] . '&hotel_name=' . urlencode($hotel['name']) . '\'">Book Now</button>';
                    echo '</div>';
                    echo '<a href="#" class="map-link" onclick="viewOnMap(\'' . $hotel['location'] . '\')">';
                    echo '<i class="fas fa-map"></i> View on Map';
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
                }
            }
            
            // Display all hotels initially
            displayHotels($hotels);
            ?>
        </section>
    </main>
    
    <!-- Footer -->
    <?php include_once 'footer.php'; ?>
    
    <script>
        // Hotel filtering functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const hotelCards = document.querySelectorAll('.hotel-card');
            const searchInput = document.getElementById('searchInput');
            const hotelsContainer = document.getElementById('hotelsContainer');
            
            // Filter by region
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const filterValue = this.getAttribute('data-filter');
                    filterHotels(filterValue, searchInput.value);
                });
            });
            
            // Search functionality
            searchInput.addEventListener('input', function() {
                const activeFilter = document.querySelector('.filter-btn.active').getAttribute('data-filter');
                filterHotels(activeFilter, this.value);
            });
            
            // Filter hotels based on region and search query
            function filterHotels(region, searchQuery) {
                let visibleCount = 0;
                const query = searchQuery.toLowerCase();
                
                hotelCards.forEach(card => {
                    const cardRegion = card.getAttribute('data-region');
                    const cardName = card.getAttribute('data-name');
                    const cardText = card.textContent.toLowerCase();
                    
                    const regionMatch = region === 'all' || cardRegion === region;
                    const searchMatch = query === '' || cardName.includes(query) || cardText.includes(query);
                    
                    if (regionMatch && searchMatch) {
                        card.style.display = 'block';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });
                
                // Show/hide no results message
                let noResults = document.querySelector('.no-results');
                if (visibleCount === 0) {
                    if (!noResults) {
                        noResults = document.createElement('div');
                        noResults.className = 'no-results';
                        noResults.innerHTML = `
                            <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 20px; color: #ccc;"></i>
                            <h3>No hotels found</h3>
                            <p>Try adjusting your search or filter to find what you're looking for.</p>
                        `;
                        hotelsContainer.appendChild(noResults);
                    }
                } else if (noResults) {
                    noResults.remove();
                }
            }
        });
        
        // View on map function
        function viewOnMap(location) {
            alert(`Opening map for: ${location}\n\nThis would show the hotel location on a map in a real application.`);
            // In a real application, this would open Google Maps or an embedded map
        }
    </script>
</body>
</html>