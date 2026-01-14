<!DOCTYPE html>
<html>
    <head>
	<title>تسجيل مستخدم جديد</title>
</head>
 
<style>
input[type=text], select {
  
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

		?>
		
		
<body style="background-image: url('image.jpg');background-repeat: no-repeat;
            background-size: cover;
background-attachment: fixed;
            background-position: center;
">
    	<center>
    
  
		<h1>تسجيل بينات  </h1>
		<form action="AddNew.php" method="post">
		      <div>
<form>
    <p>
            <label for="اسم المستخدم">:اسم المستخدم</label><br>
            <input type="text" name="User" id="User">
		
			
</p>
<p>
    	    <label for="كلمة المرور">:كلمة المرور</label><br>
            <input type="Password" name="Password" id="Password">
		
			
</p>

<p>
    	    <label for="الإسم">:الإسم </label><br>
            <input type="text" name="Name" id="Name">
		
			
</p>
<p>
    	    <label for="البريد الإلكتروني">:البريد الإلكتروني</label><br>
            <input type="text" name="Mail" id="Mail">
		
			
</p>
<p>
    	    <label for="الرقم القومي">:الرقم القومي</label><br>
            <input type="text" name="Nid" id="Nid">
		
			
</p>
<p>
    	    <label for="رقم الهاتف">:رقم الهاتف</label><br>
            <input type="text" name="Phone" id="Phone">
		
			
</p>
			<input type="submit" value="حفظ">
</form>	
</form>
</div>

<br>



<br>






</center>
</body>




</html>

