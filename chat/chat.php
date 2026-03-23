<?php 
  
  include_once "config.php";
  include_once "header.php";
?>

<body>
  <div class="wrapper">
    <section class="chat-area">
      <header>
        <?php 
          $user_id = mysqli_real_escape_string($conn, $_GET['user_id']);
          
          // Check if the user is a buyer or farmer
          $buyer_query = mysqli_query($conn, "SELECT * FROM buyerregistration WHERE unique_id = {$user_id}");
          $farmer_query = mysqli_query($conn, "SELECT * FROM farmerregistration WHERE unique_id = {$user_id}");

          if(mysqli_num_rows($buyer_query) > 0){
            $row = mysqli_fetch_assoc($buyer_query);
          } elseif(mysqli_num_rows($farmer_query) > 0) {
            $row = mysqli_fetch_assoc($farmer_query);
          } else {
            header("location:users.php");
          }
        ?>
        <a href="users.php" class="back-icon"><i class="fas fa-arrow-left"></i></a>
         
        <div class="details">
          <span><?php echo $row['buyer_name'] ?? $row['farmer_name']; ?></span>
           
        </div>
      </header>
      <div class="chat-box">

      </div>
      <form action="#" class="typing-area">
        <input type="text" class="incoming_id" name="incoming_id" value="<?php echo $user_id; ?>" hidden>
        <input type="text" name="message" class="input-field" placeholder="Type a message here..." autocomplete="off">
        <button><i class="fab fa-telegram-plane"></i></button>
      </form>
    </section>
  </div>

  <script src="chat.js"></script>

</body>
</html>
