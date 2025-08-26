<?php
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}
elseif (isset($_SESSION['usertype']) && $_SESSION['usertype'] == 'phea') {
    header("Location: login.php");
    }
$host ="localhost";
$user ="root";
$password ="";
$db ="schoolmanagement";
$data=mysqli_connect($host, $user, $password, $db);
$name=$_SESSION['username'];
$sql="SELECT * FROM user WHERE username='$name' ";
$result=mysqli_query($data, $sql);
$info=mysqli_fetch_assoc($result);
if(isset($_POST['update_profile'])){
    $s_email =$_POST['email'];
    $s_dob =$_POST['dob'];
    $s_phone =$_POST['phone'];
    $s_password =$_POST['password'];
    $s_enrollment_status =$_POST['enrollment_status'];
    $sql="UPDATE user SET email='$s_email',dob='$s_dob',phone='$s_phone',password='$s_password', enrollment_status='$s_enrollment_status' WHERE username='$name' ";
    $result2=mysqli_query($data, $sql);
    if($result2){
        header('location: student_profile.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <?php
        include "student_css.php";
    ?>

    <style>
        label{
            display: inline-block;
            text-align: right;
            width: 150px;
            padding-top: 10px;
            padding-bottom: 10px;
        }
        .div_deg{
            background-color: skyblue;
            width: 500px;
            padding-top: 70px;
            padding-bottom: 70px;
        }
    </style>
</head>
<body>
    <?php
    include 'student_sidebar.php';
    ?>
    <div class="content">
        <center>
            <h1>Update Profile</h1>
            <br><br>
        <form action="#" method="POST">
            <div class="div_deg">
                <div>
                    <label>Email</label>
                    <input type="email" name="email"
                    value="<?php echo "{$info['email']}";?>">
                </div>
                <div>
                    <label>Date Of Birth</label>
                    <input type="date" name="dob"
                    value="<?php echo "{$info['dob']}";?>">
                </div>
                <div>
                    <label>Phone</label>
                    <input type="number" name="phone"
                    value="<?php echo "{$info['phone']}";?>">
                </div>
                <div>
                    <label>Password</label>
                    <input type="text" name="password"
                    value="<?php echo "{$info['password']}";?>">
                </div>
                <div>
                    <label for="enrollment_status">Enrollment Status</label>
                    <select name="enrollment_status" id="enrollment_status">
                        <option>----</option>
                        <option>Active</option>
                        <option>Inactive</option>
                        <option>Graduated</option>
                    </select>
                </div>
                <div>
                    <input class="btn btn-primary" type="submit" name="update_profile" value="Update">
                </div>
            </div>
        </form>
        </center>
    </div>
</body>
</html>