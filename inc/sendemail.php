<?php
/**
 * ITO Holidays - Custom Form Processor (Option B)
 * This script processes form submissions and sends an email to the administrator.
 * It replaces the missing backend script from the previous developer.
 */

// Only process POST requests.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Sanitize and collect the inputs
    $name = strip_tags(trim($_POST["name"]));
    $name = str_replace(array("\r","\n"),array(" "," "),$name);
    
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $phone = strip_tags(trim($_POST["phone"]));
    
    // User physical location input (replaces the 3-city dropdown)
    $city = strip_tags(trim($_POST["city"]));
    
    $package = isset($_POST["package"]) ? trim($_POST["package"]) : "General Inquiry";
    $travel_date = isset($_POST["travel_date"]) ? trim($_POST["travel_date"]) : "Not Specified";
    $message = trim($_POST["message"]);

    // 2. Validate essential fields
    if ( empty($name) || empty($city) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Bad request / validation failed
        http_response_code(400);
        echo "Please complete all required fields cleanly and try again.";
        exit;
    }

    // 3. Set the recipient email and subject
    $recipient = "info@itoholidays.com"; // Replace with your actual email address
    $subject = "New Lead from ITO Holidays Website: $name";

    // 4. Build the email body
    $email_content = "New Booking Inquiry / Contact Message\n\n";
    $email_content .= "Name: $name\n";
    $email_content .= "Email: $email\n";
    $email_content .= "Phone: $phone\n";
    $email_content .= "City: $city\n";
    $email_content .= "Package/Interest: $package\n";
    $email_content .= "Travel Date: $travel_date\n\n";
    $email_content .= "Message/Details:\n$message\n";

    // 5. Build the email headers
    $email_headers = "From: $name <$email>\r\n";
    $email_headers .= "Reply-To: $email\r\n";
    $email_headers .= "MIME-Version: 1.0\r\n";
    $email_headers .= "Content-Type: text/plain; charset=utf-8\r\n";

    // 6. Send the email using PHP's native mail() function
    if (mail($recipient, $subject, $email_content, $email_headers)) {
        // Set a 200 (okay) response code.
        http_response_code(200);
        echo "Thank You! Your request has been sent successfully.";
    } else {
        // Set a 500 (internal server error) response code.
        http_response_code(500);
        echo "Oops! Something went wrong and we couldn't send your message. Please call us directly.";
    }

} else {
    // Not a POST request, set a 403 (forbidden) response code.
    http_response_code(403);
    echo "There was a problem with your submission, please try again.";
}
?>
