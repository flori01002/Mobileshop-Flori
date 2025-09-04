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

<br><br>
      <?php 
 
include 'lidhja.php';
 
session_start();
if($_SESSION['roli'] != "Administrator") 
{ 
	echo "Nuk ju lejohet qasja!";
	exit();
}


$sql = "SELECT * FROM info";
$rezultati = mysqli_query($conn, $sql);
?>

<?php 


	if(isset($_POST['update_submit'])) {
 
	$id = $_POST['update_ID'];
	$Modeli = $_POST['update_Modeli'];
	$Ram = $_POST['update_Ram'];
	$CPU = $_POST['update_CPU'];
	$Qmimi = $_POST['update_Qmimi'];
	$sql = "UPDATE info SET Modeli ='$Modeli', Ram = '$Ram', CPU = '$CPU', Qmimi = '$Qmimi' WHERE mid = $id" ;
	mysqli_query($conn, $sql);
}

	if(isset($_POST['insert_submit'])) {
	$Modeli = $_POST['Modeli'];
	$Ram = $_POST['Ram'];
	$CPU = $_POST['CPU'];
	$Qmimi = $_POST['Qmimi'];
 
	$sql = "INSERT INTO info (Modeli,Ram,CPU,Qmimi) VALUES ('$Modeli','$Ram','$CPU','$Qmimi')";
	mysqli_query($conn, $sql);
}




	if(isset($_POST['delete_submit'])) {
 
	$id = $_POST['delete_id'];
	$sql = "DELETE FROM info where mid = $id ";
	mysqli_query($conn, $sql);
 
}



?>

   
   
   <hr>
   <h2>Inserto Telefon te ri</h2>
   <form method="POST">
	Modeli: <input type="text" name="Modeli"><br><br>
	Ram:<input type="text" name="Ram"><br><br>
	CPU:<input type="text" name="CPU"><br><br>
	Qmimi:<input type="text" name="Qmimi"><br><br>
	<input type="submit" name="insert_submit" value="Shto">
   </form>
   

   <hr>

   

   <hr>

 
<h2>Forma per perditesim (Update) </h2>
<form method="POST">
	ID: <input type="text" name="update_ID"><br><br>

	Modeli: <input type="text" name="update_Modeli"><br><br>
	Ram:<input type="text" name="update_Ram"><br><br>
	CPU:<input type="text" name="update_CPU"><br><br>
	Qmimi:<input type="text" name="update_Qmimi"><br><br>
<input type="submit" name="update_submit"  value="Perditeso">
</form>
 
<hr>
<h2>Forma per Fshirje (Delete)</h2>
<form method="POST">
	ID e studentit per fshirje: <input type="number" name="delete_id">
<input type="submit" name="delete_submit" value="Fshij">
</form>


   


   <h2>Lista e Studentëve</h2>
<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Modeli</th>
<th>Ram</th>
<th>CPU</th>
<th>Qmimi</th>
</tr>
 
    <?php
    if (mysqli_num_rows($rezultati) > 0) {
        while ($row = mysqli_fetch_assoc($rezultati)) {
            echo "<tr>";
            echo "<td>" . $row['mid'] . "</td>";
            echo "<td>" . $row['Modeli'] . "</td>";
            echo "<td>" . $row['Ram'] . "</td>";
            echo "<td>" . $row['CPU'] . "</td>";
            echo "<td>" . $row['Qmimi'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3'>Asnjë student nuk u gjet.</td></tr>";
    }
 
    mysqli_close($conn);
    ?>
</table>

  <button style="border:none;border-radius:20px;padding:10px;float:right;position:relative;right:20px;top:50px;background-color: #007bb6;"><a href="LogOut.php" style="color:white;text-decoration:none;float:right;">Log out</a>


</body>
</html>