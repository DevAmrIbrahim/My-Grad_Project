<!DOCTYPE html>
<html>
<head>
	<title>الإدارة</title>
</head>
 
<style>
input[type="date"]{
  position: relative;
  min-height:30px
  padding: 10px 12px
  border: 1px solid #ddd;
  font-size:20px;
}

input[type=text], select{
  
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
  text-align: center;
    
}

input[type=Password] {
  
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
  text-align: center;
    
}

input[type=submit] {
  background-color: #4CAF50;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
} 
 

div {
    width: 500px;
  border-radius: 15px;
  background-color: #f2f2f2;
  padding: 20px;}

</style>


<?php

$month = date('m');
$day = date('d');
$year = date('Y');
$today = $year . '-' . $month . '-' . $day;

	$conn = mysqli_connect("localhost", "DB1", "M@4321", "DB1");
		mysqli_query($conn, "SET NAMES 'utf8'") or die('Can\'t charset in DataBase');
        mysqli_query($conn, "SET CHARACTER SET utf8") or die('Can\'t charset in DataBase');


$UserName = $_REQUEST['UserName'];
$Password = $_REQUEST['Password'];
$Login = $_REQUEST['Login'];

$query = "SELECT * FROM USers where UserName='$UserName' and  Password='$Password'";



$result = mysqli_query($conn,$query);

$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
      $active = $row['active'];
      $count = mysqli_num_rows($result);
   
$result2 = mysqli_query($conn, $query);

      if($count == 0) {
        	echo "<script>
alert('المستخدم غير موجود');;
window.location.href='index.html';
</script>";
      }
else  {
   while($row2 = mysqli_fetch_assoc($result2)) {
       	    
		$prv= $row["Prv"];
		
		if($prv<>1)
		 {
    	echo "<script>
alert('غير مصرح لك الدخول');;
window.location.href='index.html';
</script>";
}
else  {
	?>
 <body style="background-image: url('image.jpg');background-repeat: no-repeat;
            background-size: cover;
background-attachment: fixed;
            background-position: center;
">
	<center>
	
<h1>عرض حجوزات يوم</h1>
<form action="Show.php" method="post">
<div>
<label for="Rdate">:تاريخ الحجز</label><br>
<input type="date" name="Rdate"placeholder="dd-MM-yyyy" value="<?php echo $today; ?>">  
</p>
<input type="submit" value="عرض">
</div>
</form>	

<h1> حجوزات فترة</h1>
<form action="Show2.php" method="post">
<div>
<label for="Rdate">:من تاريخ</label><br>
<input type="date" name="FromDate"placeholder="dd-MM-yyyy" value="<?php echo $today; ?>">  
</p>
<label for="Rdate">:إلي تاريخ</label><br>
<input type="date" name="ToDate"placeholder="dd-MM-yyyy" value="<?php echo $today; ?>">  
</p>
<input type="submit" value="عرض">
</div>
</form>	

<?php
}
}
}



		?>
		
		

</html>
