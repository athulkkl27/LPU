<?php
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $seats = htmlspecialchars($_POST['seats']);

    // Prepare the data as a CSV line
    $data = "$name,$email,$phone,$seats\n";

    // Save to a file called bookings.txt (will create if not exists)
    file_put_contents("bookings.txt", $data, FILE_APPEND | LOCK_EX);

    // Show a thank you message
    echo "Thank you for your booking!";
} else {
    echo "Invalid request.";
}
?>