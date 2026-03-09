<?php
/**
 * CANDLELIGHT FOUNDATION - FORM PROCESSOR
 * Backend Form Handling with Validation and Email Sending
 */

// Security headers
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// CORS (adjust for production)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Configuration
define('SITE_EMAIL', 'info@candlelightspecialneeds.org');
define('SITE_NAME', 'Candlelight Foundation');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Response function
function sendResponse($success, $message, $data = []) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Validation functions
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return strlen($phone) >= 10 && strlen($phone) <= 15;
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// CSRF Protection (simple implementation)
function validateCSRF($token) {
    // In production, implement proper CSRF validation
    return true;
}

// Rate limiting (simple implementation)
function checkRateLimit($ip) {
    $file = sys_get_temp_dir() . '/rate_limit_' . md5($ip) . '.txt';
    
    if (file_exists($file)) {
        $data = json_decode(file_get_contents($file), true);
        $count = $data['count'] ?? 0;
        $time = $data['time'] ?? time();
        
        // Allow 5 submissions per hour
        if (time() - $time < 3600 && $count >= 5) {
            return false;
        }
        
        if (time() - $time >= 3600) {
            $count = 0;
            $time = time();
        }
        
        $count++;
    } else {
        $count = 1;
        $time = time();
    }
    
    file_put_contents($file, json_encode(['count' => $count, 'time' => $time]));
    return true;
}

// Email sending function
function sendEmail($to, $subject, $body, $replyTo = null) {
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . SITE_NAME . ' <' . SITE_EMAIL . '>',
    ];
    
    if ($replyTo) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }
    
    return mail($to, $subject, $body, implode("\r\n", $headers));
}

