<?php
session_start();
include 'db.php';

$username = $_SESSION['username'];

echo "<h2>Order Placed Successfully!</h2>";

if(!empty($_SESSION['cart'])) {

    foreach($_SESSION['cart'] as $item) {

        $book = $item['book'];
        $quantity = $item['quantity'];

        $sql = "INSERT INTO orders (username, book_name, quantity)
                VALUES ('$username', '$book', '$quantity')";

        $conn->query($sql);
    }

    // Clear cart after checkout
    unset($_SESSION['cart']);
}

$result = $conn->query("SELECT * FROM orders WHERE username='$username'");

echo "<h3>Your Orders</h3>";

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Book</th>
<th>Quantity</th>
</tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['book_name']}</td>
    <td>{$row['quantity']}</td>
    </tr>";
}

echo "</table>";
?>