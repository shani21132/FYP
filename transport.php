<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transport Options in Pakistan - Travel Across Cities</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Bootstrap for footer -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1e6b7e;
            --secondary-color: #ff7e00;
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
        
        .type-filter {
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
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .filter-btn:hover, .filter-btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .transport-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .transport-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        
        .transport-card:hover {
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
        
        .transport-title {
            font-size: 1.5rem;
            color: var(--dark-color);
            font-weight: 700;
        }
        
        .transport-type {
            background-color: var(--primary-color);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .transport-description {
            color: #555;
            margin-bottom: 15px;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .transport-details {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 0.9rem;
        }
        
        .detail-item i {
            color: var(--primary-color);
        }
        
        .transport-price {
            display: flex;
            align-items: center;
            color: var(--dark-color);
            font-weight: 600;
            padding-top: 15px;
            border-top: 1px dashed #ddd;
        }
        
        .price-icon {
            color: var(--secondary-color);
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .price-value {
            color: var(--primary-color);
            font-size: 1.1rem;
            font-weight: 700;
        }
        
        .price-range {
            font-size: 0.9rem;
            color: #777;
            margin-left: 5px;
        }
        
        .book-btn {
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            width: 100%;
        }
        
        .book-btn:hover {
            background-color: var(--secondary-color);
        }
        
        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            font-size: 1.2rem;
            color: #777;
        }
        
        /* Main content wrapper to ensure footer stays at bottom */
        main {
            flex: 1;
        }
        
        @media (max-width: 768px) {
            .transport-container {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
            
            header h1 {
                font-size: 2.2rem;
            }
        }
        
        @media (max-width: 480px) {
            .transport-container {
                grid-template-columns: 1fr;
            }
            
            .type-filter {
                justify-content: flex-start;
                overflow-x: auto;
                padding-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><i class="fas fa-bus"></i> Transport in Pakistan</h1>
            <p>Discover various transportation options across Pakistan - from domestic flights to local rickshaws, plan your travel conveniently!</p>
        </div>
    </header>
    
    <main class="container">
        <div class="type-filter" id="typeFilter">
            <button class="filter-btn active" data-type="all">
                <i class="fas fa-layer-group"></i> All Types
            </button>
            <button class="filter-btn" data-type="air">
                <i class="fas fa-plane"></i> Air Travel
            </button>
            <button class="filter-btn" data-type="rail">
                <i class="fas fa-train"></i> Railways
            </button>
            <button class="filter-btn" data-type="road">
                <i class="fas fa-bus"></i> Road Transport
            </button>
            <button class="filter-btn" data-type="local">
                <i class="fas fa-taxi"></i> Local Transport
            </button>
            <button class="filter-btn" data-type="luxury">
                <i class="fas fa-car"></i> Luxury Travel
            </button>
        </div>
        
        <div class="transport-container" id="transportContainer">
            <?php
            // Transport options data array
            $transportOptions = [
                [
                    'id' => 1,
                    'title' => 'Pakistan International Airlines',
                    'type' => 'air',
                    'image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'National flag carrier offering domestic flights to all major cities including Karachi, Lahore, Islamabad, Peshawar, and Quetta.',
                    'details' => ['Domestic Flights', 'Online Booking', 'Major Cities', 'Luggage Allowance'],
                    'price_range' => 'Rs. 8,000 - 25,000',
                    'comfort' => 'High',
                    'travel_time' => '1-3 hours'
                ],
                [
                    'id' => 2,
                    'title' => 'Pakistan Railways',
                    'type' => 'rail',
                    'image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Extensive rail network connecting major cities with various classes: Economy, AC Standard, AC Business, and Sleeper.',
                    'details' => ['Economy to Business Class', 'Sleeper Berths', 'Dining Cars', 'Panoramic Views'],
                    'price_range' => 'Rs. 500 - 5,000',
                    'comfort' => 'Medium-High',
                    'travel_time' => '4-24 hours'
                ],
                [
                    'id' => 3,
                    'title' => 'Daewoo Express',
                    'type' => 'road',
                    'image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Premium bus service with air-conditioned coaches, comfortable seating, and onboard amenities across Pakistan.',
                    'details' => ['AC Coaches', 'WiFi Available', 'Punctual Service', 'Major Routes'],
                    'price_range' => 'Rs. 1,000 - 4,000',
                    'comfort' => 'High',
                    'travel_time' => '4-12 hours'
                ],
                [
                    'id' => 4,
                    'title' => 'Faisal Movers',
                    'type' => 'road',
                    'image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Luxury bus service offering various classes including Business Plus with extra legroom and entertainment.',
                    'details' => ['Business Class', 'Entertainment', 'Meals Included', 'Online Booking'],
                    'price_range' => 'Rs. 1,200 - 5,000',
                    'comfort' => 'High',
                    'travel_time' => '4-12 hours'
                ],
                [
                    'id' => 5,
                    'title' => 'Local Rickshaw',
                    'type' => 'local',
                    'image' => 'https://images.unsplash.com/photo-1560763023-ad1e6145b2c5?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Three-wheeled auto rickshaws for short-distance travel within cities. Negotiate fare before ride.',
                    'details' => ['City Travel', 'Short Distance', 'Economical', 'Available Everywhere'],
                    'price_range' => 'Rs. 50 - 300',
                    'comfort' => 'Low',
                    'travel_time' => '10-60 minutes'
                ],
                [
                    'id' => 6,
                    'title' => 'Careem & Uber',
                    'type' => 'local',
                    'image' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Ride-hailing services available in major cities with various vehicle options: Economy, Comfort, and Go.',
                    'details' => ['App Based', 'Multiple Options', 'Cash/Card Payment', 'GPS Tracking'],
                    'price_range' => 'Rs. 100 - 2,000',
                    'comfort' => 'Medium-High',
                    'travel_time' => '10-120 minutes'
                ],
                [
                    'id' => 7,
                    'title' => 'Private Car Rental',
                    'type' => 'luxury',
                    'image' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Self-drive or chauffeur-driven car rentals available for daily or weekly basis across major cities.',
                    'details' => ['Self-Drive Option', 'Chauffeur Service', 'Various Models', 'Flexible Duration'],
                    'price_range' => 'Rs. 3,000 - 15,000/day',
                    'comfort' => 'High',
                    'travel_time' => 'Flexible'
                ],
                [
                    'id' => 8,
                    'title' => 'Domestic Helicopter Services',
                    'type' => 'air',
                    'image' => 'https://images.unsplash.com/photo-1518091043644-c1d4457512c6?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Helicopter services for remote areas like Northern Pakistan, Skardu, and Gilgit for tourism and emergency.',
                    'details' => ['Remote Areas', 'Scenic Flights', 'Quick Access', 'Tour Packages'],
                    'price_range' => 'Rs. 50,000 - 200,000',
                    'comfort' => 'Very High',
                    'travel_time' => '1-3 hours'
                ],
                [
                    'id' => 9,
                    'title' => 'Local Taxi/Cab',
                    'type' => 'local',
                    'image' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Traditional taxi services available at stands or hailed on roads. Usually yellow or black & yellow colored.',
                    'details' => ['Meter/Non-Meter', 'City-Wide', '24/7 Available', 'Shared Options'],
                    'price_range' => 'Rs. 150 - 1,500',
                    'comfort' => 'Medium',
                    'travel_time' => '15-90 minutes'
                ],
                [
                    'id' => 10,
                    'title' => 'Luxury Coach Tours',
                    'type' => 'luxury',
                    'image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Premium guided tours with luxury coaches for Northern Areas and tourist destinations across Pakistan.',
                    'details' => ['Guided Tours', 'Luxury Coaches', 'Accommodation Included', 'Tour Packages'],
                    'price_range' => 'Rs. 20,000 - 100,000',
                    'comfort' => 'Very High',
                    'travel_time' => 'Multi-Day'
                ],
                [
                    'id' => 11,
                    'title' => 'Metro Bus Services',
                    'type' => 'local',
                    'image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'BRT systems in major cities like Lahore, Islamabad, and Multan with dedicated lanes and modern stations.',
                    'details' => ['Dedicated Lanes', 'Affordable', 'Frequent Service', 'Eco-Friendly'],
                    'price_range' => 'Rs. 20 - 100',
                    'comfort' => 'Medium',
                    'travel_time' => '15-60 minutes'
                ],
                [
                    'id' => 12,
                    'title' => 'Motorcycle Rickshaw',
                    'type' => 'local',
                    'image' => 'https://images.unsplash.com/photo-1560763023-ad1e6145b2c5?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Small three-wheeled vehicles, economical for short distances in congested areas and narrow streets.',
                    'details' => ['Very Economical', 'Narrow Streets', 'Short Distance', 'Quick Travel'],
                    'price_range' => 'Rs. 30 - 200',
                    'comfort' => 'Low',
                    'travel_time' => '10-45 minutes'
                ]
            ];
            
            // Function to display transport cards
            function displayTransport($transportArray) {
                foreach ($transportArray as $transport) {
                    echo '<div class="transport-card" data-type="' . $transport['type'] . '" onclick="selectTransport(' . $transport['id'] . ', \'' . htmlspecialchars($transport['title']) . '\', \'' . $transport['type'] . '\')">';
                    echo '<img src="' . $transport['image'] . '" alt="' . $transport['title'] . '" class="card-img">';
                    echo '<div class="card-content">';
                    echo '<div class="card-header">';
                    echo '<h3 class="transport-title">' . $transport['title'] . '</h3>';
                    echo '<span class="transport-type">' . ucfirst($transport['type']) . '</span>';
                    echo '</div>';
                    echo '<p class="transport-description">' . $transport['description'] . '</p>';
                    
                    // Display details
                    echo '<div class="transport-details">';
                    foreach ($transport['details'] as $detail) {
                        echo '<div class="detail-item"><i class="fas fa-check-circle"></i> ' . $detail . '</div>';
                    }
                    echo '</div>';
                    
                    // Additional info
                    echo '<div class="transport-details">';
                    echo '<div class="detail-item"><i class="fas fa-couch"></i> Comfort: ' . $transport['comfort'] . '</div>';
                    echo '<div class="detail-item"><i class="fas fa-clock"></i> Travel Time: ' . $transport['travel_time'] . '</div>';
                    echo '</div>';
                    
                    echo '<div class="transport-price">';
                    echo '<i class="fas fa-money-bill-wave price-icon"></i>';
                    echo '<span>Price: </span>';
                    echo '<span class="price-value">' . $transport['price_range'] . '</span>';
                    echo '</div>';
                    
                    echo '<button class="book-btn" onclick="event.stopPropagation(); selectTransport(' . $transport['id'] . ', \'' . htmlspecialchars($transport['title']) . '\', \'' . $transport['type'] . '\')">';
                    echo '<i class="fas fa-calendar-check"></i> Plan Trip with this Transport';
                    echo '</button>';
                    
                    echo '</div>';
                    echo '</div>';
                }
            }
            
            // Display all transport options initially
            displayTransport($transportOptions);
            ?>
        </div>
    </main>
    
    <!-- Include footer.php -->
    <?php include_once 'footer.php'; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Function to handle transport selection and redirect
        function selectTransport(id, title, type) {
            // Store transport selection in localStorage or sessionStorage
            localStorage.setItem('selectedTransport', JSON.stringify({
                id: id,
                title: title,
                type: type
            }));
            
            // Redirect to create_trip.php
            window.location.href = 'create_trip.php?transport_id=' + id + '&transport_name=' + encodeURIComponent(title) + '&transport_type=' + type;
        }
        
        // Filter transport by type
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const transportCards = document.querySelectorAll('.transport-card');
            const transportContainer = document.getElementById('transportContainer');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const type = this.getAttribute('data-type');
                    
                    // Filter cards
                    transportCards.forEach(card => {
                        if (type === 'all' || card.getAttribute('data-type') === type) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Check if no results
                    const visibleCards = Array.from(transportCards).filter(card => card.style.display !== 'none');
                    if (visibleCards.length === 0) {
                        // Show no results message
                        let noResults = document.querySelector('.no-results');
                        if (!noResults) {
                            noResults = document.createElement('div');
                            noResults.className = 'no-results';
                            noResults.innerHTML = '<p>No transport options found for this category. Please select another category.</p>';
                            transportContainer.appendChild(noResults);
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
        });
    </script>
</body>
</html>