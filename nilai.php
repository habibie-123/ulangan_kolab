<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nilai</title>
 <!-- TES TES TES -->
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
<style>
  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: #f4f1ee;
    min-height: 100vh;
    padding: 40px 16px;
  }

  .container { max-width: 480px; margin: 0 auto; }

  .back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    color: #888;
    font-size: 0.82rem;
    font-weight: 500;
    margin-bottom: 28px;
    transition: color 0.15s;
  }
  .back:hover { color: #1a1a1a; }

  h1 {
    font-family: 'DM Serif Display', serif;
    font-size: 1.8rem;
    color: #1a1a1a;
    margin-bottom: 24px;
  }

  .card {
    background: #fff;
    border-radius: 16px;
    padding: 20px 24px;
    margin-bottom: 14px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    border: 1px solid #e8e4e0;
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .avatar {
    width: 48px; height: 48px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 1rem; color: #fff;
    flex-shrink: 0;
  }

  .avatar.owner { background: #2d6a4f; }
  .avatar.kol1  { background: #1d3557; }
  .avatar.kol2  { background: #6d3b47; }

  .info { flex: 1; }
  .info-nama  { font-weight: 700; font-size: 0.95rem; color: #1a1a1a; }
  .info-peran { font-size: 0.75rem; color: #aaa; margin-top: 2px; }

  .nilai-num {
    font-family: 'DM Serif Display', serif;
    font-size: 1.8rem;
    color: #1a1a1a;
  }
</style>
</head>
<body>
<div class="container">

<a href="index.php" class="back">← Kembali</a>
<h1>Nilai</h1>

<?php
$data = [
  ['nama' => 'Muhammaad Habibie Ramansyah', 'inisial' => 'BS', 'peran' => 'Owner',         'css' => 'owner', 'nilai' => 88],
  ['nama' => 'Raihan Zaky Ramadhan', 'inisial' => 'RK', 'peran' => 'Kolaborator 1', 'css' => 'kol1',  'nilai' => 91],
  ['nama' => 'Deni Wijaya',  'inisial' => 'DW', 'peran' => 'Kolaborator 2', 'css' => 'kol2',  'nilai' => 85],
];

foreach ($data as $d):
?>
<div class="card">
  <div class="avatar <?= $d['css'] ?>"><?= $d['inisial'] ?></div>
  <div class="info">
    <div class="info-nama"><?= $d['nama'] ?></div>
    <div class="info-peran"><?= $d['peran'] ?></div>
  </div>
  <div class="nilai-num"><?= $d['nilai'] ?></div>
</div>
<?php endforeach; ?>

</div>
</body>
</html>
