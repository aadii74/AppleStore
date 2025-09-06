<?php
 
    $conn = new mysqli('localhost', 'root', '', 'user_registration' ,3306);

  
    
    // Check connection
    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    } else {
        // Connection successful — you can proceed here
      
    }
    ?>
 
