<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $message = $_POST["message"];

    $to = "forprintech.info@gmail.com";
    $subject = "Nová správa z webu";

    $body = "Meno: $name\n";
    $body .= "Email: $email\n";
    $body .= "Telefón: $phone\n\n";
    $body .= "Správa:\n$message";

    $headers = "From: noreply@forprintech.infinityfreeapp.com\r\n";
    $headers .= "Reply-To: $email";

    mail($to, $subject, $body, $headers);

    echo "Správa odoslaná";

}
?>