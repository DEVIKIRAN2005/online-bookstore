<?php
include 'db.php';

$result = $conn->query("SELECT * FROM orders");

echo "<h2>All User Orders</h2>";

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Username</th>
<th>Book</th>
<th>Quantity</th>
</tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['username']}</td>
    <td>{$row['book_name']}</td>
    <td>{$row['quantity']}</td>
    </tr>";
}

echo "</table>";
?>