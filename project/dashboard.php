<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Gamelane</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Icon & Font -->
  <link rel="icon" type="image/png" href="logo/logo.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background-color: #121212;
      color: white;
      display: flex;
    }


.sidebar {
  position: fixed;
  left: 0;
  top: 0;
  width: 220px;
  height: 100vh;
  background: linear-gradient(135deg, #1f1f2e, #29293d);
  color: white;
  padding: 30px 20px;
  box-shadow: 2px 0 15px rgba(0, 255, 200, 0.08);
  font-family: 'Segoe UI', sans-serif;
  display: flex;
  flex-direction: column;
  gap: 20px;
  z-index: 1000;
  overflow: hidden;
}

.logo-img {
  position: absolute;
  top: -10px;    /* jarak dari atas */
  left: 20px;  /* jarak dari kanan */
  width: 100px;  /* ukuran lebih kecil */
  height: auto;
  filter: drop-shadow(0 0 6px #00ffc8);
  transition: transform 0.3s ease;
}

.logo-img:hover {
  transform: scale(1.05);
}

.user-info {
  font-size: 14px;
  margin-top:40px;
  margin-bottom: 25px;
  color: #cccccc;
  border-bottom: 1px solid #3a3a50;
  padding-bottom: 10px;
}

.sidebar a {
  text-decoration: none;
  color: #ffffff;
  padding: 12px 14px;
  border-radius: 10px;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 15px;
  background-color: rgba(255, 255, 255, 0.02);
}

.sidebar a:hover {
  background-color: #00ffc857;
  box-shadow: 0 0 8px #00ffc8aa;
  transform: translateX(6px);
}

.sidebar .keranajng-link {
  background-color: linear-gradient(135deg, #1f1f2e, #29293d);
  color: white;
  font-weight: bold;
}

.sidebar .keranajng-link:hover {
  background-color: #00ffc8;
  box-shadow: 0 0 8px #00ffc7;
}

.sidebar .logout-link {
  margin-top: auto;
  background-color: #e53935;
  font-weight: bold;
}

.sidebar .logout-link:hover {
  background-color: #f44336;
  box-shadow: 0 0 8px #f44336aa;
}

.icon {
  width: 20px;
  height: 20px;
  fill: white;
  transition: transform 0.3s ease, fill 0.3s ease;
}

.sidebar a:hover .icon {
  transform: scale(1.2) rotate(5deg);
  fill: #00ffc8;
}


    .main {
      margin-left: 220px;
      padding: 30px;
      flex: 1;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .header h1 {
      color: #66c0f4;
      font-size: 26px;
    }

    .username {
      font-size: 14px;
      color: #aaa;
    }

    .games {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .card {
      background-color: #1e1e1e;
      border-radius: 12px;
      padding: 15px;
      transition: 0.3s;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card img {
      width: 100%;
      height: 350px;
      object-fit:cover;
      object-position:top;
      border-radius: 10px;
      margin-bottom: 10px;
    }

    .card img.no-position {
      object-position: unset;
   }

    .card h3 {
      font-size: 18px;
      margin-bottom: 6px;
      color: #fff;
    }

    .card p {
      font-size: 13px;
      color: #aaa;
      margin-bottom: 8px;
    }

    .price {
      font-size: 16px;
      color: #66c0f4;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .logout-link {
      display: inline-block;
      margin-top: 10px;
      font-size: 14px;
      color: #ff4d4d;
      text-decoration: none;
    }

    .logout-link:hover {
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
      .main {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

<div id="toast-container" style="
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 1000;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 10px;
"></div>


  <div class="sidebar">
  <img src="logo/gamerlane.png" alt="Gamelane Logo" class="logo-img">
  <p class="user-info">👤 <?= $_SESSION['username']; ?></p>

  <!-- Semua Game -->
  <a href="#">
    <svg class="icon" viewBox="0 0 24 24"><path d="M8 4v16l11-8z" /></svg>
    Semua Game
  </a>

  <!-- Keranjang -->
  <a class="keranjang-link" href="keranjang.php">
    <svg class="icon" viewBox="0 0 24 24"><path d="M7 4h-2l-2 14h16l-2-14h-2" /></svg>
    Keranjang
  </a>

  <!-- Favorit -->
  <a href="#">
    <svg class="icon" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32c-5.4-4.91-9-8.08-9-11.54a5.5 5.5 0 0111 0c0 3.46-3.6 6.63-9 11.54z" /></svg>
    Favorit
  </a>

  <!-- Logout -->
  <a class="logout-link" href="logout.php">
    <svg class="icon" viewBox="0 0 24 24"><path d="M16 17l5-5-5-5v3h-9v4h9z" /></svg>
    Logout
  </a>
</div>
    <div class="main">
    <div class="games">
      <div class="card">
        <a href="detail.php?game=upin-ipin-universe">
         <img src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/c95371c1-3a56-470d-bb54-97d5e5acc170/dk6sfid-6cd8b935-5f08-42cd-906f-a25dfb7422a7.jpg/v1/fill/w_194,h_259,q_75,strp/upin_ipin_universe_2_0__mobile__free_download_by_modfyphihi_dk6sfid-fullview.jpg?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MjU5IiwicGF0aCI6IlwvZlwvYzk1MzcxYzEtM2E1Ni00NzBkLWJiNTQtOTdkNWU1YWNjMTcwXC9kazZzZmlkLTZjZDhiOTM1LTVmMDgtNDJjZC05MDZmLWEyNWRmYjc0MjJhNy5qcGciLCJ3aWR0aCI6Ijw9MTk0In1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmltYWdlLm9wZXJhdGlvbnMiXX0.xVYkgWqbhgZLVM_S9FLhIn6aCulRFLOjztpIcnb6yoM" alt="Game 1">
        </a>
          <h3>Upin & Ipin Universe</h3>
        <p>Genre: Aksi | Petualangan |</p>
        <p class="price">Rp 654.452</p>
      </div>

      <div class="card">
        <a href="detail.php?game=forza-horizon-5">
         <img class="no-position" src="https://cdn.mobygames.com/covers/10095777-forza-horizon-5-windows-apps-front-cover.jpg" alt="Game 2">
        </a>
        <p>Genre: Balap | Petualangan</p>
        <p class="price">Rp 699.000</p>
      </div>

      <div class="card">
        <a href="detail.php?game=gta-v">
         <img src="https://media.rockstargames.com/rockstargames/img/global/news/upload/actual_1364906194.jpg" alt="Game 3">
        </a>
        <h3>Grand Theft Auto V</h3>
        <p>Genre: Aksi | Petualangan | Open World</p>
        <p class="price">Rp 439.000</p>
      </div>

      <div class="card">
        <a href="detail.php?game=black-myth-wukong">
         <img src="https://cdn2.steamgriddb.com/thumb/294dbeaa35d3fd15a7eb0843e65272ee.jpg" alt="Game 4">
        </a>
        <h3>Black Myth Wukong</h3>
        <p>Genre:Aksi | RPG | Petualangan</p>
        <p class="price">Rp 829.000</p>
      </div>

      <div class="card">
        <a href="detail.php?game=outlast-ii">
         <img src="https://cdn2.steamgriddb.com/grid/7701bb8ec100bf0b41cc80e380923bfc.png" alt="Game 5">
        </a>
        <h3>Outlast II</h3>
        <p>Genre: Survival | Horror | First-Person Horror</p>
        <p class="price">Rp 699.999</p>
      </div>

      <div class="card">
        <a href="detail.php?game=ea-sports-fc-25-ultimate-edition">
         <img src="https://cdn2.steamgriddb.com/thumb/9e07a46d32757ce89820ff3db227d17f.jpg" alt="game 6">
        </a>
        <h3>EA SPORTS FC 25 Ultimate Edition</h3>
        <p>Genre:Olahraga | Simulasi</p>
        <p class="price"> Rp 239.000</p>
      </div>

      <div class="card">
        <a href="detail.php?game=gta-vi">
          <img src="https://cdn2.steamgriddb.com/thumb/428bacd98e1c1d255bbbf43770c6e8c5.jpg" alt="Game 7">
        </a>  
        <h3>Grand Theft Auto VI</h3>
        <p>Genre:Aksi | Petualangan | Open World </p>
        <p class="price"> Rp ???</p>
      </div>
      <div class="card">
        <a href="detail.php?game=the-last-of-us-part-I">
          <img src="https://cdn2.steamgriddb.com/grid/c840da4d342a29827b6c907c03a76f80.png" alt="Game 8">
        </a>
        <h3>The Last of Us™ Part I</h3>
        <p> Genre:Aksi | Petualangan</p>
        <p class="price"> Rp 879.000</p>
      </div>

      <div class="card">
        <a href="detail.php?game=marvel-spider-man-2">
         <img src="https://cdn.mobygames.com/7592f710-7e63-11ee-98f4-02420a00012a.webp" alt="Game 9">
        </a>
        <h3>Marvel’s Spider-Man 2</h3>
        <p>Genre: Aksi | Petualangan</p>
        <p class="price"> Rp 703.200</p>
      </div>
      <div class="card">
        <a href="detail.php?game=valorant">
         <img src="https://cdn2.steamgriddb.com/grid/7d604cf06abf5866f5f3a2fbd0deacf9.png" alt="Game 10">
        </a>
        <h3>Valorant</h3>
        <P>Genre: Aksi | Menembak </p>
        <p class="price">Gratis</p>
  </div> 
      <div class="card">
        <a href="detail.php?game=the-last-of-us-part-II-remastered">
         <img src="https://cdn2.steamgriddb.com/thumb/0230061ed918ad8c48635cd123e28eff.jpg" alt="Game 11">
        </a>
        <h3>The Last of Us™ Part II Remastered</h3>
        <p> Genre:Aksi | Petualangan</p>
        <p class="price">Rp 829.000</p>
    </div>
     <div class="card">
      <a href="detail.php?game=red-dead-redemption-2">
       <img src="https://cdn2.steamgriddb.com/grid/3940304b536796dcc176aa83203a3955.png" alt="Game 12">
      </a>
      <h3>Red Dead Redemption 2</h3>
      <p>Genre:Aksi | Narasi | Open World</p>
      <p class="price">Rp 879.000</p>
     </div>

     <div class="card">
      <a href="detail.php?game=god-of-war">
        <img src="https://cdn2.steamgriddb.com/thumb/5855660034a74cfe0e5fc8d57d17f4ac.jpg" alt="Game 13">
      </a>
      <h3>God Of War</h3>
      <p>Genre: Action | Adventure | Story Driven | Mythological Fantasy </p>
      <p class="price"> Rp 300.000</p>
  </div>

       <div class="card">
      <a href="detail.php?game=cyberpunk-2077">
        <img src="https://cdn2.steamgriddb.com/thumb/055c25fa28c4eb8c6bb0672e557eef80.jpg" alt="Game 14">
      </a>
      <h3>Cyberpunk 2077</h3>
      <p>Genre: Open-World | Action RPG | Sci-Fi   </p>
      <p class="price"> Rp 699.999</p>
  </div>

      <div class="card">
        <a href="detail.php?game=resident-evil-4">
          <img src="https://cdn2.steamgriddb.com/thumb/0e82bab1916672a2da837a8bb4dfc476.jpg" alt="Game 15">
        </a>
        <h3>Resident Evil 4</h3>
        <p>Genre: Aksi | Petualangan</p>
        <p class="price"> Rp 519.000</p>
      </div>

      <div class="card">
        <a href="detail.php?game=naruto-boruto-ultimate-ninja-storm-connections">
          <img src="https://cdn2.steamgriddb.com/thumb/e31d5e6792d2e1732dfb3f35a30c9941.jpg" alt="Game 16">
        </a>
        <h3>Naruto X Boruto Ultimate Ninja STORM Connections</h3>
        <p>Action | Fighting | Story-Rich | Anime Adaptation</p>
        <p class="price"> Rp 299.500</p>
      </div>

      <div class="card">
        <a href="detail.php?game=call-of-duty-modern-warfare">
          <img src="https://cdn2.steamgriddb.com/thumb/9911e478359ca0237360288cfcec02b9.jpg" alt="Game 17">
        </a>
        <h3>Call of Duty®: Modern Warfare®</h3>
        <p>Shooter | First-Person | Story-Rich | Modern Warfare | PvP | Co-op</p>
        <p class="price"> Rp 849.000</p>
      </div>

      <div class="card">
        <a href="detail.php?game=call-of-duty-modern-warfare-2">
          <img src="https://cdn2.steamgriddb.com/thumb/50f961e939dfd45b2aa881a3a0cd0117.png" alt="Game 18">
        </a>
        <h3>Call of Duty®: Modern Warfare® II</h3>
        <p>Shooter | First-Person | Story-Rich | Modern Warfare | PvP | Co-op</p>
        <p class="price">Rp 749.000</p>
      </div>

      <div class="card">
        <a href="detail.php?game=nba-2k24">
          <img src="https://cdn2.steamgriddb.com/thumb/d877708c888c389c7834c045860e1c48.jpg" alt="Game 19">
        </a>
        <h3>NBA 2K24</h3>
        <p>Sports | Basketball | Multiplayer | Career Mode | Competitive | Crossplay</p>
        <p class="price">Rp 879.000</p>
      </div>

        <div class="card">
        <a href="detail.php?game=f1-24">
          <img src="https://cdn2.steamgriddb.com/thumb/3bcc3e67d9832f67060901f8768d8fb5.jpg" alt="Game 20">
        </a>
        <h3>F1® 24</h3>
        <p>Racing | Simulation | Sports | Realistic | Multiplayer | PvP</p>
        <p class="price">Rp 849.000</p>
      </div>


  </div>
  <script>
  function simpanKeranjang(game) {
    fetch(`keranjang.php?game=${game}`)
      .then(response => {
        if (response.ok) {
          showToast("Game berhasil ditambahkan ke keranjang!", "success");
        } else {
          showToast("Gagal menambahkan ke keranjang.", "error");
        }
      })
      .catch(error => {
        console.error(error);
        showToast("Terjadi kesalahan koneksi.", "error");
      });
  }

  function showToast(message, type = "success") {
    const toast = document.createElement("div");
    const icon = type === "success" ? "✅" : "❌";

    toast.innerHTML = `
      <div style="
        background-color: ${type === 'success' ? '#2ecc71' : '#e74c3c'};
        color: white;
        padding: 12px 18px;
        border-radius: 8px;
        min-width: 240px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        animation: slideIn 0.3s ease forwards;
      ">
        <span style="font-size: 18px">${icon}</span>
        <span>${message}</span>
      </div>
    `;

    document.getElementById("toast-container").appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = "0";
      setTimeout(() => toast.remove(), 300);
    }, 3000);
  }

  // Animasi
  const style = document.createElement('style');
  style.innerHTML = `
    @keyframes slideIn {
      from { opacity: 0; transform: translateX(100%); }
      to { opacity: 1; transform: translateX(0); }
    }
  `;
  document.head.appendChild(style);
</script>
</div>
</div>
</body>
</html>