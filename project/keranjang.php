<?php
session_start();

if (isset($_POST['hapus_index'])) {
    $hapusIndex = $_POST['hapus_index'];
    if (isset($_SESSION['keranjang'][$hapusIndex])) {
        unset($_SESSION['keranjang'][$hapusIndex]);
        $_SESSION['keranjang'] = array_values($_SESSION['keranjang']); // Reset index
    }

    header("Location: keranjang.php");
    exit;
}
$keranjang = $_SESSION['keranjang'] ?? [];

// Data game
$games = [
   'gta-v' => [
    'nama' => 'Grand Theft Auto V',
    'harga' => 'Rp 439.000',
    'gambar' => 'https://media.rockstargames.com/rockstargames/img/global/news/upload/actual_1364906194.jpg'
  ],
  'gta-vi' => [
    'nama' => 'Grand Theft Auto VI',
    'harga' => 'Rp ???.???',
    'gambar' => 'https://cdn2.steamgriddb.com/thumb/428bacd98e1c1d255bbbf43770c6e8c5.jpg'
  ],
  'forza-horizon-5' => [
    'nama' => 'Forza Horizon 5',
    'harga' => 'Rp 699.000',
    'gambar' => 'https://cdn.mobygames.com/covers/10095777-forza-horizon-5-windows-apps-front-cover.jpg'
  ],
  'upin-ipin-universe' => [
  'nama' => 'Upin & Ipin Universe',
  'harga' => 'Rp 654.452',
  'gambar' => 'https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/c95371c1-3a56-470d-bb54-97d5e5acc170/dk6sfid-6cd8b935-5f08-42cd-906f-a25dfb7422a7.jpg/v1/fill/w_194,h_259,q_75,strp/upin_ipin_universe_2_0__mobile__free_download_by_modfyphihi_dk6sfid-fullview.jpg?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MjU5IiwicGF0aCI6IlwvZlwvYzk1MzcxYzEtM2E1Ni00NzBkLWJiNTQtOTdkNWU1YWNjMTcwXC9kazZzZmlkLTZjZDhiOTM1LTVmMDgtNDJjZC05MDZmLWEyNWRmYjc0MjJhNy5qcGciLCJ3aWR0aCI6Ijw9MTk0In1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmltYWdlLm9wZXJhdGlvbnMiXX0.xVYkgWqbhgZLVM_S9FLhIn6aCulRFLOjztpIcnb6yoM'
  ],

  'black-myth-wukong' => [
    'nama' => 'Black Myth: Wukong',
    'harga' => 'Rp 829.000',
    'gambar' => 'https://cdn2.steamgriddb.com/thumb/294dbeaa35d3fd15a7eb0843e65272ee.jpg'
  ],
  'outlast-ii' => [
    'nama' => 'Outlast II',
    'harga' => 'Rp 699.999',
    'gambar' => 'https://cdn2.steamgriddb.com/grid/7701bb8ec100bf0b41cc80e380923bfc.png'
  ],
  'ea-sports-fc-25-ultimate-edition' => [
    'nama' => 'EA SPORTS FC 25 Ultimate',
    'harga' => 'Rp 930.000',
    'gambar' => 'https://cdn2.steamgriddb.com/thumb/9e07a46d32757ce89820ff3db227d17f.jpg'
  ],
  'the-last-of-us-part-I' => [
    'nama' => 'The Last of Us™ Part I',
    'harga' => 'Rp 879.000',
    'gambar' => 'https://cdn2.steamgriddb.com/grid/c840da4d342a29827b6c907c03a76f80.png'
  ],
  'marvel-spider-man-2' => [
    'nama' => 'Marvel’s Spider-Man 2',
    'harga' => 'Rp 703.200',
    'gambar' => 'https://cdn.mobygames.com/7592f710-7e63-11ee-98f4-02420a00012a.webp'
  ],
  'valorant' => [
    'nama' => 'Valorant',
    'harga' => 'Gratis',
    'gambar' => 'https://cdn2.steamgriddb.com/grid/7d604cf06abf5866f5f3a2fbd0deacf9.png'
  ],
  'the-last-of-us-part-II-remastered' => [
    'nama' => 'The Last Of Us™ Part II-Remastered',
    'harga' => 'Rp 729.000',
    'gambar' => 'https://cdn2.steamgriddb.com/thumb/0230061ed918ad8c48635cd123e28eff.jpg'
  ],
  'red-dead-redemption-2' => [
    'nama' => 'Red Dead Redemption 2',
    'harga' => 'Rp. 879.000',
    'gambar' => 'https://cdn2.steamgriddb.com/grid/3940304b536796dcc176aa83203a3955.png'
  ],
  'god-of-war' => [
    'nama' => 'God Of War',
    'harga' => 'Rp 300.000',
    'gambar' => 'https://cdn2.steamgriddb.com/thumb/5855660034a74cfe0e5fc8d57d17f4ac.jpg'
  ],
  'cyberpunk-2077' => [
    'nama' => 'Cyberpunk 2077',
    'harga' => 'Rp 699.999',
    'gambar' => 'https://cdn2.steamgriddb.com/thumb/055c25fa28c4eb8c6bb0672e557eef80.jpg'
  ],
   'resident-evil-4' => [
    'nama' => 'Resident Evil 4',
    'harga' => 'Rp 519.000',
    'gambar' => 'https://cdn2.steamgriddb.com/thumb/0e82bab1916672a2da837a8bb4dfc476.jpg'
  ],
  'naruto-boruto-ultimate-ninja-storm-connections' => [
     'nama' => 'Naruto X Boruto Ultimate Ninja STORM Connections',
     'harga' => 'Rp 299.500',
     'gambar' => 'https://cdn2.steamgriddb.com/thumb/e31d5e6792d2e1732dfb3f35a30c9941.jpg'
 ],
  // Tambahkan game lainnya
];

