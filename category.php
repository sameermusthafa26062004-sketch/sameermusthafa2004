 
<?php
include 'dbconnection.php'; // 2 levels up to root
include 'admintemplate/header.php'; // 2 levels up to root
include 'admintemplate/sidebar.php'; // 2 levels up to root


$sql ="SELECT * FROM category";
$result = mysqli_query($conn, $sql);
?>
<main id="main" class="main">
 <div class="student"style ="background-color:white;  color: black;
    border:1px solid ;
    padding: 50px;
    width:100%;">

        <div class="heading">

    <h1 style="display:inline;"> category</h1>
    <a href="addcategory.php">
    <button type="submit" class="addbtn" name="submit" >Add product</button></a>
    <background 
</div>

    <table class= "styled-table">
                    <thead>
                    <tr class="tabler">
                        <th class="tableh">name</th>
                        <th class="tableh">description</th>

                        <th class="tableh">action</th>
                     
                    </tr>
            </thead>
            <?php
            if (mysqli_num_rows($result)> 0) {
                while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr class="tabler">
                        <td class="tabled"><?php echo $row['name']; ?></td>
                        <td class="tabled"><?php echo $row['description']; ?></td>

                        <td>
                            <a href="categoryedit.php?id=<?php echo $row['id']; ?>">✏️Edit</a>
                            <a href="categorydelete.php?id=<?php echo $row['id']; ?>">🚫Delete</a>
                            

                        </td>
                    </tr>
            <?php
                }
            }
            ?>

        </table>
    </div>
    </main>
                        
