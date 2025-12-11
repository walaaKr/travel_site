<?php
/**
 * API Endpoint: Get All Places (JSON)
 * 
 * Returns all places/destinations as JSON
 * Useful for map integrations or future mobile app
 * 
 * Usage: GET /travel_site/api/get_places.php
 * Response: JSON array of places with coordinates
 */

require_once('../config/db.php');

// Set JSON header
header('Content-Type: application/json');

// Fetch all places
$places_query = "SELECT id, name, category, description, latitude, longitude FROM places ORDER BY name ASC";
$places_result = $conn->query($places_query);

$places = [];
if ($places_result) {
    while ($row = $places_result->fetch_assoc()) {
        // Convert coordinates to floats
        $row['latitude'] = floatval($row['latitude']);
        $row['longitude'] = floatval($row['longitude']);
        $places[] = $row;
    }
}

// Return JSON response
echo json_encode([
    'success' => true,
    'count' => count($places),
    'data' => $places
]);