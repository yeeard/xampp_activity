<?php
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO feedback (name, email, message) VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        header("Location: read.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html>
<body>

<h2>Submit Feedback</h2>
<form method="post" action="create.php">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Feedback: <textarea name="message" rows="5" required></textarea>
    <input type="submit" value="Submit Feedback">
</form>

</body>
</html>