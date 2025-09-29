<?php
    include('db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Costume rentals</title>
</head>
<body>

<?php include('nav.php'); ?>

<h1>Rental records</h1>

<?php
    if (isset($_GET['costume_id'])) {
        $costume_id = $_GET['costume_id'];

        $query = "SELECT * FROM rentals WHERE costume_id = $costume_id";
        $result = mysqli_query($con, $query);

        if (mysqli_num_rows($result) == 0) {
            echo "<p>No rentals found for Costume ID $costume_id.</p>";
        } else {
            echo "<table border='1'>";
            echo "<tr>
                    <th>ID</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Customer ID</th>
                  </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['start_datetime'] . "</td>";
                echo "<td>" . $row['end_datetime'] . "</td>";
                echo "<td>" . $row['customer_id'] . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        }
    } else {
        echo "<p>No costume ID provided.</p>";
    }
?>

</body>
</html>