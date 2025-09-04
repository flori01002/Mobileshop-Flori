<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Contact.css">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.min.js" integrity="sha384-VQqxDN0EQCkWoxt/0vsQvZswzTHUVOImccYmSyhJTp7kGtPed0Qcx8rK9h9YEgx+" crossorigin="anonymous"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>
<body style="background-color: #d1dcf0;">
    <?php 
    include 'lidhja.php';
    session_start();
    if(!isset($_SESSION ['username'])){
        echo "Ju duhet te kyqeni! ";
        exit();
    }


    if(isset($_POST['submit'])){
        $username = $_SESSION['username'];
        $mesazhi = $_POST['msg'];
        $sql = "INSERT INTO kontakt (username,mezashi) VALUES ('$username','$mesazhi')";
        mysqli_query($conn, $sql);

        echo "Mesazhi u dergua me sukses";
    }


?>
<body >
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
    <a href="index.php">Home</a>
    </button>
   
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
  </div>



<!-- <form method="POST">
    Username: <br> <input type="text" value="                           ?>" readonly><br><br>
    Comment: <br>
    <textarea name="msg" rows="5" cols="40"></textarea><br>
    <input style="background-color: #007bb6;border:none;border-radius:10px;padding:10px;color:white;width:100px" type="submit" name="submit" value="Send">
</form> -->

<!-- From Uiverse.io by gharsh11032000 --> 
<div class="form-container">
      <form class="form">
        <div class="form-group">
          <label for="email">Company Email</label>
          <input type="text" id="email" name="email" required="">
        </div>
        <div class="form-group">
          <label for="textarea">How Can We Help You?</label>
          <textarea name="textarea" id="textarea" rows="10" cols="50" required="">          </textarea>
        </div>
        <button class="form-submit-btn" type="submit">Submit</button>
      </form>
    </div>




</body>
</html>