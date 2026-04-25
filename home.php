<?php
session_start();
?>

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<h2>Book Store</h2>

<form action="cart.php" method="post">

<!--  ACADEMIC BOOKS -->
<h3>Academic Books</h3>
<input type="radio" name="book" value="Engineering Mathematics"> Engineering Mathematics<br>
<input type="radio" name="book" value="Digital Electronics"> Digital Electronics<br>
<input type="radio" name="book" value="Data Structures"> Data Structures<br>
<input type="radio" name="book" value="C Programming">C Programming</option><br>
<input type="radio" name="book" value="Python Basics">Python Basics</option><br>
<input type="radio" name="book" value="Web Development">Web Development</option><br>

<br>

<!--  NOVELS -->
<h3>Novels</h3>
<input type="radio" name="book" value="Harry Potter"> Harry Potter<br>
<input type="radio" name="book" value="The Alchemist"> The Alchemist<br>
<input type="radio" name="book" value="Wings of Fire"> Wings of Fire<br>

<br>

<!-- STORY BOOKS -->
<h3>Story Books</h3>
<input type="radio" name="book" value="Panchatantra"> Panchatantra<br>
<input type="radio" name="book" value="Tenali Rama"> Tenali Rama<br>
<input type="radio" name="book" value="Akbar Birbal"> Akbar Birbal<br>

<br>

<!-- OTHERS -->
<h3>Others</h3>
<input type="radio" name="book" value="Comics"> Comics<br>
<input type="radio" name="book" value="Magazines"> Magazines<br>

<br><br>

Quantity:
<input type="number" name="quantity" min="1" required><br><br>

<input type="submit" name="add" value="Add to Cart">

</form>

<br>
<a href="cart.php">Go to Cart</a>