<?php
session_start();

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add item to cart
if(isset($_POST['add'])) {
    $book = $_POST['book'];
    $quantity = $_POST['quantity'];

    $_SESSION['cart'][] = [
        'book' => $book,
        'quantity' => $quantity
    ];
}
?>

<h2>Your Cart</h2>

<table border="1">
<tr>
    <th>Book</th>
    <th>Quantity</th>
</tr>

<?php
if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        echo "<tr>
                <td>{$item['book']}</td>
                <td>{$item['quantity']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='2'>Cart is empty</td></tr>";
}
?>

</table>

<br>
<a href="home.php">Add More Books</a><br><br>
<a href="checkout.php">Proceed to Checkout</a>