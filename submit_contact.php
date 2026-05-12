<?php
// Include database configuration
include 'config.php';

session_start(); // Start the session

// Function to validate reCAPTCHA
function validateRecaptcha($recaptcha_secret, $recaptcha_response) {
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = array(
        'secret' => $recaptcha_secret,
        'response' => $recaptcha_response
    );

    $options = array(
        'http' => array(
            'header' => "Content-type: application/x-www-form-urlencoded\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        )
    );

    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    $json = json_decode($result);

    return $json->success === true;
}

try {
    // Validate reCAPTCHA
    $recaptcha_secret = '6Lc2ytYpAAAAAFmG_gaZ6bu4GssQ027SUQHpL3Pt'; // Replace with your actual secret key
    $recaptcha_response = $_POST['g-recaptcha-response'];

    if (!validateRecaptcha($recaptcha_secret, $recaptcha_response)) {
        throw new Exception("reCAPTCHA verification failed. Please try again.");
    }

    // Establish PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Capture form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    // Insert data into database
    $sql = "INSERT INTO contact_forms (name, email, subject, phone, message) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $email, $subject, $phone, $message]);

    // Send email
    $to = 'laxmipriyagg@gmail.com'; // Replace with your email address
    $subjectEmail = 'New Contact Form Submission';
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";

    $messageEmail = "
    <html>
    <head>
        <title>New Contact Form Submission</title>
    </head>
    <body>
        <h2>New Contact Form Details:</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Subject:</strong> $subject</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Message:</strong> $message</p>
    </body>
    </html>
    ";

    // Use the mail() function to send the email
    if (mail($to, $subjectEmail, $messageEmail, $headers)) {
        $_SESSION['success_message'] = "Form submitted successfully. Email sent.";
    } else {
        $_SESSION['error_message'] = "Failed to send email.";
    }

    // Redirect user to the Thank You page or any other appropriate page
    header('Location: thankyou.html');
    exit();

} catch(PDOException $e) {
    // Handle database errors
    $_SESSION['error_message'] = "Error: " . $e->getMessage();
    header('Location: contact.php'); // Redirect back to the contact page with an error message
    exit();
} catch(Exception $e) {
    // Handle reCAPTCHA validation errors
    $_SESSION['error_message'] = $e->getMessage();
    header('Location: contact.php'); // Redirect back to the contact page with an error message
    exit();
}
?>
