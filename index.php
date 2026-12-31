<?php
 require 'connect.php';

 $festival='';
 $city_id='';
 $city_name='';
 $days='';
 $error='';


 if($_SERVER['REQUEST_METHOD'] === 'POST'){
 	$festival=trim($_POST['festival'] ?? '');
 	$city_name=trim($_POST['city_name'] ?? '');
 	$city_id=filter_var($_POST['city_id'] ?? '', FILTER_VALIDATE_INT);
 	$days=filter_var($_POST['days'] ?? '', FILTER_VALIDATE_INT);


 	if($festival==='' || mb_strlen($festival)>100){
	$error='invalid festival name';
}elseif(!is_numeric($city_id)|| $city_id<=0){
	$error='invalid city id';
}elseif(!is_numeric($days)|| $days<=0){
	$error='invalid day input';
}else{
	$stmt=$pdo->prepare('INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (?,?,?)');
$stmt->execute([$festival,$days,$city_id]);
$row=$stmt->fetch();

header("Location: index.php");
exit();
}

 }

 $stmt=$pdo->query('
 	SELECT f.festival_name,f.days,f.city_id,c.city_name ,c.city_id 
 	FROM exam_festivals AS f 
 	LEFT JOIN exam_cities AS c 
 	ON f.city_id=c.city_id');
 $rows=$stmt->fetchAll();

 

?>

<!DOCTYPE html>
<html>
<head>
<title>Festival</title>

<link rel="stylesheet" href ='style.css'>
</head>
<body>
<h1>Festival</h1>
<form method="post">
  <label for="festival">festival_name:</label><br>
  <input type="text" id="festival" name="festival" required><br>
  <label for="days">days:</label><br>
  <input type="number" id="days" name="days" required><br><br>
  <label for="city_id">city_id:</label><br>
  <input type="number" id="city_id" name="city_id" required><br><br>
<button>submit</button>
</form>




<?php if($error):?>
	<p><?=htmlspecialchars($error)?></p>
<?php endif;?>


<table border="1">
  <tr>
    <th>festival_name</th>
    <th>days</th>
    <th>city_name</th>
  </tr>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><?=htmlspecialchars($r['festival_name'])?></td>
    <td><?=htmlspecialchars($r['days'])?></td>
    <td><?=htmlspecialchars($r['city_name'])?></td>


    

  </tr>
    <?php endforeach; ?>

  
</table>






</body>
</html>