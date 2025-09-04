<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="SignUp.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.min.js" integrity="sha384-VQqxDN0EQCkWoxt/0vsQvZswzTHUVOImccYmSyhJTp7kGtPed0Qcx8rK9h9YEgx+" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
</head>
<body>
    
<body style="background-color: #d1dcf0;">
  <button style="border:none;border-radius:20px;padding:10px;float:right;position:relative;right:20px;top:50px;background-color: #007bb6;"><a href="LogOut.php" style="color:white;text-decoration:none;float:right;">Log out</a>
</button>
  <div class="container-fluid">
<div class="input">
   
    <button  class="value">
        
      <svg
        viewBox="0 0 16 16"
        xmlns="http://www.w3.org/2000/svg"
        data-name="Layer 2"
      > 
        <path
          fill="#7D8590"
        
        ></path>
      </svg>
    <a href="apple.php">Apple</a>
    </button>
    
    <button class="value">
      <svg id="Line" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
        <path
          fill="#7D8590"
          id="XMLID_1646_"
         
        ></path>
        <path
          id="XMLID_1645_"
          fill="#7D8590"
        
        ></path>
      </svg>
     <a href="samsung.php">Samsung</a>
    </button>

     <button class="value">
      <svg id="Line" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
        <path
          fill="#7D8590"
          id="XMLID_1646_"
         
        ></path>
        <path
          id="XMLID_1645_"
          fill="#7D8590"
        
        ></path>
      </svg>
     <a href="AdminPanel.php">Admin</a>
    </button>

     <button class="value">
      <svg id="Line" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
        <path
          fill="#7D8590"
          id="XMLID_1646_"
         
        ></path>
        <path
          id="XMLID_1645_"
          fill="#7D8590"
        
        ></path>
      </svg>
        <a href="LogIn.php">Log in</a>
    </button>

     <button class="value">
      <svg id="Line" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
        <path
          fill="#7D8590"
          id="XMLID_1646_"
         
        ></path>
        <path
          id="XMLID_1645_"
          fill="#7D8590"
        
        ></path>
      </svg>
      <a href="Contact.php">Contact</a>
</button>

<button class="value">
      <svg id="Line" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
        <path
          fill="#7D8590"
          id="XMLID_1646_"
         
        ></path>
        <path
          id="XMLID_1645_"
          fill="#7D8590"
        
        ></path>
      </svg>
      <a href="SignUp.php">SignUp</a>
</button>


  


  </div>


<br>




<?php

include 'lidhja.php';

 if(isset($_POST['submit'])) {
	$username = $_POST['username'];
	$password = $_POST['pass'];


    $sql = "INSERT INTO users (username,pass,roli) VALUES ('$username','$password','User')";
	mysqli_query($conn, $sql);
 }








      


?>

  <!-- <form method="POST">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="text" name="pass"><br><br>
    <input type="submit" name="submit" value="Submit">
    





  </form> -->

  <!-- From Uiverse.io by Smit-Prajapati --> 
<div class="container">
    <div class="heading">Sign In</div>
    <form action="" class="form">
      <input required="" class="input" type="email" name="email" id="email" placeholder="E-mail">
      <input required="" class="input" type="password" name="password" id="password" placeholder="Password">
      <span class="forgot-password"><a href="#">Forgot Password ?</a></span>
      <input class="login-button" type="submit" value="Sign In">
      
    </form>
    <div class="social-account-container">
        <span class="title">Or Sign in with</span>
        <div class="social-accounts">
          <button class="social-button google">
            <svg class="svg" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 488 512">
              <path d="M488 261.8C488 403.3 391.1 504 248 504 110.8 504 0 393.2 0 256S110.8 8 248 8c66.8 0 123 24.5 166.3 64.9l-67.5 64.9C258.5 52.6 94.3 116.6 94.3 256c0 86.5 69.1 156.6 153.7 156.6 98.2 0 135-70.4 140.8-106.9H248v-85.3h236.1c2.3 12.7 3.9 24.9 3.9 41.4z"></path>
            </svg></button>
          <button class="social-button apple">
            <svg class="svg" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512">
              <path d="M318.7 268.7c-.2-36.7 16.4-64.4 50-84.8-18.8-26.9-47.2-41.7-84.7-44.6-35.5-2.8-74.3 20.7-88.5 20.7-15 0-49.4-19.7-76.4-19.7C63.3 141.2 4 184.8 4 273.5q0 39.3 14.4 81.2c12.8 36.7 59 126.7 107.2 125.2 25.2-.6 43-17.9 75.8-17.9 31.8 0 48.3 17.9 76.4 17.9 48.6-.7 90.4-82.5 102.6-119.3-65.2-30.7-61.7-90-61.7-91.9zm-56.6-164.2c27.3-32.4 24.8-61.9 24-72.5-24.1 1.4-52 16.4-67.9 34.9-17.5 19.8-27.8 44.3-25.6 71.9 26.1 2 49.9-11.4 69.5-34.3z"></path>
            </svg>
          </button>
          <button class="social-button twitter">
            <svg class="svg" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512">
              <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"></path>
            </svg>
          </button>
        </div>
      </div>
      <span class="agreement"><a href="#">Learn user licence agreement</a></span>
  </div>





</body>
</html>
