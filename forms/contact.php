<?php
  /**
  * Formspree Contact Form Handler
  * This implementation uses Formspree for email delivery
  */

  // Formspree endpoint
  $formspree_url = 'https://formspree.io/f/xwpryrvq'; // Replace with your Formspree form ID

  // Check if form was submitted
  if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Validate required fields
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
      echo 'All fields are required.';
      exit;
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo 'Invalid email format.';
      exit;
    }

    // Prepare data for Formspree
    $data = array(
      'name' => $name,
      'email' => $email,
      'subject' => $subject,
      'message' => $message
    );

    // Initialize cURL
    $ch = curl_init($formspree_url);

    // Set cURL options
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
      'Content-Type: application/x-www-form-urlencoded',
      'Accept: application/json'
    ));

    // Execute the request
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    // Close cURL
    curl_close($ch);

    // Check if the request was successful
    if ($http_code == 200) {
      echo 'OK';
    } else {
      echo 'Failed to send message. Please try again later.';
    }

  } else {
    echo 'Invalid request method.';
  }
?>
