<?php
$name =$_POST['name'];
$visitor_email =$_POST['email'];
$subject =$_POST['subject'];
$message =$_POST['message'];

$email_from='my web'
$email_subject = 'new form submission'
$email_body = "User Name: $visitor_email.\n".
              "User email: $name.\n".
               "subject: $subject.\n".
                "User message: $message.\n";

$to = 'kuruienock73@gmail.com';

$headers = "From: $email_from \r\n";

$headers .= "Reply-To: $visitor_email \r\n";
mail($to,$email_subject,$email_body,$headers);
header("Location: contact.html");


?>