<?php
include 'db.php';

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];

    $sql = "INSERT INTO books(title, author, price) VALUES('$title','$author','$price')";
    
    if(mysqli_query($conn, $sql)){
        echo "Book Added Successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<form method="post">
    Title: <input type="text" name="title"><br>
    Author: <input type="text" name="author"><br>
    Price: <input type="text" name="price"><br>
    <input type="submit" name="submit" value="Add Book">
</form>