<?php
session_start();
$id = $_SESSION["authUser"]["id"];
include "connectionOnDatabase.php";

$sql= "SELECT * FROM categories WHERE user_id=$id ";
$result=$connetion->query($sql);
echo $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view category </title>
</head>
<body>
    <table border="1px" width="100%">
        <tr>
            <th>category name </th>
            <th>category numder </th>
           <th>image </th>
</tr>
<?php 
if($result->num_rows != 0){
    while($row = $result->fetch_assoc()){?>
<tr>
    <td>
<?php echo $row["category_name"] ?>
    </td>
    <td>
        <?php echo $row["created_at"] ?>
</td>
    <td>
        <?php echo $row["cateegory_image"] ?>
    </td>
    </tr>

   <?php }
}
?>

    
</body>
</html>