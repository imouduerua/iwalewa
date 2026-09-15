<?php
require 'connection.php';
if (isset($_POST['submit'])) {
	
$email = $_POST['email'];
$phoneno = $_POST['phoneno'];
$password = password_hash('123456', PASSWORD_DEFAULT);

$sql = "INSERT INTO users (email, phoneno, password) VALUES ($email, $phoneno, $password)";
$stmt = $connect->prepare($sql);
$stmt->bind_param("sss", $email, $phoneno, $password);
$stmt->execute();
echo "Test user created.";
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Iwalewa Gallery of Arts</title>
</head>
<body>
	<form method="POST" enctype="multipart/form-data">
		<input type="text" name="email" placeholder="Email Address">
		<input type="number" name="phoneno" placeholder="phone">
		<button type="submit" name="submit">submit</button>
	</form>
</body>
</html>