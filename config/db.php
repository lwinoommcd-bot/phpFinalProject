<?php

$conn = new PDO("mysql:host=localhost;dbname=hornbill-blog", "root", "");
if (!$conn) {
    echo "failed";
} 

?>