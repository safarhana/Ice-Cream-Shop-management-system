<?php
 include '../components/Connect.php'; 
 if(isset($_COOKIE['seller_id'])) 
 { $seller_id = $_COOKIE['seller_id'];
  } else { $seller_id = ''; 
  header('Location: Login.php'); 
  exit(); 
  } 
  ?> 
  <!DOCTYPE html>
   <html>
     <head>
       <meta charset="UTF-8"> 
       <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
       <title>Ice Cream delights - Seller dashboard</title>
        <link rel="stylesheet" type="text/css" href="../css/Admin_style.css">
        
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
        
        <!-- Boxicons CDN.link --> 
         <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css"> 
        </head> 
        <body>
           <div class = "main-container">
             <?php include '../components/Admin_header.php'; ?> 

            </body> 
            </html>