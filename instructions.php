<?php

include "includes/db.php";

$sql="SELECT * FROM Instruction";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

echo $row['content'];

echo "<hr>";

}

?>