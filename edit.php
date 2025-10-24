<?php
include('config.php');
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Produk - CloudSecure</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Edit Produk</h2>
    <form method="POST" action="">
      <label>Nama Produk</label>
      <input type="text" name="name" value="<?= $row['name'] ?>" required>

      <label>Kategori</label>
      <input type="text" name="category" value="<?= $row['category'] ?>" required>

      <label>Harga</label>
      <input type="number" name="price" value="<?= $row['price'] ?>" step="0.01" required>

      <label>Stok</label>
      <input type="number" name="stock" value="<?= $row['stock'] ?>" required>

      <button type="submit" name="update" class="btn-edit">Perbarui</button>
      <a href="index.php" class="btn-back">Kembali</a>
    </form>
  </div>

<?php
if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $category = $_POST['category'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];

  $conn->query("UPDATE products SET name='$name', category='$category', price='$price', stock='$stock' WHERE id=$id");
  header("Location: index.php");
}
?>
</body>
</html>
