<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../db/connection.php');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Verify database connection
    if ($connect->connect_error) {
        throw new Exception("Database connection failed: " . $connect->connect_error);
    }

    // First check what columns exist in your users table
    $checkColumns = $connect->query("SHOW COLUMNS FROM users LIKE 'username'");
    $usernameColumnExists = $checkColumns->num_rows > 0;
    
    // Build the query based on actual column names
    $query = "
        SELECT 
            m.product_id,
            m.user_id,
            u.name AS username,
            COALESCE(a.title, 'Unknown Product') AS product_title,
            COALESCE(a.image, 'placeholder.jpg') AS product_image,
            COALESCE(a.artist, 'Unknown Artist') AS product_artist,
            MAX(m.id) AS last_msg_id,
            MAX(m.created_at) AS last_message_time
        FROM chat_messages m
        LEFT JOIN users u ON m.user_id = u.id
        LEFT JOIN artworks a ON m.product_id = a.id
        GROUP BY m.product_id, m.user_id
        ORDER BY last_message_time DESC
        LIMIT 50
    ";

    $stmt = $connect->prepare($query);
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $connect->error);
    }

    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }

    $result = $stmt->get_result();
    $conversations = [];

    while ($row = $result->fetch_assoc()) {
        // Get last message details
        $msgStmt = $connect->prepare("
            SELECT sender, message, file_path, original_filename 
            FROM chat_messages 
            WHERE id = ?
        ");
        $msgStmt->bind_param("i", $row['last_msg_id']);
        $msgStmt->execute();
        $msgResult = $msgStmt->get_result();
        $lastMessage = $msgResult->fetch_assoc();
        
        $messagePreview = $lastMessage['file_path'] 
            ? ($lastMessage['original_filename'] ? "[File]" : "[Attachment]")
            : substr($lastMessage['message'] ?? '', 0, 50);

        $conversations[] = [
            'product_id' => $row['product_id'],
            'user_id' => $row['user_id'],
            'username' => $row['username'] ?? 'Guest',
            'product_title' => $row['product_title'],
            'product_image' => $row['product_image'],
            'product_artist' => $row['product_artist'],
            'last_message_time' => $row['last_message_time'],
            'sender' => $lastMessage['sender'] ?? 'user',
            'message_preview' => $messagePreview
        ];
    }

    echo json_encode([
        'success' => true,
        'conversations' => $conversations,
        'debug' => [
            'query' => $query,
            'username_column_exists' => $usernameColumnExists
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'debug' => [
            'mysql_error' => $connect->error ?? null,
            'backtrace' => debug_backtrace()
        ]
    ]);
}