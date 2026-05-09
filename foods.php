<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pakistani Foods - Culinary Delights from All Regions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Add this if your footer uses Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #d32f2f;
            --secondary-color: #ff9800;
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
        
        .region-filter {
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
        
        .foods-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .food-card {
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .food-card:hover {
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
        
        .food-title {
            font-size: 1.5rem;
            color: var(--dark-color);
            font-weight: 700;
        }
        
        .food-region {
            background-color: var(--primary-color);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .food-description {
            color: #555;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        
        .food-budget {
            display: flex;
            align-items: center;
            color: var(--dark-color);
            font-weight: 600;
            padding-top: 15px;
            border-top: 1px dashed #ddd;
        }
        
        .budget-icon {
            color: var(--secondary-color);
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .budget-value {
            color: var(--primary-color);
            font-size: 1.1rem;
        }
        
        .budget-range {
            font-size: 0.9rem;
            color: #777;
            margin-left: 5px;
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
            .foods-container {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
            
            header h1 {
                font-size: 2.2rem;
            }
        }
        
        @media (max-width: 480px) {
            .foods-container {
                grid-template-columns: 1fr;
            }
            
            .region-filter {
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
            <h1><i class="fas fa-utensils"></i> Pakistani Foods</h1>
            <p>Explore the rich culinary heritage of Pakistan with delicious dishes from all regions - Sindh, Punjab, KPK, Balochistan, Gilgit, and more!</p>
        </div>
    </header>
    
    <main class="container">
        <div class="region-filter" id="regionFilter">
            <button class="filter-btn active" data-region="all">All Regions</button>
            <button class="filter-btn" data-region="sindh">Sindh</button>
            <button class="filter-btn" data-region="punjab">Punjab</button>
            <button class="filter-btn" data-region="kpk">KPK</button>
            <button class="filter-btn" data-region="balochistan">Balochistan</button>
            <button class="filter-btn" data-region="gilgit">Gilgit</button>
            <button class="filter-btn" data-region="kashmir">Kashmir</button>
        </div>
        
        <div class="foods-container" id="foodsContainer">
            <?php
            // Pakistani foods data array
            $foods = [
                [
                    'id' => 1,
                    'title' => 'Biryani',
                    'region' => 'sindh',
                    'image' => 'https://images.unsplash.com/photo-1563379091339-03246963d9d6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Fragrant rice dish cooked with marinated meat (chicken, beef, or mutton), aromatic spices, and saffron. A signature dish of Karachi with variations across Pakistan.',
                    'budget' => 'Medium',
                    'budget_range' => 'Rs. 300 - 800 per plate'
                ],
                [
                    'id' => 2,
                    'title' => 'Nihari',
                    'region' => 'punjab',
                    'image' => 'https://images.unsplash.com/photo-1589302168068-964664d93dc0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Slow-cooked stew of meat, typically beef or lamb, with bone marrow. Served with naan and garnished with ginger, green chilies, and lemon.',
                    'budget' => 'Medium',
                    'budget_range' => 'Rs. 400 - 900 per plate'
                ],
                [
                    'id' => 3,
                    'title' => 'Chapli Kebab',
                    'region' => 'kpk',
                    'image' => 'https://images.unsplash.com/photo-1603360946369-dc9bb6258143?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Spiced minced meat patties, a specialty of Khyber Pakhtunkhwa. Made with ground beef or lamb, tomatoes, onions, and local spices, then shallow-fried.',
                    'budget' => 'Low',
                    'budget_range' => 'Rs. 200 - 500 per plate'
                ],
                [
                    'id' => 4,
                    'title' => 'Sajji',
                    'region' => 'balochistan',
                    'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Whole lamb or chicken marinated in salt and spices, then roasted on skewers over coals. A traditional Balochi dish often served with kaak bread.',
                    'budget' => 'High',
                    'budget_range' => 'Rs. 1500 - 5000 per whole'
                ],
                [
                    'id' => 5,
                    'title' => 'Hunza Pie',
                    'region' => 'gilgit',
                    'image' => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'A nutritious pie made with locally grown wheat, dried fruits, nuts, and apricot oil. Reflects the healthy eating habits of the Hunza Valley people.',
                    'budget' => 'Low',
                    'budget_range' => 'Rs. 150 - 400 per piece'
                ],
                [
                    'id' => 6,
                    'title' => 'Saag with Makki di Roti',
                    'region' => 'punjab',
                    'image' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Mustard greens cooked with spices, served with cornbread. A traditional Punjabi winter dish, often enjoyed with butter and lassi.',
                    'budget' => 'Low',
                    'budget_range' => 'Rs. 200 - 450 per plate'
                ],
                [
                    'id' => 7,
                    'title' => 'Sindhi Biryani',
                    'region' => 'sindh',
                    'image' => 'https://images.unsplash.com/photo-1594041680534-e8c8cdebd659?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Distinct from other biryanis with its addition of potatoes, dried plums (aloo bukhara), and a unique blend of spices. A Karachi specialty.',
                    'budget' => 'Medium',
                    'budget_range' => 'Rs. 350 - 850 per plate'
                ],
                [
                    'id' => 8,
                    'title' => 'Peshawari Charsi Tikka',
                    'region' => 'kpk',
                    'image' => 'https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Succulent pieces of marinated meat, typically beef or lamb, grilled on skewers. Named after "Charsi" (hashish smoker) areas of Peshawar.',
                    'budget' => 'Medium',
                    'budget_range' => 'Rs. 400 - 1000 per plate'
                ],
                [
                    'id' => 9,
                    'title' => 'Rosh',
                    'region' => 'balochistan',
                    'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'A simple yet flavorful mutton or beef soup, slow-cooked with minimal spices to highlight the meat\'s natural flavor. Served with traditional bread.',
                    'budget' => 'Low',
                    'budget_range' => 'Rs. 250 - 600 per bowl'
                ],
                [
                    'id' => 10,
                    'title' => 'Chapshuro',
                    'region' => 'gilgit',
                    'image' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'A meat-filled pastry resembling a calzone, typically filled with minced meat, onions, and local spices. Popular in Gilgit-Baltistan region.',
                    'budget' => 'Low',
                    'budget_range' => 'Rs. 150 - 350 per piece'
                ],
                [
                    'id' => 11,
                    'title' => 'Rogan Josh',
                    'region' => 'kashmir',
                    'image' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'Aromatic lamb curry with deep red color from Kashmiri chilies. Slow-cooked with yogurt, ginger, and fragrant spices like cardamom and cloves.',
                    'budget' => 'Medium',
                    'budget_range' => 'Rs. 400 - 900 per plate'
                ],
                [
                    'id' => 12,
                    'title' => 'Haleem',
                    'region' => 'sindh',
                    'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80',
                    'description' => 'A rich porridge made from wheat, barley, lentils, and meat (usually beef or chicken), slow-cooked for hours. Garnished with fried onions, ginger, and lemon.',
                    'budget' => 'Low',
                    'budget_range' => 'Rs. 200 - 500 per bowl'
                ]
            ];
            
            // Function to display food cards
            function displayFoods($foodsArray) {
                foreach ($foodsArray as $food) {
                    // Map budget to color
                    $budgetClass = strtolower($food['budget']);
                    
                    echo '<div class="food-card" data-region="' . $food['region'] . '">';
                    echo '<img src="' . $food['image'] . '" alt="' . $food['title'] . '" class="card-img">';
                    echo '<div class="card-content">';
                    echo '<div class="card-header">';
                    echo '<h3 class="food-title">' . $food['title'] . '</h3>';
                    echo '<span class="food-region">' . ucfirst($food['region']) . '</span>';
                    echo '</div>';
                    echo '<p class="food-description">' . $food['description'] . '</p>';
                    echo '<div class="food-budget">';
                    echo '<i class="fas fa-money-bill-wave budget-icon"></i>';
                    echo '<span>Budget: </span>';
                    echo '<span class="budget-value">' . $food['budget'] . '</span>';
                    echo '<span class="budget-range">(' . $food['budget_range'] . ')</span>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            }
            
            // Display all foods initially
            displayFoods($foods);
            ?>
        </div>
    </main>
    
    <!-- Remove the internal footer and include footer.php -->
    <?php include_once 'footer.php'; ?>
    
    <!-- Optional: Add Bootstrap JS if needed -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Filter foods by region
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const foodCards = document.querySelectorAll('.food-card');
            const foodsContainer = document.getElementById('foodsContainer');
            
            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    const region = this.getAttribute('data-region');
                    
                    // Filter cards
                    foodCards.forEach(card => {
                        if (region === 'all' || card.getAttribute('data-region') === region) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Check if no results
                    const visibleCards = Array.from(foodCards).filter(card => card.style.display !== 'none');
                    if (visibleCards.length === 0) {
                        // Show no results message
                        let noResults = document.querySelector('.no-results');
                        if (!noResults) {
                            noResults = document.createElement('div');
                            noResults.className = 'no-results';
                            noResults.innerHTML = '<p>No food items found for this region. Please select another region.</p>';
                            foodsContainer.appendChild(noResults);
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
            
            // Add some interactivity to cards
            foodCards.forEach(card => {
                card.addEventListener('click', function() {
                    const region = this.getAttribute('data-region');
                    const title = this.querySelector('.food-title').textContent;
                    alert(`You selected ${title} from ${region.toUpperCase()} region!`);
                });
            });
        });
    </script>
</body>
</html>