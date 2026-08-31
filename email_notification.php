<?php

function sendNotificationEmail($to, $subject, $message)
{
    $headers = "From: noreply@ecommerce.local\r\n";
    $headers .= "Reply-To: noreply@ecommerce.local\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    return mail($to, $subject, $message, $headers);
}

?>