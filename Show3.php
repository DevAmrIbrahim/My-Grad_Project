<html>
     <meta charset="utf-8">
<head>
	<title>عرض حجوزاتي</title>
</head>
<body style="background-image: url('image.jpg');background-repeat: no-repeat;
            background-size: cover;
background-attachment: fixed;
            background-position: center;
">
    <style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;

  text-align: center;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
  text-align: center;
}

tr:nth-child(even) {
  background-color: #dddddd;
  text-align: center;
}
</style>

<center>
<h1>عرض حجوزاتي</h1>


<?php

		
	$conn = mysqli_connect("localhost", "DB1", "M@4321", "DB1");
	mysqli_query($conn, "SET NAMES 'utf8'") or die('Can\'t charset in DataBase');
        mysqli_query($conn, "SET CHARACTER SET utf8") or die('Can\'t charset in DataBase');

session_start();
$LUser = $_SESSION['LogindUser'];


      if($LUser== '') {
		  echo "<script>
alert('غير مصرح الدخول');;
window.location.href='index.html';
</script>";
      }
else  {		  
$query = "SELECT * FROM Report where username='$LUser'";
echo '<table border="0" cellspacing="2" cellpadding="2" dir="rtl"> 
      <tr> 
      
          <td> <font face="Arial">المحافظة</font> </td> 
          <td> <font face="Arial">الخدمة</font> </td> 
           <td> <font face="Arial">التاريخ</font> </td> 
      </tr>';
if ($result = $conn->query($query)) {
    while ($row = $result->fetch_assoc()) {
       
        
        $field1name = $row["Gov"];
        $field2name = $row["Serv"];
         $field3name = $row["Rdate"];
     
        echo '<tr> 
                  <td>'.$field1name.'</td> 
                  <td>'.$field2name.'</td> 
                  <td>'.$field3name.'</td> 
                 
              </tr>';
    }
    $result->free();
} 
}	  




?>
</body>
</html>