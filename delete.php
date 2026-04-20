<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM books WHERE id=$id";

if(mysqli_query($conn, $sql)){
    echo "Book Deleted Successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>