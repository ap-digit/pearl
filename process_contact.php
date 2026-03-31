<?php
// Contact Form Processing Script for Pearl Marble
// This script handles form submissions and sends emails

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set content type to JSON for AJAX requests
header('Content-Type: application/json');

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to validate email
function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

try {
    // Get and sanitize form data
    $name = isset($_POST['name']) ? sanitize_input($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? sanitize_input($_POST['phone']) : '';
    $subject = isset($_POST['subject']) ? sanitize_input($_POST['subject']) : '';
    $message = isset($_POST['message']) ? sanitize_input($_POST['message']) : '';
    $project_type = isset($_POST['project_type']) ? sanitize_input($_POST['project_type']) : '';
    $budget = isset($_POST['budget']) ? sanitize_input($_POST['budget']) : '';
    
    // Auto-generate subject if not provided
    if (empty($subject)) {
        $subject = "Contact Form Inquiry from " . $name;
    }
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($message)) {
        throw new Exception('Please fill in all required fields.');
    }
    
    // Validate email format
    if (!is_valid_email($email)) {
        throw new Exception('Please enter a valid email address.');
    }
    
    // Set recipient email (change this to your actual email)
    $to = 'contact@pearlmarble.in';
    
    // Set email subject
    $email_subject = "New Contact Form Submission: $subject";
    
    // Build email body
    $email_body = "You have received a new contact form submission from the Pearl Marble website.\n\n";
    $email_body .= "Details:\n";
    $email_body .= "Name: $name\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Phone: " . ($phone ?: 'Not provided') . "\n";
    $email_body .= "Subject: $subject\n";
    $email_body .= "Project Type: " . ($project_type ?: 'Not specified') . "\n";
    $email_body .= "Budget Range: " . ($budget ?: 'Not specified') . "\n\n";
    $email_body .= "Message:\n$message\n\n";
    $email_body .= "---\n";
    $email_body .= "This email was sent from the contact form on pearlmarble.com\n";
    $email_body .= "Submitted on: " . date('Y-m-d H:i:s') . "\n";
    $email_body .= "IP Address: " . $_SERVER['REMOTE_ADDR'] . "\n";
    
    // Email headers
    $headers = array();
    $headers[] = "From: $name <$email>";
    $headers[] = "Reply-To: $email";
    $headers[] = "X-Mailer: PHP/" . phpversion();
    $headers[] = "MIME-Version: 1.0";
    $headers[] = "Content-Type: text/plain; charset=UTF-8";
    
    // Send email
    $mail_sent = mail($to, $email_subject, $email_body, implode("\r\n", $headers));
    
    if (!$mail_sent) {
        throw new Exception('Failed to send email. Please try again later.');
    }
    
    // Send confirmation email to user (optional)
    $user_subject = "Thank you for contacting Pearl Marble";
    $user_body = "Dear $name,\n\n";
    $user_body .= "Thank you for contacting Pearl Marble. We have received your message and will get back to you within 24-48 hours.\n\n";
    $user_body .= "Your message details:\n";
    if (!empty($subject) && $subject !== "Contact Form Inquiry from " . $name) {
        $user_body .= "Subject: $subject\n";
    }
    $user_body .= "Message: $message\n\n";
    $user_body .= "If you have any urgent queries, please call us at:\n";
    $user_body .= "+91 97429 00555 or +91 97427 00222\n\n";
    $user_body .= "Best regards,\n";
    $user_body .= "Team Pearl Marble\n";
    $user_body .= "contact@pearlmarble.in\n";
    $user_body .= "+91 97429 00555\n\n";
    $user_body .= "---\n";
    $user_body .= "Pearl Marble\n";
    $user_body .= "82/1 Harapanahalli Village, Jigani Hobli, Anekal Taluk, Jigani, Bengaluru, Karnataka 560105";
    
    $user_headers = array();
    $user_headers[] = "From: Pearl Marble <contact@pearlmarble.in>";
    $user_headers[] = "Reply-To: contact@pearlmarble.in";
    $user_headers[] = "X-Mailer: PHP/" . phpversion();
    $user_headers[] = "MIME-Version: 1.0";
    $user_headers[] = "Content-Type: text/plain; charset=UTF-8";
    
    // Send confirmation email to user
    mail($email, $user_subject, $user_body, implode("\r\n", $user_headers));
    
    // Log the contact form submission (optional)
    $log_entry = date('Y-m-d H:i:s') . " | Name: $name | Email: $email | Subject: $subject | IP: " . $_SERVER['REMOTE_ADDR'] . "\n";
    file_put_contents('contact_log.txt', $log_entry, FILE_APPEND | LOCK_EX);
    
    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Thank you for your message! We will get back to you within 24-48 hours.'
    ]);
    
} catch (Exception $e) {
    // Return error response
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} catch (Error $e) {
    // Return system error response
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An unexpected error occurred. Please try again later.'
    ]);
    
    // Log the error (in production, you might want to log to a proper logging system)
    error_log("Contact form error: " . $e->getMessage());
}
?>