// Tangkap dari URL
$gameId = $_GET['game'] ?? '';

// Simpan ke keranjang
if ($gameId && isset($games[$gameId])) {
  $_SESSION['keranjang'][] = $games[$gameId];
}

// Ambil isi keranjang
$keranjang = $_SESSION['keranjang'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang Belanja</title>
  <link rel="icon" type="image/png" href="logo/logo.png">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f7f7f7;
      padding: 30px;
    }
    h1 {
      text-align: center;
      color: #333;
    }
    .container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-top: 20px;
    }
    .card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      width: 220px;
      overflow: hidden;
      transition: 0.3s;
    }
    .card:hover {
      transform: scale(1.03);
    }
    .card img {
      width: 100%;
      height: 350px;
      object-fit: cover;
    }
    .card-body {
      padding: 15px;
    }
    .card-title {
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 8px;
    }
    .card-price {
      font-size: 16px;
      color: #27ae60;
      margin-bottom: 10px;
    }

    .btn-back {
      position: absolute;       
      top: 20px;
      left: 20px;
      background: none;
      color: #1e3a8a;          
      padding: 30px 30px;
      font-size: 16px;
      font-weight: 600;
      text-decoration: none;
     border: none;
     border-radius: 0;
     transition: all 0.2s ease-in-out;
    }

    .btn-back:hover {
      color: #2563eb;            
      text-decoration: underline;
      transform: translateY(-1px);
}


  </style>
</head>
<body>
  <h1>Keranjang Kamu</h1>

  <div class="container">
    <?php if (count($keranjang) > 0): ?>
      <?php foreach ($keranjang as $index => $item): ?>
        <div class="card">
          <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>">
          <div class="card-body">
            <div class="card-title"><?= htmlspecialchars($item['nama']) ?></div>
            <div class="card-price"><?= htmlspecialchars($item['harga']) ?></div>

            <!-- 🔴 Tombol Hapus -->
            <form action="keranjang.php" method="POST" style="margin-top: 10px;">
            <input type="hidden" name="hapus_index" value="<?= $index ?>">
            <button type="submit" style="
               background-color: #dc3545;
               color: white;
               border: none;
               padding: 6px 12px;
               border-radius: 5px;
               cursor: pointer;
              ">
               Hapus
              </button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p style="text-align:center; color:#888;">Keranjang masih kosong.</p>
    <?php endif; ?>

    <a href="javascript:history.back()" class="btn-back">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
    <polyline points="15 18 9 12 15 6" />
  </svg>
  Kembali
</a>

    
  </div>
</body>
</html>
