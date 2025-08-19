 
<?php
include 'dbconnection.php'; // 2 levels up to root
include 'admintemplate/header.php'; // 2 levels up to root
include 'admintemplate/sidebar.php'; // 2 levels up to root


$sql ="SELECT * FROM settings";
$result = mysqli_query($conn, $sql);
?>
<main id="main" class="main">
 <div class="student"style ="background-color:white;  color: black;
    border:1px solid ;
    padding: 50px;
    width:100%;">

        <div class="heading">

    <h1 style="display:inline;"> settings</h1>
    <a href="addsite.php">
    <button type="submit" class="addbtn" name="submit" >add settings</button></a>
    <background 
</div>

    <table class= "styled-table">
                    <thead>
                    <tr class="tabler">
                        <th class="tableh">sitesettings</th>
                        <th class="tableh">logo</th>
                        <th class="tableh">address</th>
                        <th class="tableh">contact</th>
                        <th class="tableh">email</th>
                        <th class="tableh">introimage</th>

                        <th class="tableh">action</th>
                     
                    </tr>
            </thead>
            <?php
            if (mysqli_num_rows($result)> 0) {
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr class="tabler">
                        <td class="tabled"><?php echo $row['sitesettings']; ?></td>
                        <td class="tabled"><?php echo $row['image']; ?></td>
                        
                        <td class="tabled"><?php echo $row['address']; ?></td>
                        <td class="tabled"><?php echo $row['contact']; ?></td>
                        
                        <td class="tabled"><?php echo $row['email']; ?></td>
                        <td class="tabled"><?php echo $row['introimage']; ?></td>
                        
                            <td class="tabled">
                            <a href="editsite.php?id=<?php echo $row['id']; ?>">✏️Edit</a>
                            <a href="deletesite.php?id=<?php echo $row['id']; ?>">🚫Delete</a>
                            

                        </td>
                            

                    
                    </tr>
            <?php
                }
            }
            ?>

        </table>
    </div>
    </main>
                        
