<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Format data
    $data = "Name: $name | Email: $email | Password: $password" . PHP_EOL;

    // Save to text file
    $file = "data.txt";
    file_put_contents($file, $data, FILE_APPEND | LOCK_EX);

    echo "<h3>Registration Successful!</h3>";
    echo "<p>Thank you, $name. Your data has been saved.</p>";
}
?>
