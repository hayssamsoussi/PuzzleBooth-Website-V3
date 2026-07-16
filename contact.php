<?php
// Get data from form 
$name = $_POST['Name'];
$email= $_POST['Email'];
$phone = $_POST['Contact'];
$product = $_POST['Product'];
$date = $_POST['Date'];

$to = "hayssamsoussi@gmail.com";
$subject = "Request from " . $name;
 
// The following text will be sent
// Name = user entered name
// Email = user entered email
// Message = user entered message
$txt ="Name = ". $name . "\r\n Email = "
    . $email . "\r\n Contact = http://wa.me/961" . $phone . "\r\n Product =" . $product. "\r\n Date =" . $date;
 
$headers = "From: noreply@puzzlebooth.co" . "\r\n" .
            "CC: info@puzzleslb.com";
mail($to, $subject, $txt, $headers);
echo "<script>
alert('Thank you! We will reply soon.');
window.location.href='/';
</script>";
?>
