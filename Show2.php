<html>
     <meta charset="utf-8">
<head>
	<title>عرض الحجوزات</title>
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
<h1>عرض الحجز</h1>


<?php

		
	$conn = mysqli_connect("localhost", "DB1", "M@4321", "DB1");
	mysqli_query($conn, "SET NAMES 'utf8'") or die('Can\'t charset in DataBase');
        mysqli_query($conn, "SET CHARACTER SET utf8") or die('Can\'t charset in DataBase');

$FromDate= $_REQUEST['FromDate'];
$ToDate= $_REQUEST['ToDate'];

      if($FromDate== '') {
		  echo "<script>
alert('غير مصرح الدخول');;
window.location.href='index.html';
</script>";
      }
else  {		  
$query = "SELECT * FROM Report where Rdate >='$FromDate' and Rdate <= '$ToDate' ";
echo '<table border="0" cellspacing="2" cellpadding="2" dir="rtl"> 
      <tr> 
          <td> <font face="Arial">الإسم</font> </td> 
          <td> <font face="Arial">الرقم القومي</font> </td> 
          <td> <font face="Arial">التليفون</font> </td> 
          <td> <font face="Arial">المحافظة</font> </td> 
          <td> <font face="Arial">الخدمة</font> </td> 
          <td> <font face="Arial">تاربخ الحجز</font> </td> 
      </tr>';
      
if ($result = $conn->query($query)) {
    while ($row = $result->fetch_assoc()) {
        $field1name = $row["name"];
        $field2name = $row["Nid"];
        $field2name = $row["Phone"];
        $field3name = $row["Gov"];
        $field4name = $row["Serv"];
        $field5name = $row["Rdate"];
        echo '<tr> 
                  <td>'.$field1name.'</td> 
                  <td>'.$field2name.'</td> 
                  <td>'.$field3name.'</td> 
                  <td>'.$field4name.'</td> 
                  <td>'.$field5name.'</td> 
                  <td>'.$field6name.'</td> 
              </tr>';
    }
    $result->free();
} 
}	  




?>
</body>
</html>