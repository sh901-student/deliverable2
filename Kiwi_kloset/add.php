<?php
    include('db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add costume</title>
</head>
<body>

<?php include('nav.php'); ?>

<h1>Add a New Costume</h1>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $size = $_POST['size'];
        $category = $_POST['category'];
        $daily_rate = $_POST['daily_rate'];
        $is_available = $_POST['is_available'];
        $branch_id = $_POST['branch_id'];

        $query = "INSERT INTO costumes (name, size, category, daily_rate, is_available, branch_id)
                  VALUES ('$name', '$size', '$category', $daily_rate, $is_available, $branch_id)";

        $result = mysqli_query($con, $query);

        if ($result) {
            echo "<p>New costume added successfully.</p>";
            echo "<ul>";
            echo "<li>Name: $name</li>";
            echo "<li>Size: $size</li>";
            echo "<li>Category: $category</li>";
            echo "<li>Daily Rate: $$daily_rate</li>";
            echo "<li>Available: " . ($is_available == 1 ? "Yes" : "No") . "</li>";
            echo "<li>Branch ID: $branch_id</li>";
            echo "</ul>";
        } else {
            echo "<p>Error adding costume: " . mysqli_error($con) . "</p>";
        }
    } else {
        echo "<p>No data submitted.</p>";
    }
?>

</body>
</html>