<?php
include 'database.php';

$sql = "SELECT id, name, email, message, created_at FROM feedback";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<body>

<h2>Feedback</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Created At</th>
    </tr>

<nav>    
    <a href="create.php">Create a Feedback</a>
</nav>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr><td>" . $row["id"] . "</td><td>" . $row["name"] . 
                "</td><td>" . $row["email"] . "</td><td>" . $row["message"] . 
                "</td><td>" . $row["created_at"] . "</td><td>" . 
                "<a href='update.php?id=" . $row["id"] . "'>Edit</a> | " . "</td><td>".
                "<a href='delete.php?id=" . $row["id"] . "'>Delete</a>" . "</td></tr>" ;
        }
    } else {
        echo "0 results";
    }
    $conn->close();
    ?>

</table>

</body>
</html>