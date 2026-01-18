<?php


$firstname = $_POST['firstname'] 
$lastname = $_POST['lastname']
$username = $_POST['username']
$email = $_POST['email']
$number = $_post['number']
$newpassword = $_post['newpassword']
$birthday = $_post['birthday']

//DATABASE CONNECTION
$conn = new mysql(hostname:'localhost', username:'root',password:'',database:'backend-2')

//Check connection
if($conn->connect_error){
    die('connection failed!:'.
    $conn->connect_error);
}

//insate quary section
$sql = "INSERT INTO register
(
firstname,lastname,username,email,numberr,newpassword,birthday
) VALUE ('$firstname','$lastname','$username','$email','$number','$newpassword','$birthday')
if ($conn->query(query: $sql)=="










?>