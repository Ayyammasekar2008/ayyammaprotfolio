<?php

if($_SERVER["REQUEST_METHOD"]=="POST")
{

$name=$_POST['name'];
$email=$_POST['email'];
$message=$_POST['message'];

echo "<h2>Message Received Successfully!</h2>";

echo "<b>Name :</b> ".$name."<br><br>";

echo "<b>Email :</b> ".$email."<br><br>";

echo "<b>Message :</b><br>".$message;

}
else
{
echo "No Data Found.";
}

?>