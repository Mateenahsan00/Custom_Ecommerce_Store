<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/mailer.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($conn, $_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Please enter a valid email.']);
        exit;
    }

    // Check if duplicate
    $check = $conn->prepare("SELECT id FROM subscribers WHERE email = ?");
    if (!$check) {
        echo json_encode(['success' => false, 'message' => 'System error. Please try again.']);
        exit;
    }
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'You are already subscribed!']);
        $check->close();
        exit;
    }
    $check->close();

    // Insert
    $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'System error. Please try again.']);
        exit;
    }
    $stmt->bind_param("s", $email);
    
    if ($stmt->execute()) {
        $stmt->close();
        
        // 1. Email to Subscriber
        $subject = "Welcome to 3M STORE Newsletter!";
        $body = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; text-align: center;'>
                <h1 style='color: #333;'>3M STORE</h1>
                <h2 style='color: #28a745;'>Subscription Confirmed!</h2>
                <p style='font-size: 16px; color: #555;'>Hello,</p>
                <p style='font-size: 16px; color: #555;'>You have successfully subscribed to the <strong>3M STORE</strong> newsletter. You'll now be the first to know about our new arrivals, exclusive deals, and special offers.</p>
                <div style='margin: 30px 0;'>
                    <a href='" . SITE_URL . "' style='background: #333; color: #fff; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Visit Our Shop</a>
                </div>
                <p style='font-size: 12px; color: #888; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;'>If you didn't mean to subscribe, you can ignore this email or contact our support.<br>&copy; " . date('Y') . " 3M STORE. All rights reserved.</p>
            </div>
        ";
        sendEmail($email, $subject, $body);

        // 2. Notify Admin
        $admin_email = "devolper.expert@gmail.com";
        $subject_admin = "New Newsletter Subscriber - 3M STORE";
        $body_admin = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 10px;'>
                <h2 style='color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px;'>New Newsletter Subscriber</h2>
                <p><strong>Email Address:</strong> " . htmlspecialchars($email) . "</p>
                <p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>
                <div style='margin-top: 20px; text-align: center;'>
                    <a href='" . SITE_URL . "/admin/subscribers.php' style='background: #333; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Manage Subscribers</a>
                </div>
            </div>
        ";
        sendEmail($admin_email, $subject_admin, $body_admin);
        
        echo json_encode(['success' => true, 'message' => 'Successfully joined! Check your email.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
