<?php
require "connect.php";
if ($_SERVER["REQUEST_METHOD"]==='POST'){
	$player_name = $_POST["player_name"];
	$age = $_POST["age"];

	$stmt = $pdo->prepare("INSERT INTO Players (player_name, age, city_id) VALUES (?,?,?)");
	$stmt->execute( [$player_name, $age, $city_id] );
	header("Location:index.php");
	exit();

}
$stmt = $pdo->query('SELECT * FROM Players ORDER BY player_name')
$books = $stmt->fetchAll();

?>


<!DOCTYPE html>
<html>
<body>

<h1>Players</h1>
<form method="POST">
  <label for="player_name">player_name:</label><br>
  <input type="text" id="player_name" name="player_name">
  <br>
  <label for="age">age:</label><br>
  <input type="number" id="age" name="age">
  <label for="city_id">city_id:</label><br>
  <input type="number" id="city_id" name="city_id">
  <input type="submit">
</form>

</body>
</html>