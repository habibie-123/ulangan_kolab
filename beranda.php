<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Beranda</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: #f4f1ee;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 32px 16px;
  }

  .cards {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 32px;
  }

  .card {
    background: #fff;
    border-radius: 16px;
    padding: 28px 24px;
    width: 160px;
    text-align: center;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    border: 1px solid #e8e4e0;
  }

  .avatar {
    width: 56px; height: 56px;
    border-radius: 50%;
    margin: 0 auto 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; font-weight: 700; color: #fff;
  }

  .avatar.owner { background: #2d6a4f; }
  .avatar.kol1  { background: #1d3557; }
  .avatar.kol2  { background: #6d3b47; }

  .card-name { font-size: 0.88rem; font-weight: 700; color: #1a1a1a; margin-bottom: 4px; }
  .card-role { font-size: 0.7rem; color: #aaa; text-transform: uppercase; letter-spacing: 0.06em; }

  .btn-nilai {
    display: inline-block;
    background: #1a1a1a;
    color: #fff;
    text-decoration: none;
    padding: 13px 36px;
    border-radius: 100px;
    font-size: 0.88rem;
    font-weight: 700;
    transition: background 0.2s, transform 0.15s;
  }
  .btn-nilai:hover { background: #333; transform: translateY(-2px); }
</style>
</head>
<body>

<?php
$members = [
  ['nama' => 'Muhammmad Habiie Rahmansyah', 'inisial' => 'BS', 'peran' => 'Owner',         'css' => 'owner'],
  ['nama' => 'Raihan Zaky Ramadhan', 'inisial' => 'RK', 'peran' => 'Kolaborator 1', 'css' => 'kol1'],
  ['nama' => 'Rana Kusuma',  'inisial' => 'DW', 'peran' => 'Kolaborator 2', 'css' => 'kol2'],
];
?>

<div class="cards">
  <?php foreach ($members as $m): ?>
  <div class="card">
    <div class="avatar <?= $m['css'] ?>"><?= $m['inisial'] ?></div>
    <div class="card-name"><?= $m['nama'] ?></div>
    <div class="card-role"><?= $m['peran'] ?></div>
  </div>
  <?php endforeach; ?>
</div>

<a href="nilai.php" class="btn-nilai">Lihat Nilai →</a>

</body>
</html>