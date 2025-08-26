
<?php
    error_reporting(0);
    session_start();
    session_destroy();
    if($_SESSION['message']){
        $message=$_SESSION['message'];
        echo"<script type='text/javascript'>
        alert('$message');
        
        </script>";
    }
    $host ="localhost";
    $user ="root";
    $password ="";
    $db="schoolmanagement";
    $data =mysqli_connect($host, $user, $password,$db);
    $sql ="SELECT * FROM teacher ";
    $result = mysqli_query($data, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

    <style>
        * {
            padding: 0;
            margin: 0;
        }
        nav {
            position: fixed;
            background-color: skyblue;
            height: 70px;
            width: 100%;
            z-index: 1;
        }
        .logo {
            font-size: 30px;
            position: relative;
            left: 5%;
            color: white;
            font-weight: bold;
            line-height: 70px;
        }
        nav ul {
            position: relative;
            float: right;
            margin-right: 80px;
        }
        nav ul li {
            display: inline-block;
            line-height: 70px;
            margin: 0 5px;
        }
        nav ul li a {
            text-decoration: none;
            color: white;
            font-size: 17px;
            padding: 6px 12px;
            border-radius: 4px;
        }
        nav ul li a.btn-success {
            color: white;
        }
        .main_img{
            width: 100%;
            height: 700px;
        }
        .section1{
            padding-top:70px;
        }
        .img_text{
            position: absolute;
            top: 20%;
            left: 30%;
            color: blue;
            padding-right: 20px;
            padding-left: 20px;
            font-size: 40px;
        }
        .welcome_img{
            width: 100%;
            height: 225px;
        }
        .container{
            padding-top: 40px;
        }
        .teacher{
            width: 80%;
            height: 200px;
        }
        .label_text{
            display: inline-block;
            width: 100px;
            text-align: right;
            padding-right: 10px;
        }
        .input_deg{
            width: 30%;
            height:40px;
            border-radius: 25px;
            border: 1 px solid blue;
        }
        .adm_int{
            padding-top: 10px;
        }
        .input_text{
            width: 30%;
            height:120px;
            border-radius: 25px;
            border: 1 px solid blue;
        }
        #submit{
            position: relative;
            width: 15%;
            left: 5%;
        }
        .adm{
            padding-top: 30px;
            padding-bottom: 30px;
        }
    </style>
</head>
<body>
    <nav>
        <label class="logo">E-School</label>
        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Contact</a></li>
            <li><a href="#">Admission</a></li>
            <li><a href="login.php" class="btn btn-success">Login</a></li>
        </ul>
    </nav>

    <div class="section1">
        <label class="img_text">We Teach Students With Care</label>
        <img class="main_img" src="school.png">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img class="welcome_img" src="https://i.pinimg.com/736x/ce/dd/24/cedd24ecaaedfb3c9d9d25b85180aec1.jpg">
            </div>
            <div class="col-md-8">
                <h1>Welcome To E-School</h1>
                <p>
                    Welcome to our e-school! 
                    We're thrilled to have you 
                    join us for this online learning
                     adventure. This virtual space 
                     is designed to be a supportive 
                     and engaging community where we 
                     can learn and grow together. 
                     We encourage you to participate 
                     actively, ask questions, 
                     and connect with your classmates. 
                     We're here to help you succeed, 
                     so please don't hesitate to 
                     reach out if you need anything. 
                     Let's make this a fantastic and 
                     rewarding learning experience!
                </p>
            </div>
        </div>
    </div>
    <center>
        <h1>Our Teacher</h1>
    
    </center>
        <div class="container">
            <div class="row">
                <?php
                    while($info=$result->fetch_assoc())
                    {
                ?>
                <div class="col-md-4">
                    <img class="teacher" src=" <?php echo "{$info['image']}" ?> " >
                    <h3><?php echo "{$info['name']}" ?></h3>
                    <h5><?php echo "{$info['description']}" ?></h5>
                </div>
                <?php
                    }
                ?>
            </div>
        </div>
    <center>
        <h1>Our Courses</h1>
    
    </center>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <img class="teacher" src="web_development.png" >
                    <h1>Web Development</h1>
                </div>
                <div class="col-md-4">
                    <img class="teacher" src="graphic_design (2).png" >
                    <h1>Graphic Design</h1>
                </div>
                <div class="col-md-4">
                    <img class="teacher" src="digital_marketing.png">
                    <h1>Marketing</h1>
                </div>
            </div>
        </div>
    <center>
        <h1 class="adm">Admission Form</h1>
    </center>
    <div align="center" class="admission_form"> 
        <form action="data_check.php" method="POST">
            <div class="adm_int">
                <label class="label_text">Name</label>
                <input class="input_deg" type="text" name="name">
            </div>
            <div>
                <label class="label_text">Email</label>
                <input class="input_deg" type="text" name="email">
            </div>
            <div>
                <label class="label_text">Phone</label>
                <input class="input_deg" type="text" name="phone">
            </div>
            <div>
                <label class="label_text">Message</label>
                <textarea class="input_text" name="message"></textarea>
            </div>
            <div>
                <input class="btn btn-primary" id="submit" type="submit" value="apply" name="apply">
            </div>
        </form>
    </div>
    

    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
</body>
</html>
