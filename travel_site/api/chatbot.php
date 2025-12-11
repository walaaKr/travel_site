<?php
/**
 * Chatbot API Handler
 * 
 * Server-side chatbot logic with fallback rules
 * 
 * Features:
 * 1. Checks for external AI API key (OpenAI/Anthropic)
 * 2. Falls back to rule-based responses if no key
 * 3. Saves all conversations to database
 * 4. No client-side processing (pure server-side)
 * 
 * To enable AI integration:
 * - Create config/api_key.txt with your OpenAI API key
 * - Or set environment variable: AI_API_KEY=sk-...
 * 
 * Rule-based responses include:
 * - "book" → Link to packages page
 * - "contact" / "support" → Contact info
 * - Default → Friendly travel response
 */

session_start();
require_once('../config/db.php');

// Ensure conversations table exists
$create_table_query = "CREATE TABLE IF NOT EXISTS conversations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100),
    user_message TEXT NOT NULL,
    bot_response TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create_table_query);

// Get user message
$user_message = trim($_POST['message'] ?? '');

if (empty($user_message)) {
    header('Location: ../pages/chatbot.php');
    exit();
}

// Get session ID
$session_id = $_SESSION['conversation_id'] ?? session_id();
$_SESSION['conversation_id'] = $session_id;

// ===== GENERATE BOT RESPONSE =====
$bot_response = '';

// 1. Try to use external AI API (if configured)
$use_external_api = false;
$api_key = '';

// Check for API key in file
if (file_exists('../config/api_key.txt')) {
    $api_key = trim(file_get_contents('../config/api_key.txt'));
    if (!empty($api_key)) {
        $use_external_api = true;
    }
}

// Check environment variable
if (empty($api_key) && !empty($_ENV['AI_API_KEY'])) {
    $api_key = $_ENV['AI_API_KEY'];
    $use_external_api = true;
}

if ($use_external_api && !empty($api_key)) {
    // ===== EXTERNAL API CALL (EXAMPLE: OPENAI) =====
    // UNCOMMENT to enable - requires valid API key
    /*
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/chat/completions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Authorization: Bearer " . $api_key
    ]);
    
    $payload = json_encode([
        "model" => "gpt-3.5-turbo",
        "messages" => [
            ["role" => "system", "content" => "You are a helpful travel assistant for Voyagely. Answer questions about travel packages, bookings, and destinations. Be concise and friendly."],
            ["role" => "user", "content" => $user_message]
        ],
        "temperature" => 0.7,
        "max_tokens" => 150
    ]);
    
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code === 200) {
        $data = json_decode($response, true);
        if (isset($data['choices'][0]['message']['content'])) {
            $bot_response = $data['choices'][0]['message']['content'];
        } else {
            $bot_response = "I'm having trouble understanding that. Could you rephrase?";
        }
    } else {
        $bot_response = "API error. Using fallback response...";
    }
    */
    
    // For now, fall through to rule-based system
}

// 2. Rule-based Fallback (if API not used or failed)
if (empty($bot_response)) {
    $message_lower = strtolower($user_message);
    
    if (strpos($message_lower, 'book') !== false || strpos($message_lower, 'booking') !== false) {
        $bot_response = "Great! You're interested in booking. Visit our Packages page to browse available travel packages. You can select a package and complete your booking after logging in. Need help? Visit our Contact page.";
    } 
    elseif (strpos($message_lower, 'contact') !== false || strpos($message_lower, 'support') !== false) {
        $bot_response = "You can reach our support team via the Contact page (link in navigation). We typically respond within 24 hours. Alternatively, visit our About page for more information.";
    } 
    elseif (strpos($message_lower, 'hello') !== false || strpos($message_lower, 'hi') !== false) {
        $bot_response = "Hello! Welcome to Voyagely. I'm here to help you explore amazing travel destinations. Ask me about our packages, bookings, or destinations!";
    } 
    elseif (strpos($message_lower, 'price') !== false || strpos($message_lower, 'cost') !== false) {
        $bot_response = "Our travel packages range from $899 to $1,499+ depending on destination and duration. Visit our Packages page to see detailed pricing and inclusions for each destination.";
    } 
    elseif (strpos($message_lower, 'destination') !== false || strpos($message_lower, 'where') !== false) {
        $bot_response = "We offer packages to amazing destinations including Morocco (Sahara Desert), Greece, Switzerland (Alps), and more! Check our Packages page or Explore Map to discover all available locations.";
    }
    else {
        $bot_response = "That's a great question! For specific information, please visit our Packages page, Explore Map, or Contact page. Our team can provide personalized recommendations for your next adventure!";
    }
}

// ===== SAVE TO DATABASE =====
$insert_query = "INSERT INTO conversations (session_id, user_message, bot_response) VALUES (
    '" . $conn->real_escape_string($session_id) . "',
    '" . $conn->real_escape_string($user_message) . "',
    '" . $conn->real_escape_string($bot_response) . "'
)";

$conn->query($insert_query);

// ===== REDIRECT BACK TO CHATBOT PAGE =====
header('Location: ../pages/chatbot.php');
exit();