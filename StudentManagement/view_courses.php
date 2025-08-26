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

// Delete course
if(isset($_GET['delete_id'])){
    $del_id = $_GET['delete_id'];
    $del_sql = "DELETE FROM courses WHERE id='$del_id'";
    mysqli_query($data, $del_sql);
    header("Location: view_courses.php");
    exit();
}

// Fetch all courses
$sql = "SELECT * FROM courses";
$result = mysqli_query($data, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <?php include 'admin_css.php'; ?>
    <style type="text/css">
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        .table_th, .table_td {
            border: 1px solid black;
            padding: 15px;
            text-align: left;
        }
        .table_th { background-color: skyblue; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 5px; color: white; margin-right: 5px; }
        .btn-update { background-color: green; }
        .btn-delete { background-color: red; }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
    <div class="content">
        <center><h1>View All Courses</h1></center>
        <table>
            <tr>
                <th class="table_th">Course Name</th>
                <th class="table_th">Description</th>
                <th class="table_th">Update</th>
                <th class="table_th">Delete</th>
            </tr>
            <?php while($info = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td class="table_td"><?php echo $info['name']; ?></td>
                <td class="table_td"><?php echo $info['description']; ?></td>
                <td class="table_td">
                    <a class="btn btn-update" href="update_courses.php?id=<?php echo $info['id']; ?>">Update</a>
                </td>
                <td class="table_td">
                    <a class="btn btn-delete" onclick="return confirm('Are you sure to delete this course?');" 
                    href="view_courses.php?delete_id=<?php echo $info['id']; ?>">Delete</a>
                </td>
            </tr>

            <?php } ?>
        </table>
    </div>
</body>
</html>
