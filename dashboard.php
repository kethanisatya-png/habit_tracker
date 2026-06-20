<?php
include("config/db.php");

if(isset($_POST['add_habit']))
{
    $habit = $_POST['habit'];

    $sql = "INSERT INTO habits(habit_name)
            VALUES('$habit')";

    mysqli_query($conn,$sql);

    echo "Habit Added Successfully!";
}
    if(isset($_GET['delete']))
{
    $id = $_GET['delete'];

    mysqli_query($conn,
    "DELETE FROM habits WHERE id=$id");

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    
    <title>Dashboard</title>
    <link rel="stylesheet"
 href="style.css">
</head>
<body>

<h1>Habit Tracker Dashboard</h1>

<form method="POST">

    <input type="text"
           name="habit"
           placeholder="Enter Habit Name"
           required>

    <button type="submit"
            name="add_habit">
        Add Habit
    </button>

</form>
<hr>

<h2>My Habits</h2>
<hr>

<h2>My Habits</h2>

<?php

$result = mysqli_query($conn,"SELECT * FROM habits");

while($row = mysqli_fetch_assoc($result))
{
    echo $row['habit_name'];

    echo " <a href='dashboard.php?delete=".$row['id']."'>Delete</a>";

    echo "<br><br>";
}

?>

</body>
</html>