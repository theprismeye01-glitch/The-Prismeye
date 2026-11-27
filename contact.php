<?php
  
$server = "localhost";
$username = "root";
$password = "";
$dbname = "contact";

$connect = mysqli_connect($server , $username , $password , $dbname);
$name = isset($_POST['name']);
$email = isset($_POST['email']);
$subject = isset($_POST['subject']);
$massage = isset($_POST['message']);

$sql ="INSERT INTO `connect`(`Your Name`, `Your Email`, `Subject`, `Massge`) VALUES ('$name','$email','$subject','$massage')";

$result = mysqli_query($connect,$sql);
if ($result) {
  echo "Your message has been sent. Thank you!";
} else {
  echo "your massage has been not sened ";
}



 // $contact->add_message( $_POST['name'], 'From');
 // $contact->add_message( $_POST['email'], 'Email');
  //$contact->add_message( $_POST['message'], 'Message', 10);

  //echo $contact->send();
?>
