<!DOCTYPE html>
<html>
<head>
	<title>شاشة المواطن</title>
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
 


</style>


<?php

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
		
		if($prv<>0)
		 {
			echo "<script>
alert('غير مصرح لك الدخول');;
window.location.href='index.html';
</script>"; 
		 }

}
}

$month = date('m');
$day = date('d');
$year = date('Y');
$today = $year . '-' . $month . '-' . $day;

session_start();
$_SESSION['LogindUser'] = $UserName;

		?>
		
		
<body style="background-image: url('image.jpg');background-repeat: no-repeat;
            background-size: cover;
background-attachment: fixed;
            background-position: center;
">
    
		<center>
 	
  <h1>عرض حجوزاتي</h1>
 
		<form action="Show3.php" method="post">
		      <div>
<form>
<br><input type="submit" value="عرض">
</form>	
</div>
</form>	

		<h1> تسجيل بينات  </h1>
 
		<form action="insert.php" method="post">
		      <div>
<form>
    

<label for="Gov">:المحافظة</label><br>
<select name="Gov" id="Gov">
<option value="إسكندرية">إسكندرية</option>
<option value="أسوان">أسوان</option>
<option value="أسيوط">أسيوط</option>
<option value="البحيره">البحيره</option>
<option value="بنى سويف">بنى سويف</option>
<option value="القاهرة">القاهرة</option>
<option value="الدقهليه">الدقهليه</option>
<option value="دمياط">دمياط</option>
<option value="الفيوم">الفيوم</option>
<option value="الغربيه">الغربيه</option>
<option value="الجيزة">الجيزة</option>
<option value="إسماعيليه">إسماعيليه</option>
<option value="كفر الشيخ">كفر الشيخ</option>
<option value="المحافظه">المحافظه</option>
<option value="الأقصر">الأقصر</option>
<option value="مطروح">مطروح</option>
<option value="المنيا">المنيا</option>
<option value="المنوفيه">المنوفيه</option>
<option value="الوادى الجديد">الوادى الجديد</option>
<option value="شمال سينا">شمال سينا</option>
<option value="بور سعيد">بور سعيد</option>
<option value="القليوبية">القليوبية</option>
<option value="قنا">قنا</option>
<option value=" البحر الأحمر">البحر الأحمر </option>
<option value="الشرقية">الشرقية</option>
<option value="سوهاج">سوهاج</option>
<option value="جنوب سينا">جنوب سينا</option>
<option value="السويس">السويس</option>
</select>			
</p>
---------------
<p>
<label for="Serv">:الخدمة</label><br>
<select name="Serv" id="Serv">
<option value="تحرير توكيل عام رسمي">تحرير توكيل عام رسمي </option>
<option value="توكيل رسمي شامل (بنوك – عام)">توكيل رسمي شامل (بنوك – عام) </option>
<option value="توكيل عام قضايا">توكيل عام قضايا</option>
<option value="تصحيح محرر موثق">تصحيح محرر موثق</option>
</select> 			
</p>
---------------
<p>
<label for="Rdate">:تاريخ الحجز</label><br>
<input type="date" name="Rdate"
        placeholder="dd-MM-yyyy" value="<?php echo $today; ?>">  
</p>



<br><input type="submit" value="حجز">
</form>	

</div>

</center>
</body>
</html>

