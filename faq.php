<?php

include "includes/db.php";

$sql="SELECT * FROM FAQ";

$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result))
{

echo "<h3>";

echo $row['question'];

echo "</h3>";

echo $row['answer'];

echo "<hr>";

}

?>