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

             <section class="dasboard">
              <div class="heading">
                <img src="../image/separator-img.png">
      </div>

          <div class="box-container">
            <div class="box">
              <h3>welcome</h3>
              <p><?=$fetch_profile['name']; ?></p>
              <a href="Update.php" class="btn">update profile</a>
         </div>
         <div class="box">
          <?php
          $select_message = $conn->prepare("SELECT * FROM `message`");
          $select_message->execute();
          $number_of_msg = $select_message->rowcount();
          ?>
          <h3><?=$number_of_msg; ?></h3>
          <p>unread messages</p>
          <a href="Admin_message.php" class="btn">see message</a>
        </div>

         <div class="box">
          <?php
          $select_products = $conn->prepare("SELECT * FROM `products` WHERE seller_id= ?");
          $select_products->execute([$seller_id]);
          $number_of_products = $select_products->rowcount();
          ?>
          <h3><?=$number_of_products; ?></h3>
          <p>products added</p>
          <a href="Add_products.php" class="btn">add products</a>
        </div>


    </div>
   </section>

</div>

</body> 
</html>