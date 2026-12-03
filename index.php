<?php
/**
 * ecobriket menggunakan index.html sebagai halaman utama statis.
 * Arahkan pengunjung dari alamat lama index.php ke halaman utama.
 */
header('Location: index.html', true, 301);
exit;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="refresh" content="0; url=index.html">
  <meta name="robots" content="noindex">
  <title>Mengarahkan ke ecobriket</title>
</head>
<body>
  <p>Halaman utama ecobriket telah dipindahkan. <a href="index.html">Buka website ecobriket</a>.</p>
</body>
</html>
