<?php
include "db.php";
$message = "";
if(isset($_POST['submit']))
{  

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $skills = $_POST['skills'];
    $city = $_POST['city'];

    $sql = "INSERT INTO volunteers(name,email,phone,skills,city)
            VALUES('$name','$email','$phone','$skills','$city')";

    mysqli_query($conn,$sql);
    $message = "Volunteer Registered Successfully!";

}
?>

<!DOCTYPE html>
<html>
<head>
    <title> Volunteer Registration System </title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<!--Navbar-->
    <nav class="navbar navbar-expand-lg navbar-dark navcolo">
  <div class="container ">
    <a class="navbar-brand" href="#">NayePankh Foundation</a>

    <button class="navbar-toggler" type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="index.php">Register</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="volunteers.php">Volunteers</a>
        </li>

      </ul>
    </div>
  </div>
</nav>
<!--Navbar-->

<div class="background" > 


<?php
if($message != "")
{
?>
<div class="alertbox" id="sualert">
    <?php echo $message; ?>

    <button class="close-btn"
            onclick="document.getElementById('sualert').style.display='none'">
        ×
    </button>
</div>
<?php
}
?>


<h1 class="heading"> Volunteer Registration Form </h1>

<div class="form-container" > 
<form method="POST">
<input type="text" name="name" placeholder="Name" required><br><br>
<input type="email" name="email" placeholder="Email" required><br><br>
<input type="text" name="phone" placeholder="Phone" required><br><br>
<input type="text" name="skills" placeholder="Skills" required><br><br>
<input type="text" name="city" placeholder="City" required><br><br>
<button type="submit" name="submit">Register</button>
</form>
</div> 


<div class="info-container" >
<h1 class="heading">About Us</h1>
<p class="para"> "NayePankh Foundation" is a non governmental organisation with a strong desire to help the society and make it a better place for all, by doing everything in our power and to make our vision successful we would require your vital support. 
    Service to mankind is the service to god. Let’s revolutionise the society together!. </p>
<a href="volunteers.php" >
    View Volunteers
</a>
</div> 


<div class="joinus-container" > 
<h1> Join us</h1>
<p> "Join our team and make a difference in the lives of those in need. At NayePankh Foundation, we are committed to creating positive change and empowering communities. By joining our team, you will have the opportunity to contribute your time, skills, and ideas to help make a real impact. Whether you are passionate about education, health, or providing support during times of crisis, there is a place for you on our team. Join us today and be a part of an organization that is making a difference, one person at a time."</p>
<img src="team.png">
</div>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</div>
</body>
</html>