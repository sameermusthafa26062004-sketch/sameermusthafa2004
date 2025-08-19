<?php
include 'dbconnection.php';
include 'admintemplate/header.php';
include 'admintemplate/sidebar.php';
?>
<main id="main" class="main1">
  <body style="background-color:white;">
    <div class="card">
      <center>
        <form method="post" class="form2" action="addsitefun.php" enctype="multipart/form-data">
          <h1 class="h2">Settings</h1>

          <label class="fontstyle">Site Settings:</label><br>
          <input type="text" class="input-style" name="sitesettings" placeholder="Site name" required><br>

          <label class="fontstyle">Upload File:</label><br>
          <input type="file" class="formcontrol1" name="uploadfile" required><br>

          <label class="fontstyle">Address:</label><br>
          <input type="text" class="input-style" name="address" placeholder="Address" required><br>

          <label class="fontstyle">Contact:</label><br>
          <input type="text" class="input-style" name="contact" placeholder="Contact" required><br>
          <label class="fontstyle">email:</label><br>
          <input type="text" class="input-style" name="email" placeholder="email" required><br><br>
          <label class="fontstyle">introimage:</label><br>
          <input type="file" class="input-style" name="introimage" placeholder="introimage" required><br><br>


          <button type="submit" class="login" name="submit">Submit</button>
        </form>
      </center>
    </div>
  </body>
</main>