<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apple</title>
    <link rel="stylesheet" href="apple.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.min.js" integrity="sha384-VQqxDN0EQCkWoxt/0vsQvZswzTHUVOImccYmSyhJTp7kGtPed0Qcx8rK9h9YEgx+" crossorigin="anonymous"></script>
</head>
<body style="background-color: #d1dcf0;">

  <div class="container-fluid">

    
   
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
    <div class="row">
      <div class="text">
        <h3>Iphone Section</h3>
      </div>
    </div>
    


<div class="container mt-5">
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
<?php
    include 'lidhja.php';
 
    $sql = "SELECT * FROM info WHERE Modeli LIKE 'Iphone%'";
    $rezultati = mysqli_query($conn, $sql);
 
    if (mysqli_num_rows($rezultati) > 0) {
        while ($row = mysqli_fetch_assoc($rezultati)) {
            echo '<div class="col">';
            echo '  <div class="card h-100">';
            
            echo '    <div class="card-body">';
            echo '      <h5 class="card-title">' . $row['Modeli'] . '</h5>';
            echo '      <p class="card-text">';
            echo '        RAM: ' . $row['Ram'] . '<br>';
            echo '        CPU: ' . $row['CPU'];
            echo '      </p>';
            echo '      <i class="fa-solid fa-euro-sign text-success">' . $row['Qmimi'] . '</i><br>';
            echo '      <button class="btn btn-primary mt-2">Order Now</button>';
            echo '    </div>';
            echo '  </div>';
            echo '</div>';
        }
    } else {
        echo '<div class="col-12"><p>Asnjë telefon nuk u gjet.</p></div>';
    }
 
    mysqli_close($conn);
    ?>
</div>
</div>

<div style="margin-top: 200px;"></div>

<div class="row">
  <div class="Text">
    <h1>Our Watches</h1>
  </div>
  <div class="back">
  <div id="carouselExample" class="carousel slide" style="position: relative;top: 100px;">
    <div class="carousel-inner">
      <div class="carousel-item active" style="width: 300px;">
        <h3 style="position: relative;left: 830px;color: white;">Apple Watch Se</h3>
        <i class="fa-solid fa-euro-sign" style="color: white;font-size: 30px;position: relative;left: 830px;">350</i>
        <img src="apple10-removebg-preview.png" style="position: relative;left: 800px;" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item" style="width: 250px;">
        <h3 style="position: relative;left: 830px;color: white;">Apple Watch Series 10</h3>
        <i class="fa-solid fa-euro-sign" style="color: white;font-size: 30px;position: relative;left: 830px;">600</i>
        <img src="appple2-removebg-preview.png" style="position: relative;left: 800px;" class="d-block w-100" alt="...">
      </div>
      <div class="carousel-item" style="width: 250px;">
        <h3 style="position: relative;left: 830px;color: white;">Apple Watch Series 10</h3>
        <i class="fa-solid fa-euro-sign" style="color: white;font-size: 30px;position: relative;left: 830px;">720</i>
        <img src="appleultra-removebg-preview.png" style="position: relative;left: 800px;" class="d-block w-100" alt="...">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</div>
</div>

<svg style="position: relative;bottom:140px;" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="#124299" fill-opacity="1" d="M0,96L80,128C160,160,320,224,480,213.3C640,203,800,117,960,85.3C1120,53,1280,75,1360,85.3L1440,96L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z"></path></svg>
    </div>
</body>
</html>