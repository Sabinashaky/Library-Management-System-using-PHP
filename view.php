<?php
include 'db.php';

$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);

echo "<h2>Book List</h2>";
echo "<table border='1'>
<tr>
<th>ID</th>
<th>Title</th>
<th>Author</th>
<th>Price</th>
<th>Action</th>
</tr>";

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>
    <td>".$row['id']."</td>
    <td>".$row['title']."</td>
    <td>".$row['author']."</td>
    <td>".$row['price']."</td>
    <td><a href='delete.php?id=".$row['id']."'>Delete</a></td>
    </tr>";
}

echo "</table>";
?>