// Email templates
function getContactEmailTemplate($data) {
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%); color: white; padding: 30px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; }
            .field { margin-bottom: 15px; }
            .label { font-weight: bold; color: #1A237E; }
            .value { margin-top: 5px; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>New Contact Form Submission</h1>
            </div>
            <div class='content'>
                <div class='field'>
                    <div class='label'>Name:</div>
                    <div class='value'>{$data['name']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Email:</div>
                    <div class='value'>{$data['email']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Phone:</div>
                    <div class='value'>{$data['phone']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Subject:</div>
                    <div class='value'>{$data['subject']}</div>
                </div>
                <div class='field'>
                    <div class='label'>Message:</div>
                    <div class='value'>" . nl2br($data['message']) . "</div>
                </div>
            </div>
            <div class='footer'>
                <p>This email was sent from the Candlelight Foundation contact form</p>
                <p>&copy; " . date('Y') . " Candlelight Foundation. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    ";
}

function getAutoReplyTemplate($name) {
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #FFA726 0%, #FB8C00 100%); color: white; padding: 30px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            .button { display: inline-block; padding: 15px 30px; background: #FFA726; color: white; text-decoration: none; border-radius: 50px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Thank You for Contacting Us!</h1>
            </div>
            <div class='content'>
                <p>Dear $name,</p>
                <p>Thank you for reaching out to Candlelight Foundation for Children with Special Needs.</p>
                <p>We have received your message and our team will review it carefully. We strive to respond to all inquiries within 24 hours.</p>
                <p>In the meantime, feel free to explore our website to learn more about our programs and services:</p>
                <div style='text-align: center;'>
                    <a href='https://candlelightspecialneeds.org/' class='button'>Visit Our Website</a>
                </div>
                <p>If your matter is urgent, please call us at:</p>
                <p><strong>Nigeria:</strong> +234 704 532 0659<br>
                <strong>USA:</strong> +1 307 220 9397</p>
                <p>Warm regards,<br>
                <strong>The Candlelight Foundation Team</strong></p>
            </div>
            <div class='footer'>
                <p>&copy; " . date('Y') . " Candlelight Foundation. All rights reserved.</p>
                <p>8B Fola Osibo Rd, Lekki Phase 1, Lagos, Nigeria</p>
            </div>
        </div>
    </body>
    </html>
    ";
}

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid request method');
}

// Get client IP
$clientIP = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

// Check rate limit
if (!checkRateLimit($clientIP)) {
    sendResponse(false, 'Too many requests. Please try again later.');
}

// Get form type
$formType = $_POST['form_type'] ?? '';

// Process based on form type
switch ($formType) {
    case 'contact':
        // Validate required fields
        $required = ['name', 'email', 'phone', 'subject', 'message'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                sendResponse(false, "Field '$field' is required");
            }
        }
        
        // Sanitize inputs
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        $phone = sanitizeInput($_POST['phone']);
        $subject = sanitizeInput($_POST['subject']);
        $message = sanitizeInput($_POST['message']);
        
        // Validate email
        if (!validateEmail($email)) {
            sendResponse(false, 'Invalid email address');
        }
        
        // Validate phone
        if (!validatePhone($phone)) {
            sendResponse(false, 'Invalid phone number');
        }
        
        // Prepare data
        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subject' => $subject,
            'message' => $message
        ];
        
        // Send email to site
        $emailSent = sendEmail(
            SITE_EMAIL,
            'New Contact Form Submission - ' . $subject,
            getContactEmailTemplate($data),
            $email
        );
        
        if (!$emailSent) {
            sendResponse(false, 'Failed to send email. Please try again.');
        }
        
        // Send auto-reply to user
        sendEmail(
            $email,
            'Thank you for contacting Candlelight Foundation',
            getAutoReplyTemplate($name)
        );
        
        // Log submission (optional)
        $logFile = __DIR__ . '/logs/contact_submissions.log';
        if (is_writable(dirname($logFile))) {
            file_put_contents(
                $logFile,
                date('Y-m-d H:i:s') . " | $name | $email | $phone | $subject\n",
                FILE_APPEND
            );
        }
        
        sendResponse(true, 'Your message has been sent successfully!');
        break;
        
    case 'donation':
        // Validate required fields
        $required = ['name', 'email', 'phone', 'amount'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                sendResponse(false, "Field '$field' is required");
            }
        }
        
        // Sanitize inputs
        $name = sanitizeInput($_POST['name']);
        $email = sanitizeInput($_POST['email']);
        $phone = sanitizeInput($_POST['phone']);
        $amount = floatval($_POST['amount']);
        
        // Validate email
        if (!validateEmail($email)) {
            sendResponse(false, 'Invalid email address');
        }
        
        // Validate amount
        if ($amount <= 0) {
            sendResponse(false, 'Invalid donation amount');
        }
        
        // In production, integrate with payment gateway here
        // For now, just send notification email
        
        $donationEmail = "
        <!DOCTYPE html>
        <html>
        <body>
            <h2>New Donation Submission</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Amount:</strong> ₦" . number_format($amount, 2) . "</p>
            <p><strong>Date:</strong> " . date('Y-m-d H:i:s') . "</p>
        </body>
        </html>
        ";
        
        sendEmail(
            SITE_EMAIL,
            'New Donation Submission - ₦' . number_format($amount, 2),
            $donationEmail,
            $email
        );
        
        sendResponse(true, 'Thank you for your generous donation!', [
            'amount' => $amount,
            'currency' => 'NGN'
        ]);
        break;
        
    case 'newsletter':
        // Validate email
        $email = sanitizeInput($_POST['email'] ?? '');
        
        if (!validateEmail($email)) {
            sendResponse(false, 'Invalid email address');
        }
        
        // In production, integrate with email marketing service
        // For now, just add to a file
        $subscribersFile = __DIR__ . '/data/newsletter_subscribers.txt';
        if (is_writable(dirname($subscribersFile))) {
            file_put_contents(
                $subscribersFile,
                date('Y-m-d H:i:s') . " | $email\n",
                FILE_APPEND
            );
        }
        
        sendResponse(true, 'Successfully subscribed to newsletter!');
        break;
        
    default:
        sendResponse(false, 'Invalid form type');
}
