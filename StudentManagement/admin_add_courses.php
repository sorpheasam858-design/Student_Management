<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}
elseif (isset($_SESSION['usertype']) && $_SESSION['usertype'] == 'students') {
    header("Location: login.php");
}

$host ="localhost";
$user ="root";
$password ="";
$db ="schoolmanagement";
$data = mysqli_connect($host, $user, $password, $db);

// Handle form submission
if (isset($_POST['add_course'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    if (!empty($name) && !empty($description)) {
        $sql = "INSERT INTO courses (name, description) VALUES ('$name', '$description')";
        $result = mysqli_query($data, $sql);

        if ($result) {
            // redirect to view_courses.php
            header("Location: admin_add_courses.php");
            exit();
        } else {
            echo "<script>alert('Failed to add course: " . mysqli_error($data) . "');</script>";
        }
    } else {
        echo "<script>alert('Please fill all fields');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <?php include 'admin_css.php'; ?>
    <style type="text/css">
        .div_deg{
            background-color: skyblue;
            padding: 30px;
            width: 500px;
            border-radius: 10px;
        }
        label {
            display: inline-block;
            width: 120px;
            text-align: left;
            font-weight: bold;
        }
        textarea {
            width: 300px;
            height: 80px;
        }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
    <div class="content">
        <center>
        <h1>Add Courses</h1>
        <br><br>
        <div class="div_deg">
            <form action="#" method="POST">
                <div>
                    <label>Course Name:</label>
                    <input type="text" name="name" required>
                </div>
                <br>
                <div>
                    <label>Description:</label>
                    <textarea name="description" required></textarea>
                </div>
                <br>
                <div>
                    <input type="submit" name="add_course" class="btn btn-primary" value="Add Course">
                </div>
            </form>
        </div>
        </center>
    </div>
</body>
</html>
