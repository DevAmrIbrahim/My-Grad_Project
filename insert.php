<!DOCTYPE html>
<html>

<head>
	<title>Insert Page page</title>
</head>

<body style="background-image: url('image.jpg');background-repeat: no-repeat;
            background-size: cover;
background-attachment: fixed;
            background-position: center;
">
	<center>
		<?php

		
		
	$conn = mysqli_connect("localhost", "DB1", "M@4321", "DB1");
	mysqli_query($conn, "SET NAMES 'utf8'") or die('Can\'t charset in DataBase');
        mysqli_query($conn, "SET CHARACTER SET utf8") or die('Can\'t charset in DataBase');
		
	   
		$Gov= $_REQUEST['Gov'];
		$Serv= $_REQUEST['Serv'];
		$Rdate= $_REQUEST['Rdate'];
 	
		session_start();
		$LUser = $_SESSION['LogindUser'];
 	
  
$querymax = "SELECT * FROM Reservations where Rdate='$Rdate'";
$resultmax = mysqli_query($conn,$querymax);
$rowmax = mysqli_fetch_array($resultmax,MYSQLI_ASSOC);
$countmax = mysqli_num_rows($resultmax);
 if($countmax >= 10) {
echo "<script>
alert('تم استكمال الحجز لهذا اليوم');;
window.location.href='index.html';
</script>";
      }    

$sql = "INSERT INTO Reservations VALUES ('$LUser ','$Gov','$Serv','$Rdate')";
		if(mysqli_query($conn, $sql)){   
			echo "<script>
alert('تم التسجيل بنجاح');
window.location.href='index.html';
</script>";}	


		?>
	</center>
</body>

</html>
