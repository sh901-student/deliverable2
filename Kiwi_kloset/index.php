<?php
    require_once('db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kiwi Kloset - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include('nav.php'); ?>

    <h1>Kiwi Kloset - Staff Portal</h1>

    <p>Welcome to the Kiwi Kloset staff portal. From here, you can:</p>
    <ul>
        <li>View all available costumes</li>
        <li>View rental records for a specific costume</li>
        <li>Add a new costume to the inventory</li>
    </ul>

    <hr>

    <h2>All Costumes</h2>

    <?php
        $query = "SELECT * FROM 'costumes'";
        $result = mysqli_query($con, $query);

        if (!$result) {
            echo "<p>Error fetching costumes: " . mysqli_error($con) . "</p>";
        } else {
            if (mysqli_num_rows($result) == 0) {
                echo "<p>No costumes found in the database.</p>";
            } else {
                echo "<table border='1'>";
                echo "<tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Size</th>
                        <th>Category</th>
                        <th>Daily Rate</th>
                        <th>Available</th>
                        <th>Branch ID</th>
                      </tr>";

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>";
                    echo "<td>" . $row['size'] . "</td>";
                    echo "<td>" . $row['category'] . "</td>";
                    echo "<td>" . $row['daily_rate'] . "</td>";
                    echo "<td>" . ($row['is_available'] == 1 ? "Yes" : "No") . "</td>";
                    echo "<td>" . $row['branch_id'] . "</td>";
                    echo "</tr>";
                }

                echo "</table>";
            }
        }
    ?>

    <hr>

    <h2>View rentals</h2>

    <form action="rentals.php" method="get">
        <label>Costume ID: </label>
        <input type="number" name="costume_id" required>
        <input type="submit" value="View Rentals">
    </form>

    <hr>

    <h2 id="add">Add a new costume</h2>

    <form action="add.php" method="post">
        <label>Name: </label>
        <input type="text" name="name" required><br>

        <label>Size: </label>
        <input type="text" name="size" required><br>

        <label>Category: </label>
        <input type="text" name="category" required><br>

        <label>Daily Rate: </label>
        <input type="number" step="0.01" name="daily_rate" required><br>

        <label>Available: </label>
        <select name="is_available">
            <option value="1">Yes</option>
            <option value="0">No</option>
        </select><br>

        <label>Branch ID: </label>
        <input type="number" name="branch_id" required><br><br>

        <input type="submit" value="Add Costume">
    </form>

</body>
</html>