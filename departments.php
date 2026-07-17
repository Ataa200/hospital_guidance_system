<?php

include "includes/db.php";

$sql = "SELECT * FROM Department";

$result = mysqli_query($conn,$sql);

?>

<h2>Departments</h2>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<h3>

<?php
echo $row['name'];
?>

</h3>

<p>

Location:
<?php
echo $row['location'];
?>

</p>

<hr>

<?php

}

?>