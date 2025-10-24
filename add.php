<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Produk - CloudSecure</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Tambah Produk</h2>
    <form method="POST" action="">
      <label>Nama Produk</label>
      <input type="text" name="name" required>

      <label>Kategori</label>
      <input type="text" name="category" required>

      <label>Harga</label>
      <input type="number" name="price" step="0.01" required>

      <label>Stok</label>
      <input type="number" name="stock" required>

      <button type="submit" name="save" class="btn-add">Simpan</button>
      <a href="index.php" class="btn-back">Kembali</a>
    </form>
  </div>

<?php
if (isset($_POST['save'])) {
  $name = $_POST['name'];
  $category = $_POST['category'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];

  $sql = "INSERT INTO products (name, category, price, stock) VALUES ('$name', '$category', '$price', '$stock')";
  if ($conn->query($sql)) {
    header("Location: index.php");
  } else {
    echo "Gagal menyimpan data";
  }
}
?>
</body>
</html>
