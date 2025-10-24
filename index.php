<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>CloudSecure - Product Management</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>📦 Data Produk</h2>
    <a href="add.php" class="btn-add">+ Tambah Produk</a>
    <table>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
      <?php
        $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
        $no = 1;
        while($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['category'] ?></td>
        <td>Rp <?= number_format($row['price'],2,',','.') ?></td>
        <td><?= $row['stock'] ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
          <a href="delete.php?id=<?= $row['id'] ?>" class="btn-del" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
