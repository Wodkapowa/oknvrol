<html>
<body>

<?php
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

	Welcome1 <?php echo $_POST["name"]; ?><br>
	Your email address is: <?php echo $_POST["email"]; 

	
	$_POST = 'C:\Users\Zero\Dropbox';
	$_POST->AddAttachment( $file , 'huda-2.jpg' );
	
	return $_POST->Send();

?>

</body>
</html> 