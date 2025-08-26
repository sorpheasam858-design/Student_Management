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
$data = mysqli_connect($host,$user,$password,$db);

// Get course ID from URL
if(isset($_GET['id'])){
    $course_id = $_GET['id'];

    // Fetch current course data
    $sql = "SELECT * FROM courses WHERE id='$course_id'";
    $result = mysqli_query($data, $sql);
    $course = mysqli_fetch_assoc($result);

    if(!$course){
        echo "<script>alert('Course not found'); window.location='view_courses.php';</script>";
        exit();
    }
} else {
    header("Location: view_courses.php");
    exit();
}

// Handle form submission
if(isset($_POST['update_course'])){
    $name = $_POST['name'];
    $description = $_POST['description'];

    if(!empty($name) && !empty($description)){
        $update_sql = "UPDATE courses SET name='$name', description='$description' WHERE id='$course_id'";
        $update_result = mysqli_query($data, $update_sql);

        if($update_result){
            header("Location: view_courses.php");
            exit();
        } else {
            echo "<script>alert('Failed to update course');</script>";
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
    <title>Update Course</title>
    <?php include 'admin_css.php'; ?>
    <style>
        .div_deg{
            background-color: skyblue;
            padding: 30px;
            width: 500px;
            margin: 50px auto;
            border-radius: 10px;
        }
        label {
            display: inline-block;
            width: 120px;
            font-weight: bold;
        }
        input, textarea {
            width: 300px;
            padding: 5px;
        }
        .btn {
            padding: 5px 15px;
            border: none;
            border-radius: 5px;
            color: white;
            background-color: green;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
    <div class="content">
        <div class="div_deg">
            <h2>Update Course</h2>
            <form action="" method="POST">
                <div>
                    <label>Course Name:</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($course['name']); ?>" required>
                </div>
                <br>
                <div>
                    <label>Description:</label>
                    <textarea name="description" required><?php echo htmlspecialchars($course['description']); ?></textarea>
                </div>
                <br>
                <div>
                    <input type="submit" name="update_course" value="Update" class="btn">
                </div>
            </form>
        </div>
    </div>
</body>
</html>
