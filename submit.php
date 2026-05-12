<?php
// Include database configuration
include 'config.php';

session_start(); // Start the session

try {
    // Establish PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Capture form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $persons = $_POST['persons'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];

    // Insert data into database
    $sql = "INSERT INTO contact_form (name, email, phone_number, persons, event_date, event_time) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $email, $phone_number, $persons, $event_date, $event_time]);

    // Set session variable for success message
    $_SESSION['success_message'] = "Form submitted successfully.";

    // Redirect user to the Thank You page
    header('Location: thankyou.html');
    exit();

} catch(PDOException $e) {
    // Handle database errors
    $_SESSION['error_message'] = "Error: " . $e->getMessage();
    header('Location: index.html'); // Redirect back to the form page with an error message
    exit();
}

?>
