<?php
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
    'nama' => 'EA SPORTS FC 25 Ultimate Edition',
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
];

$game_id = $_GET['game'] ?? '';
$data = $games[$game_id] ?? null;

if (!$data) {
  echo "<h2>Game tidak ditemukan</h2>";
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Beli <?= htmlspecialchars($data['nama']) ?></title>
  <link rel="icon" type="image/png" href="logo/logo.png">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background-color: #1e1e1e;
      color: #333;
    }
    .container {
      max-width: 900px;
      margin: 50px auto;
      display: flex;
      gap: 40px;
      background-color: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
      animation: fadeIn 0.7s ease;
    }
    .gambar img {
      width: 300px;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }
    .gambar img:hover {
      transform: scale(1.05);
    }
    .info {
      flex: 1;
    }
    .info h2 {
      font-size: 26px;
      margin-bottom: 15px;
    }
    .harga {
      font-size: 22px;
      color: #1e1e1e;
      font-weight: bold;
      margin-bottom: 25px;
    }
    .info label {
      display: block;
      margin-bottom: 5px;
      font-weight: 500;
    }
    .info select {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
      transition: border-color 0.3s ease;
    }
    .info select:focus {
      border-color: #007bff;
      outline: none;
    }

    .info button {
      background-color: #1e1e1e;
      color: white;
      font-weight: bold;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .info button:hover {
      background-color: #0056b3;
    }

    .payment-options {
  display: grid;
  gap: 15px;
  margin-bottom: 20px;
}
.payment-options label {
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 10px;
  cursor: pointer;
  transition: background-color 0.3s;
}
.payment-options label:hover {
  background-color: #f0f0f0;
}
.payment-options input[type="radio"] {
  accent-color: #007bff;
  transform: scale(1.2);
}
.payment-options img {
  width: 40px;
  height: auto;
}

.btn-back {
      position: absolute;       
      top: 20px;
      left: 20px;
      background: none;
      color: whitesmoke;          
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


    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<div class="container">
  <div class="gambar">
    <img src="<?= htmlspecialchars($data['gambar']) ?>" alt="<?= htmlspecialchars($data['nama']) ?>">
  </div>
  <div class="info">
    <h2><?= htmlspecialchars($data['nama']) ?></h2>
    <div class="harga"><?= $data['harga'] ?></div>

  <div class="payment-options">
  <label>
    <input type="radio" name="metode" value="qris">
    <img src="data:image/jpeg;base64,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" alt="QRIS">

  </label>
  <label>
    <input type="radio" name="metode" value="dana">
    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/72/Logo_dana_blue.svg/512px-Logo_dana_blue.svg.png" alt="DANA">
    
  </label>
  <label>
    <input type="radio" name="metode" value="gopay">
    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/86/Gopay_logo.svg/308px-Gopay_logo.svg.png" alt="GoPay">
    
  </label>
  <label>
    <input type="radio" name="metode" value="ovo">
    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/eb/Logo_ovo_purple.svg/512px-Logo_ovo_purple.svg.png" alt="OVO">
    
  </label>
</div>


  <button type="submit">Lanjutkan Pembayaran</button>
</form>
  </div>
</div>

<a href="javascript:history.back()" class="btn-back">
  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon">
    <polyline points="15 18 9 12 15 6" />
  </svg>
  Kembali
</a>

</body>
</html>
