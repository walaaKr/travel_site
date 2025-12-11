<?php
/**
 * Chatbot Page
 * 
 * Displays conversation history between user and bot
 * User messages displayed on right, bot responses on left
 * Form submits to api/chatbot.php
 * 
 * Conversation stored in conversations table
 * Session ID used to track conversations
 */

session_start();
require_once('../config/db.php');

// Get or create session ID for conversation tracking
if (!isset($_SESSION['conversation_id'])) {
    $_SESSION['conversation_id'] = session_id();
}

$session_id = $_SESSION['conversation_id'];

// Fetch last 10 messages for this conversation
$conversation_query = "SELECT user_message, bot_response, created_at FROM conversations 
                       WHERE session_id = '" . $conn->real_escape_string($session_id) . "' 
                       ORDER BY created_at ASC 
                       LIMIT 10";
$conversation_result = $conn->query($conversation_query);
$messages = [];
if ($conversation_result) {
    while ($row = $conversation_result->fetch_assoc()) {
        $messages[] = $row;
    }
}

include_once('../includes/header.php');
?>

<?php include_once('../includes/navbar.php'); ?>

<section class="chatbot-container" role="main" aria-label="Chat bot section">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h1>Travel Chat Bot</h1>
        <p style="color: #6b7280;">Ask questions about our packages, bookings, or travel tips</p>
    </div>
    
    <!-- Conversation History -->
    <div class="conversation-box" role="region" aria-label="Chat conversation history" aria-live="polite">
        <?php if (empty($messages)): ?>
            <div style="text-align: center; color: #9ca3af; padding: 2rem;">
                <p>No messages yet. Start a conversation!</p>
            </div>
        <?php else: ?>
            <?php foreach ($messages as $msg): ?>
                <!-- User Message -->
                <div class="message user-message" role="article">
                    <div class="user-text" role="img" aria-label="User message">
                        <?php echo htmlspecialchars($msg['user_message']); ?>
                    </div>
                </div>
                
                <!-- Bot Response -->
                <div class="message bot-message" role="article">
                    <div class="bot-text" role="img" aria-label="Bot response">
                        <?php echo htmlspecialchars($msg['bot_response']); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <!-- Chat Form -->
    <form method="POST" action="../api/chatbot.php" class="chatbot-form" novalidate>
        <div class="form-group">
            <label for="message">Your Message *</label>
            <textarea id="message" name="message" required aria-label="Type your message" 
                      placeholder="Ask about packages, bookings, travel tips, etc."></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
    </form>
    
    <div style="margin-top: 2rem; padding: 1.5rem; background: #f0f9f9; border-radius: 0.5rem; border-left: 4px solid var(--color-accent-1);">
        <p style="margin: 0; color: #0f172a;"><strong>💡 Tip:</strong> Try asking about booking packages, contacting support, or our travel destinations!</p>
    </div>
</section>

<?php include_once('../includes/footer.php'); ?>