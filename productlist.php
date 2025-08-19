 
<?php
include 'dbconnection.php'; // 2 levels up to root
include 'admintemplate/header.php'; // 2 levels up to root
include 'admintemplate/sidebar.php'; // 2 levels up to root


$sql ="SELECT * FROM product";
$result = mysqli_query($conn, $sql);
?>
<main id="main" class="main">
 <div class="student"style ="background-color:white;  color: black;
    border:1px solid ;
    padding: 50px;
    width:100%;">

        <div class="heading">

    <h1>productlist</h1>
    <a href="addproduct.php">
   <center> <button type="submit" class="addbtm" name="submit" >Add product</button></a><br><br></center>
</div>

    <table class= "styled-table">
                    <thead>
                    <tr class="tabler">
                        <th class="tableh">name</th>
                        <th class="tableh">description</th>
                        <th class="tableh">price</th>
                        <th class="tableh">uploadfile</th>
                        <th class="tableh">action</th>
                    
                    </tr>
            </thead>
            <?php
            if (mysqli_num_rows($result)> 0) {
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr class="tabler">
                        <td class="tabled"><?php echo $row['food']; ?></td>
                        <td class="tabled"><?php echo $row['description']; ?></td>
                        <td class="tabled"><?php echo $row['price']; ?></td>
                        <td><img src="upload/<?php echo $row['image']; ?>"width="100px" height="100px"></td>
                        <td class="tabled">
                            <a href="productedit.php?id=<?php echo $row['id']; ?>">✏️Edit</a>
                            <a href="productdelete.php?id=<?php echo $row['id']; ?>">🚫Delete</a>
                            

                        </td>
                    </tr>
            <?php
                }
            }
            ?>

        </table>
    </div>
    </main>
                        
