
<html>

<head>
	<title>تسجيل مستخدم جديد</title>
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
		
	
		// Taking all 5 values from the form data(input)
		$User= $_REQUEST['User'];
		$Password= $_REQUEST['Password'];
		$Name= $_REQUEST['Name'];
    	$Mail= $_REQUEST['Mail'];
    	$Nid= $_REQUEST['Nid'];
        $Phone =$_REQUEST['Phone'];

if (empty($User))  
		    {   
        	echo "<script>
alert('الرجاء ادخال اسم المستخدم');
  window.history.back();
</script>";
       }
elseif (empty($Password))  
		    {   
        	echo "<script>
alert('الرجاء ادخال كلمة المرور');
  window.history.back();
</script>";
       }
elseif (empty($Name))  
		    {   
        	echo "<script>
alert('الرجاء ادخال اسم ');
 window.history.back();
</script>";
       }
elseif (empty($Mail))  
		    {   
        	echo "<script>
alert('الرجاء ادخال البريد الإلكتروني');
  window.history.back();
</script>";
       }
elseif (empty($Nid))  
		    {   
        	echo "<script>
alert('الرجاء ادخال الرقم القومي');
  window.history.back();
</script>";

       }
elseif (empty($Phone))  
		    {   
        	echo "<script>
alert('الرجاء ادخال رقم الهاتف');
  window.history.back();
</script>";

       }

else{

$res = mysqli_query($conn,"SELECT * FROM USers where username='$User' or email='$Mail' or Nid='$Nid'");
$count = mysqli_num_rows($res);
if ($count > 0)
	{ 
	echo "<script>
alert('احد البيانات مسجل من قبل');
  window.history.back();
 </script>";
  Exit;
 }

else{
$sql = "INSERT INTO USers VALUES ('$User',
			'$Password','$Name','$Mail','$Nid','0','$Phone')";
		
		if(mysqli_query($conn, $sql)){   
			echo "<script>
alert('تم التسجيل بنجاح');
window.location.href='index.html';
</script>";}	
	
}


}

		?>
	</center>
</body>

</html>	

