
<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'webform';


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$name = $_POST["name"];
$gender = $_POST["gender"];
$gmail = $_POST["gmail"];
$number = $_POST["number"];
$country = $_POST["country"];
$photo = $_FILES["photo"]["name"];

$target = "uploads/" . basename($photo);

move_uploaded_file($_FILES["photo"]["tmp_name"], $target);
$reason = $_POST["reason"];


$sql = "INSERT INTO webform
(name, gender, gmail, number, country, photo, reason)
VALUES
('$name', '$gender', '$gmail', '$number', '$country', '$target', '$reason')";


if ($conn->query($sql)) 
    {
    echo "Data submitted successfully";
} 
else 
{
    echo "Error: " . $conn->error;
}


$conn->close();
?>

