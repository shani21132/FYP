<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping in Pakistan - Markets & Shopping Destinations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap for footer -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: orange;
            --secondary-color: #e67e22;
            --dark-color: #2c3e50;
            --light-color: #f9f9f9;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --border-radius: 10px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            flex: 1;
        }
        
        header {
            text-align: center;
            padding: 30px 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            margin-bottom: 40px;
            box-shadow: var(--shadow);
        }
        
        header h1 {
            font-size: 2.8rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        header p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            opacity: 0.9;
        }
        
        .city-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .filter-btn {
            padding: 10px 20px;
            background-color: white;
            border: 2px solid var(--primary-color);
            border-radius: 50px;
            color: var(--primary-color);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .filter-btn:hover, .filter-btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .shopping-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .shopping-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .shopping-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        
        .card-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-bottom: 4px solid var(--secondary-color);
        }
        
        .card-content {
            padding: 20px;
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .place-title {
            font-size: 1.5rem;
            color: var(--dark-color);
            font-weight: 700;
        }
        
        .city-name {
            background-color: var(--primary-color);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .place-description {
            color: #555;
            margin-bottom: 15px;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .shopping-highlights {
            margin-bottom: 15px;
        }
        
        .highlight-title {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .highlight-list {
            list-style-type: none;
            padding-left: 0;
        }
        
        .highlight-list li {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .highlight-list li i {
            color: var(--secondary-color);
            font-size: 0.8rem;
        }
        
        .shopping-info {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #ddd;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 0.9rem;
        }
        
        .info-item i {
            color: var(--primary-color);
        }
        
        .info-label {
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            font-size: 1.2rem;
            color: #777;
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
        
        /* Main content wrapper to ensure footer stays at bottom */
        main {
            flex: 1;
        }
        
        @media (max-width: 768px) {
            .shopping-container {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
            
            header h1 {
                font-size: 2.2rem;
            }
            
            .stats-section {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
                padding: 30px 20px;
            }
        }
        
        @media (max-width: 480px) {
            .shopping-container {
                grid-template-columns: 1fr;
            }
            
            .city-filter {
                justify-content: flex-start;
                overflow-x: auto;
                padding-bottom: 10px;
            }
            
            .stats-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><i class="fas fa-shopping-bag"></i> Shopping in Pakistan</h1>
            <p>Discover the vibrant shopping destinations across Pakistan - from traditional bazaars to modern malls in every city!</p>
        </div>
    </header>
    
    <main class="container">
        <!-- Statistics Section -->
        <section class="stats-section">
            <div class="stat-item">
                <div class="stat-number">50+</div>
                <div class="stat-label">Cities Covered</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">200+</div>
                <div class="stat-label">Markets Listed</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">4.7</div>
                <div class="stat-label">Average Rating</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">Local Products</div>
            </div>
        </section>
        
        <div class="city-filter" id="cityFilter">
            <button class="filter-btn active" data-city="all">All Cities</button>
            <button class="filter-btn" data-city="lahore">Lahore</button>
            <button class="filter-btn" data-city="karachi">Karachi</button>
            <button class="filter-btn" data-city="islamabad">Islamabad</button>
            <button class="filter-btn" data-city="rawalpindi">Rawalpindi</button>
            <button class="filter-btn" data-city="peshawar">Peshawar</button>
            <button class="filter-btn" data-city="quetta">Quetta</button>
            <button class="filter-btn" data-city="multan">Multan</button>
            <button class="filter-btn" data-city="faisalabad">Faisalabad</button>
            <button class="filter-btn" data-city="northern">Northern Areas</button>
            <button class="filter-btn" data-city="murree">Murree</button>
            <button class="filter-btn" data-city="gilgit">Gilgit</button>
        </div>
        
        <div class="shopping-container" id="shoppingContainer">
            <?php
            // Shopping destinations data array
            $shoppingPlaces = [
                [
                    'id' => 1,
                    'title' => 'Anarkali Bazaar',
                    'city' => 'lahore',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'One of the oldest and most famous markets in Lahore, known for traditional jewelry, clothes, and handicrafts.',
                    'highlights' => ['Traditional Jewelry', 'Lahori Suits', 'Handicrafts', 'Street Food', 'Affordable Prices'],
                    'best_for' => 'Traditional clothes, jewelry, souvenirs',
                    'budget' => 'Low to Medium',
                    'timing' => '10 AM - 10 PM',
                    'rating' => '4.5/5'
                ],
                [
                    'id' => 2,
                    'title' => 'Empress Market',
                    'city' => 'karachi',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Historic Victorian-era market in Saddar, famous for spices, meat, fish, fruits, and household items.',
                    'highlights' => ['Fresh Spices', 'Seafood', 'Fruits & Vegetables', 'Household Items', 'Historical Building'],
                    'best_for' => 'Spices, seafood, groceries',
                    'budget' => 'Low',
                    'timing' => '7 AM - 9 PM',
                    'rating' => '4.3/5'
                ],
                [
                    'id' => 3,
                    'title' => 'Centaurus Mall',
                    'city' => 'islamabad',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Luxury shopping mall with international brands, fine dining, cinema, and entertainment facilities.',
                    'highlights' => ['International Brands', 'Fine Dining', 'Cinema', 'Entertainment', 'Luxury Shopping'],
                    'best_for' => 'Branded shopping, dining, entertainment',
                    'budget' => 'Medium to High',
                    'timing' => '10 AM - 11 PM',
                    'rating' => '4.7/5'
                ],
                [
                    'id' => 4,
                    'title' => 'Qissa Khwani Bazaar',
                    'city' => 'peshawar',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Historic market known as "Storytellers Market", famous for traditional Peshawari chappals, shawls, and spices.',
                    'highlights' => ['Peshawari Chappals', 'Shawls & Wraps', 'Traditional Spices', 'Dry Fruits', 'Copperware'],
                    'best_for' => 'Traditional footwear, shawls, dry fruits',
                    'budget' => 'Low to Medium',
                    'timing' => '9 AM - 9 PM',
                    'rating' => '4.4/5'
                ],
                [
                    'id' => 5,
                    'title' => 'Kandahar Bazaar',
                    'city' => 'quetta',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Famous for Afghan and Balochi handicrafts, dry fruits, carpets, and traditional Balochi embroidery.',
                    'highlights' => ['Dry Fruits', 'Balochi Embroidery', 'Carpets & Rugs', 'Traditional Jewelry', 'Spices'],
                    'best_for' => 'Dry fruits, carpets, traditional crafts',
                    'budget' => 'Medium',
                    'timing' => '9 AM - 8 PM',
                    'rating' => '4.2/5'
                ],
                [
                    'id' => 6,
                    'title' => 'Mall Road Murree',
                    'city' => 'murree',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Picturesque shopping street in the hills, famous for woolen clothes, souvenirs, and local handicrafts.',
                    'highlights' => ['Woolen Clothes', 'Souvenirs', 'Local Handicrafts', 'Walking Street', 'Hill Views'],
                    'best_for' => 'Winter clothes, souvenirs, handicrafts',
                    'budget' => 'Medium',
                    'timing' => '9 AM - 8 PM',
                    'rating' => '4.5/5'
                ],
                [
                    'id' => 7,
                    'title' => 'Karimabad Bazaar',
                    'city' => 'gilgit',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Main market in Gilgit-Baltistan, famous for precious stones, local handicrafts, and dried fruits.',
                    'highlights' => ['Precious Stones', 'Handwoven Shawls', 'Dried Apricots', 'Local Carpets', 'Traditional Caps'],
                    'best_for' => 'Precious stones, local handicrafts, dry fruits',
                    'budget' => 'Medium to High',
                    'timing' => '10 AM - 7 PM',
                    'rating' => '4.6/5'
                ],
                [
                    'id' => 8,
                    'title' => 'Dolgari Plaza',
                    'city' => 'gilgit',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Modern shopping complex in Gilgit offering local and imported goods, electronics, and clothing.',
                    'highlights' => ['Local Products', 'Electronics', 'Clothing Stores', 'Supermarket', 'Restaurants'],
                    'best_for' => 'General shopping, electronics, clothing',
                    'budget' => 'Medium',
                    'timing' => '10 AM - 9 PM',
                    'rating' => '4.3/5'
                ],
                [
                    'id' => 9,
                    'title' => 'Packages Mall',
                    'city' => 'lahore',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'One of the largest shopping malls in Pakistan with international brands, food court, and entertainment.',
                    'highlights' => ['International Brands', 'Food Court', 'Entertainment Zone', 'Cinema', 'Play Area'],
                    'best_for' => 'Branded shopping, family entertainment',
                    'budget' => 'Medium to High',
                    'timing' => '10 AM - 11 PM',
                    'rating' => '4.8/5'
                ],
                [
                    'id' => 10,
                    'title' => 'Dolmen Mall',
                    'city' => 'karachi',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Largest retail chain in Pakistan with multiple locations, offering international brands and entertainment.',
                    'highlights' => ['Multiple Locations', 'International Brands', 'Hypermarket', 'Dining Options', 'Entertainment'],
                    'best_for' => 'One-stop shopping, branded goods',
                    'budget' => 'Medium to High',
                    'timing' => '10 AM - 11 PM',
                    'rating' => '4.7/5'
                ],
                [
                    'id' => 11,
                    'title' => 'Saddar Bazaar',
                    'city' => 'rawalpindi',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Busy commercial area with everything from clothing to electronics, known for affordable prices.',
                    'highlights' => ['Affordable Clothing', 'Electronics', 'Footwear', 'Household Items', 'Street Food'],
                    'best_for' => 'Budget shopping, electronics, clothing',
                    'budget' => 'Low',
                    'timing' => '9 AM - 10 PM',
                    'rating' => '4.2/5'
                ],
                [
                    'id' => 12,
                    'title' => 'Bohar Bazaar',
                    'city' => 'multan',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Famous for Multani handicrafts, blue pottery, Khussa (traditional shoes), and embroidered fabrics.',
                    'highlights' => ['Multani Khussa', 'Blue Pottery', 'Embroidered Fabrics', 'Handicrafts', 'Traditional Jewelry'],
                    'best_for' => 'Traditional crafts, pottery, footwear',
                    'budget' => 'Low to Medium',
                    'timing' => '10 AM - 8 PM',
                    'rating' => '4.4/5'
                ],
                [
                    'id' => 13,
                    'title' => 'Giga Mall',
                    'city' => 'islamabad',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Large shopping mall with entertainment complex, ice skating rink, and wide variety of stores.',
                    'highlights' => ['Ice Skating Rink', 'Entertainment Complex', 'Branded Stores', 'Food Court', 'Cinema'],
                    'best_for' => 'Family entertainment, branded shopping',
                    'budget' => 'Medium to High',
                    'timing' => '10 AM - 11 PM',
                    'rating' => '4.6/5'
                ],
                [
                    'id' => 14,
                    'title' => 'Clock Tower Bazaar',
                    'city' => 'faisalabad',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Historic market around Ghanta Ghar (Clock Tower), known for textiles and wholesale cloth market.',
                    'highlights' => ['Textile Market', 'Wholesale Cloth', 'Traditional Clothes', 'Affordable Prices', 'Historical Area'],
                    'best_for' => 'Textiles, wholesale cloth, traditional wear',
                    'budget' => 'Low to Medium',
                    'timing' => '9 AM - 9 PM',
                    'rating' => '4.3/5'
                ],
                [
                    'id' => 15,
                    'title' => 'Hunza Handicrafts',
                    'city' => 'northern',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Local markets in Hunza Valley offering traditional handicrafts, woolen products, and dried fruits.',
                    'highlights' => ['Woolen Products', 'Handicrafts', 'Dried Fruits', 'Local Jewelry', 'Traditional Caps'],
                    'best_for' => 'Local handicrafts, woolen items, souvenirs',
                    'budget' => 'Medium',
                    'timing' => '9 AM - 6 PM',
                    'rating' => '4.7/5'
                ],
                [
                    'id' => 16,
                    'title' => 'Skardu Bazaar',
                    'city' => 'northern',
                    'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Main market in Skardu offering local products, trekking gear, and supplies for mountaineering.',
                    'highlights' => ['Trekking Gear', 'Local Products', 'Mountaineering Supplies', 'Warm Clothes', 'Souvenirs'],
                    'best_for' => 'Trekking gear, local products, warm clothes',
                    'budget' => 'Medium',
                    'timing' => '9 AM - 7 PM',
                    'rating' => '4.5/5'
                ]
            ];
            
            // Function to display shopping cards
            function displayShoppingPlaces($shoppingArray) {
                foreach ($shoppingArray as $place) {
                    echo '<div class="shopping-card" data-city="' . $place['city'] . '">';
                    echo '<img src="' . $place['image'] . '" alt="' . $place['title'] . '" class="card-img">';
                    echo '<div class="card-content">';
                    echo '<div class="card-header">';
                    echo '<h3 class="place-title">' . $place['title'] . '</h3>';
                    echo '<span class="city-name">' . ucfirst($place['city']) . '</span>';
                    echo '</div>';
                    echo '<p class="place-description">' . $place['description'] . '</p>';
                    
                    // Display highlights
                    echo '<div class="shopping-highlights">';
                    echo '<div class="highlight-title">What to Buy:</div>';
                    echo '<ul class="highlight-list">';
                    foreach ($place['highlights'] as $highlight) {
                        echo '<li><i class="fas fa-shopping-cart"></i> ' . $highlight . '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                    
                    // Display additional info
                    echo '<div class="shopping-info">';
                    echo '<div class="info-item">';
                    echo '<i class="fas fa-star"></i>';
                    echo '<span class="info-label">Rating:</span> ' . $place['rating'];
                    echo '</div>';
                    
                    echo '<div class="info-item">';
                    echo '<i class="fas fa-wallet"></i>';
                    echo '<span class="info-label">Budget:</span> ' . $place['budget'];
                    echo '</div>';
                    
                    echo '<div class="info-item">';
                    echo '<i class="fas fa-clock"></i>';
                    echo '<span class="info-label">Timing:</span> ' . $place['timing'];
                    echo '</div>';
                    
                    echo '<div class="info-item">';
                    echo '<i class="fas fa-tags"></i>';
                    echo '<span class="info-label">Best For:</span> ' . $place['best_for'];
                    echo '</div>';
                    echo '</div>';
                    
                    echo '</div>';
                    echo '</div>';
                }
            }
            
            // Display all shopping places initially
            displayShoppingPlaces($shoppingPlaces);
            ?>
        </div>
    </main>
    
    <!-- Include footer.php -->
    <?php include_once 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Filter shopping places by city
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const shoppingCards = document.querySelectorAll('.shopping-card');
            const shoppingContainer = document.getElementById('shoppingContainer');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const city = this.getAttribute('data-city');
                    
                    // Filter cards
                    shoppingCards.forEach(card => {
                        if (city === 'all' || card.getAttribute('data-city') === city) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Check if no results
                    const visibleCards = Array.from(shoppingCards).filter(card => card.style.display !== 'none');
                    if (visibleCards.length === 0) {
                        // Show no results message
                        let noResults = document.querySelector('.no-results');
                        if (!noResults) {
                            noResults = document.createElement('div');
                            noResults.className = 'no-results';
                            noResults.innerHTML = '<p>No shopping places found for this city. Please select another city.</p>';
                            shoppingContainer.appendChild(noResults);
                        }
                    } else {
                        // Remove no results message if it exists
                        const noResults = document.querySelector('.no-results');
                        if (noResults) {
                            noResults.remove();
                        }
                    }
                });
            });
            
            // Simple card hover effect without click functionality
            shoppingCards.forEach(card => {
                card.addEventListener('click', function(e) {
                    // No redirect or action on click - just informational
                    const city = this.getAttribute('data-city');
                    const title = this.querySelector('.place-title').textContent;
                    
                    // You can show a simple alert if you want, but no redirect
                    // alert(`This is information about ${title} in ${city}. This is an informational page only.`);
                    
                    // Or you can do nothing - just informational display
                });
            });
        });
    </script>
</body>
</html>