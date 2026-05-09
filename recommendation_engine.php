<?php
// recommendation_engine.php
require_once 'connection.php';

class TripRecommendationEngine {
    private $conn;
    private $user_id;
    
    public function __construct($conn, $user_id) {
        $this->conn = $conn;
        $this->user_id = $user_id;
    }
    
    // Get user preferences based on travel history
    public function getUserPreferences() {
        $preferences = [
            'preferred_category' => 'mountains',
            'avg_budget' => 1500.00,
            'avg_duration' => 5,
            'favorite_season' => 'summer'
        ];
        
        // Get user's most visited category from trips
        $category_query = $this->conn->query("
            SELECT category, COUNT(*) as count 
            FROM trips 
            WHERE user_id = {$this->user_id} 
            GROUP BY category 
            ORDER BY count DESC 
            LIMIT 1
        ");
        
        if ($category_query && $category_query->num_rows > 0) {
            $category_data = $category_query->fetch_assoc();
            $preferences['preferred_category'] = $category_data['category'];
        }
        
        // Get average budget from trips
        $budget_query = $this->conn->query("
            SELECT AVG(budget) as avg_budget 
            FROM trips 
            WHERE user_id = {$this->user_id} AND budget > 0
        ");
        
        if ($budget_query && $budget_query->num_rows > 0) {
            $budget_data = $budget_query->fetch_assoc();
            $preferences['avg_budget'] = $budget_data['avg_budget'] ?: 1500.00;
        }
        
        // Get average duration
        $duration_query = $this->conn->query("
            SELECT AVG(DATEDIFF(end_date, start_date) + 1) as avg_duration 
            FROM trips 
            WHERE user_id = {$this->user_id} AND start_date IS NOT NULL AND end_date IS NOT NULL
        ");
        
        if ($duration_query && $duration_query->num_rows > 0) {
            $duration_data = $duration_query->fetch_assoc();
            $preferences['avg_duration'] = round($duration_data['avg_duration']) ?: 5;
        }
        
        return $preferences;
    }
    
    // Get current season
    private function getCurrentSeason() {
        $month = date('n');
        if ($month >= 3 && $month <= 5) return 'spring';
        if ($month >= 6 && $month <= 8) return 'summer';
        if ($month >= 9 && $month <= 11) return 'autumn';
        return 'winter';
    }
    
    // Calculate recommendation score for a trip
    private function calculateScore($trip, $preferences, $current_season) {
        $score = 0;
        
        // Category match (40 points)
        if ($trip['category'] == $preferences['preferred_category']) {
            $score += 40;
        }
        
        // Budget match (30 points)
        $user_budget = $preferences['avg_budget'];
        if ($user_budget >= $trip['min_budget'] && $user_budget <= $trip['max_budget']) {
            $score += 30;
        } else {
            // Partial points for close budget
            $budget_diff = min(
                abs($user_budget - $trip['min_budget']),
                abs($user_budget - $trip['max_budget'])
            );
            if ($budget_diff <= 500) {
                $score += 20 - ($budget_diff / 25);
            }
        }
        
        // Duration match (20 points)
        $duration_diff = abs($trip['duration'] - $preferences['avg_duration']);
        if ($duration_diff <= 2) {
            $score += 20;
        } else if ($duration_diff <= 4) {
            $score += 15 - $duration_diff;
        }
        
        // Season match (10 points)
        if ($trip['season'] == $current_season || $trip['season'] == 'all') {
            $score += 10;
        }
        
        // Popularity bonus (up to 10 points)
        $score += min($trip['popularity'] / 10, 10);
        
        return $score;
    }
    
    // Get recommended trips with filters
    public function getRecommendedTrips($filters = []) {
        $preferences = $this->getUserPreferences();
        $current_season = $this->getCurrentSeason();
        
        // Base query
        $query = "SELECT * FROM recommended_trips WHERE 1=1";
        $params = [];
        $types = "";
        
        // Apply filters
        if (!empty($filters['category'])) {
            $query .= " AND category = ?";
            $params[] = $filters['category'];
            $types .= "s";
        }
        
        if (!empty($filters['min_budget'])) {
            $query .= " AND max_budget >= ?";
            $params[] = $filters['min_budget'];
            $types .= "d";
        }
        
        if (!empty($filters['max_budget'])) {
            $query .= " AND min_budget <= ?";
            $params[] = $filters['max_budget'];
            $types .= "d";
        }
        
        if (!empty($filters['duration'])) {
            $query .= " AND duration BETWEEN ? AND ?";
            $params[] = max(1, $filters['duration'] - 2);
            $params[] = $filters['duration'] + 2;
            $types .= "ii";
        }
        
        if (!empty($filters['season']) && $filters['season'] != 'all') {
            $query .= " AND (season = ? OR season = 'all')";
            $params[] = $filters['season'];
            $types .= "s";
        }
        
        if (!empty($filters['search'])) {
            $query .= " AND (title LIKE ? OR city LIKE ? OR country LIKE ? OR description LIKE ?)";
            $search_term = "%{$filters['search']}%";
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
            $types .= "ssss";
        }
        
        // Execute query
        $stmt = $this->conn->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        
        $trips = [];
        while ($trip = $result->fetch_assoc()) {
            $trip['recommendation_score'] = $this->calculateScore($trip, $preferences, $current_season);
            $trip['recommendation_reason'] = $this->generateRecommendationReason($trip, $preferences, $current_season);
            $trips[] = $trip;
        }
        
        // Sort by recommendation score
        usort($trips, function($a, $b) {
            return $b['recommendation_score'] - $a['recommendation_score'];
        });
        
        return $trips;
    }
    
    // Generate human-readable recommendation reason
    private function generateRecommendationReason($trip, $preferences, $current_season) {
        $reasons = [];
        
        if ($trip['category'] == $preferences['preferred_category']) {
            $reasons[] = "matches your preferred " . $trip['category'] . " category";
        }
        
        $user_budget = $preferences['avg_budget'];
        if ($user_budget >= $trip['min_budget'] && $user_budget <= $trip['max_budget']) {
            $reasons[] = "fits your average budget";
        }
        
        if (abs($trip['duration'] - $preferences['avg_duration']) <= 2) {
            $reasons[] = "matches your preferred trip length";
        }
        
        if ($trip['season'] == $current_season || $trip['season'] == 'all') {
            $reasons[] = "perfect for " . $current_season . " season";
        }
        
        if (empty($reasons)) {
            return "Popular destination with great reviews";
        }
        
        return "Recommended because it " . implode(", ", $reasons);
    }
}
?>