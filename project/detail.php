<?php
session_start();
$gameId = $_GET['game'] ?? '';

$games = [
    'upin-ipin-universe' => [
    'nama' => 'Upin Ipin Universe',
    'rating' => 4.6,
    'fitur' => ['Anak-anak', 'Edukatif', 'Petualangan', 'PC'],
    'harga' => 'Rp 654.452',
    'diskon' => '20%',
    'harga_asli' => 'Rp 818.065',
    'gambar' => [
      'https://i.imgur.com/UpinIpin1.jpg',
      'https://i.imgur.com/UpinIpin2.jpg'
    ],
    'video' => 'https://www.youtube.com/embed/0XuJFi1RzUQ',
    'logo' => 'https://i.imgur.com/UpinIpinLogo.png',
    'platform' => 'PC'
  ],

  'forza-horizon-5' => [
    'nama' => 'Forza Horizon 5',
    'rating' => 4.7,
    'fitur' => ['Racing', 'Open-World', 'Multiplayer', 'PC', 'Xbox Series X/S'],

    'highlight' => [
        'Dunia Terbuka Terluas di Seri Forza',
        'Cuaca Dinamis & Sistem Musim Real-Time',
        'Event Horizon Festival dengan Beragam Tema',
        'Kustomisasi Mobil Ekstrem & Detil',
        'Modus Multiplayer Kooperatif dan PvP',
    ],

    'spek' => [
        'OS' => 'Windows 10 version 1909 atau lebih baru',
        'Prosesor' => 'Intel i5-4460 / AMD Ryzen 3 1200',
        'RAM' => '8 GB',
        'Grafis' => 'NVIDIA GTX 970 / AMD RX 470',
        'DirectX' => 'Versi 12',
        'Storage' => '110 GB tersedia',
    ],

    'ulasan' => [
        [
            'nama' => 'ZakiSpeed',
            'komentar' => 'Map-nya luas banget dan detail. Cuacanya bikin suasana makin hidup!',
            'rating' => 5
        ],
        [
            'nama' => 'GalihGamer',
            'komentar' => 'Gameplay-nya smooth, cuma size game lumayan gede.',
            'rating' => 4
        ],
        [
            'nama' => 'MiraRacer',
            'komentar' => 'Kustomisasi mobilnya keren parah! Cocok buat pecinta mobil.',
            'rating' => 5
        ]
    ],

    'developer' => 'Playground Games',
    'publisher' => 'Xbox Game Studios',
    'rilis' => '9 November 2021',

    'harga' => 'Rp 699.000',
    'diskon' => '30%',
    'harga_asli' => 'Rp 999.000',

    'gambar' => [
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1551360/ss_d26239d188301bb6f2475c6d323ae007195b7542.600x338.jpg',
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1551360/ss_cf56e25a0290556ba83229eb0ab370d10be0407c.600x338.jpg',
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1551360/ss_78e4f63e05d50e59b9966ba8da9a53dbf84fd8f4.600x338.jpg',
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1551360/ss_00f0090174380eeaf8753bd3d1028b6772c3aebf.600x338.jpg',
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1551360/ss_3654a5988db68f9b47740f9f6a9299682c365599.600x338.jpg'
    ],

    'video' => 'https://video.fastly.steamstatic.com/store_trailers/256875134/movie_max_vp9.webm?t=1647525311',
    'logo' => 'https://cdn2.steamgriddb.com/logo/bad62ac73968977da02c6ef249d2edb7.png',
    'platform' => 'PC',
    
    'deskripsi' => <<<TEXT
       Di tengah lanskap Meksiko yang luas dan penuh warna, mesin-mesin buas menari di atas debu dan aspal.
       Forza Horizon 5 bukan sekadar balapan, ia adalah perayaan kebebasan—di mana setiap jalan adalah panggung, dan setiap tikungan adalah tantangan.

       Dari puncak gunung berapi aktif hingga jalanan kota kolonial yang ramai, setiap lokasi punya cerita.
       Di balik kemudi, bukan hanya kecepatan yang dicari, tapi rasa hidup yang membuncah.

       Ini adalah festival, bukan hanya kecepatan—tapi juga ekspresi, eksplorasi, dan sensasi tanpa batas.
       Karena dalam Forza, semua orang adalah pembalap, dan setiap momen adalah garis finish baru.
    TEXT,
],


  'gta-v' => [
    'nama' => 'Grand Theft Auto V',
    'rating' => 4.9,
    'fitur' => ['Open-World', 'Action', 'Crime', 'PC', 'PS3', 'PS4', 'PS5', 'Xbox'],
    'harga' => 'Rp 439.000',
    'diskon' => '50%',
    'harga_asli' => 'Rp 878.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3240220/f2e70b5823510daa062293ff0b03821e1dee2d37/ss_f2e70b5823510daa062293ff0b03821e1dee2d37.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3240220/85ff4a9fad2064c201c00c27d8d28c28fa03c481/ss_85ff4a9fad2064c201c00c27d8d28c28fa03c481.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3240220/808b550269f898e227dae2c64b5e026f90da85f9/ss_808b550269f898e227dae2c64b5e026f90da85f9.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3240220/6959cc5d64cce82cb68a27457cfa46fb4d50f897/ss_6959cc5d64cce82cb68a27457cfa46fb4d50f897.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3240220/60690d0fdbd022ab1527ba6d080d42c1812a0f39/ss_60690d0fdbd022ab1527ba6d080d42c1812a0f39.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3240220/d61184a98c1cf2db2b08b2999c04b0519e3615bb/ss_d61184a98c1cf2db2b08b2999c04b0519e3615bb.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/257157934/movie_max_vp9.webm?t=1750182561',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/0828cc07186513dc0c320b2894fd000b.png',
    'platform' => 'PC',
    'deskripsi' => 'Grand Theft Auto V mengajakmu menjelajahi Los Santos, kota penuh ambisi dan dosa. Mainkan tiga tokoh unik dalam cerita yang penuh konflik, aksi, dan kejutan. Kebebasan, kriminalitas, dan petualangan tanpa batas menantimu di dunia terbuka paling hidup yang pernah ada.',

  ],

  'black-myth-wukong' => [
    'nama' => 'Black Myth Wukong',
    'rating' => 4.8,
    'fitur' => ['Action RPG', 'Fantasy', 'Mythology', 'PC'],
    'harga' => 'Rp 729.000',
    'diskon' => '20%',
    'harga_asli' => 'Rp 990.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2358720/ss_63477e8ce2c0582b81c6ed576377d78e692b5642.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2358720/ss_968bbc9caceb7d798bd0c393e1e9b4c44ed6d835.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2358720/ss_86c4b7462bba219a0d0b89931a35812b9f188976.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2358720/ss_d9391ab31a4d15dddf7ba4949bfa44f5d9170580.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2358720/ss_415397426d4c939ebb8a93ac66831f28ee7199be.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/257048125/movie_max_vp9.webm?t=1729236218',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/2cb20cf1015104c145ddd098f482005e.png',
    'platform' => 'PC',
    'deskripsi' => <<<TEXT
           Di dunia yang lahir dari mitos dan kabut legenda, seorang kera bangkit bukan sekadar untuk bertarung—tapi untuk mencari kebenaran yang terkubur oleh waktu.

           Ia bukan dewa, bukan pula manusia. Ia adalah mitos yang menolak dilupakan.
           Dengan tongkat besi di tangan dan tekad sekeras batu, Wukong menembus rimba monster dan bayangan masa lalu.

           Tapi setiap langkah mendekatkan pada pertanyaan yang lebih dalam: siapa aku sebenarnya?
           Dan mengapa dunia begitu takut akan kebangkitanku?

           **Black Myth: Wukong** bukan hanya kisah pertempuran epik—ini adalah perjalanan spiritual, antara mimpi dan nyata, antara mitos dan kesadaran.

           Karena dalam dunia di mana legenda jadi nyata, hanya yang berani mempertanyakan takdir yang layak disebut pahlawan.
           TEXT,

  ],

  'outlast-ii' => [
    'nama' => 'Outlast II',
    'rating' => 4.4,
    'fitur' => ['Horror', 'Survival', 'First-Person', 'PC', 'PS4', 'Xbox One'],
    'harga' => 'Rp 699.999',
    'diskon' => '35%',
    'harga_asli' => 'Rp 1.076.922',
    'gambar' => [
      'https://cdn2.steamgriddb.com/hero_thumb/bcc1810bc35eeaa19be7a3339df2a563.jpg',
      'https://cdn2.steamgriddb.com/hero_thumb/d82118376df344b0010f53909b961db3.png',
      'https://cdn2.steamgriddb.com/hero_thumb/d2c5e76f960ac8c7db978d998617c08d.jpg',
      'https://cdn2.steamgriddb.com/hero_thumb/ae1a0c017fc3291b0d83fc22f926e364.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/414700/ss_192a05a81bbbd80f1ede04c0042c16acce805a82.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/256683630/movie_max.webm?t=1492793458',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/fc1c379653b4feca4252b4d078352c4d.png',
    'platform' => 'PC',
    'deskripsi' => <<<TEXT
           Di balik bisikan angin padang gurun dan nyala api yang berkedip di kejauhan, ada rahasia kelam yang tak pernah ingin ditemukan.

           Blake Langermann bukan pemburu iblis, hanya seorang jurnalis... sampai istrinya menghilang dalam malam yang tak berbintang.
           Ia masuk ke lembah terlupakan—di mana doa berubah jadi kutukan, dan keimanan dibelokkan oleh kegilaan.

           Kamera adalah satu-satunya pelindung, dan kegelapan adalah musuh paling setia.
           Setiap langkah bukan sekadar bertahan hidup, tapi mencoba menjaga kewarasan yang terkikis sedikit demi sedikit.

           **Outlast 2** bukan hanya tentang apa yang kamu lihat, tapi apa yang kamu dengar, dan apa yang tidak bisa kamu jelaskan.
           Karena terkadang, neraka tidak ada di bawah... tapi tersembunyi di balik keyakinan manusia.

           Apakah kamu cukup berani untuk menyaksikan kebenaran?
           TEXT,

  ],

  'ea-sports-fc-25-ultimate-edition' => [
    'nama' => 'FC 25 Ultimate Edition',
    'rating' => 4.5,
    'fitur' => ['Sports', 'Soccer', 'Multiplayer', 'PC', 'PS4', 'PS5', 'Xbox'],
    'harga' => 'Rp 239.000',
    'diskon' => '40%',
    'harga_asli' => 'Rp 398.333',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2669320/ss_c8460408705b54e37228cc320a2da1c19e4dc12f.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2669320/ss_857b4aaf3c10b2a886d60f029f32b2f86d968311.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2669320/ss_ee0be94a0a8e1325050481bcf351d736e6d2982d.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2669320/ss_ded26e23554cb4d0612b8f531304f8f486eafcf4.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2669320/ss_009991924bc40dd9d9793bbef7b5783470e3030d.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/257059675/movie_max_vp9.webm?t=1727470235',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/6f6db048645298245cb176e88fa0f1b0.png',
    'platform' => 'PC',
    'deskripsi' => <<<TEXT
           Di balik sorak sorai stadion, peluit wasit, dan degup jantung yang tak menentu—lahirlah sebuah panggung bagi mereka yang ingin lebih dari sekadar menang.

           **EA Sports FC 2025** bukan sekadar permainan, ini adalah dunia tempat impian menjadi nyata, dan kegagalan terasa seperti akhir dunia.

           Dari gemuruh Premier League hingga panasnya derby Amerika Latin, setiap pertandingan adalah drama, strategi, dan momen ajaib yang tak bisa diulang.

           Dirancang ulang dengan animasi lebih halus, kontrol lebih presisi, dan AI yang berpikir seperti manusia—setiap operan, tendangan, dan selebrasi terasa nyata.

           Ini bukan tentang siapa yang kamu pilih sebagai tim. Tapi seberapa jauh kamu bisa membawa mereka ke kejayaan.

           **Ini adalah sepak bola. Ini adalah panggungmu. Apakah kamu siap menuliskan sejarah?**
           TEXT,

  ],

  'grand-theft-auto-vi' => [
    'nama' => 'Grand Theft Auto VI',
    'rating' => 5.0,
    'fitur' => ['Open World Generasi Baru', 'Narasi & Multiplayer', 'Ps5'],
    'harga' => 'Rp ???',
    'diskon' => '0%',
    'harga_asli' => 'Rp ???',
    'gambar' => [
      'https://cdn2.steamgriddb.com/hero_thumb/fec8334a967c011a090d7df6723e851e.jpg',
      'https://cdn2.steamgriddb.com/hero_thumb/6d6285f92ba0ef734664f38cad2ee091.jpg',
      'https://cdn2.steamgriddb.com/hero_thumb/bf093076c62506c87f27125135d153bf.jpg'
    ],
    'video' => 'https://www.youtube.com/embed/QdBZY2fkU-0',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/f174efb0a0f25fc826644550a26bc209.png',
    'platform' => 'PC'
  ],

  
  'the-last-of-us-part-I' => [
    'nama' => 'The Last of Us™ Part I',
    'rating' => 4.8,
    'fitur' => ['Action', 'Story Rich', 'Post-Apocalyptic', 'PC', 'PS5'],
    'harga' => 'Rp 439.500',
    'diskon' => '50%',
    'harga_asli' => 'Rp 879.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1888930/ss_ea8b45bb65d05fafa911387df16399ead11e6878.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1888930/ss_56a85dbf963bda77e1f9e7aefebbed025f33e6f3.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1888930/ss_ec1a71230d4fb477282fa7f25688af37b702ce49.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1888930/ss_8cd55ab975b2e47f4d4d9a0da4ae6948040ef807.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1888930/ss_98b476104b239764ba2a3280b1a9e09a24701041.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/256936971/movie_max_vp9.webm?t=1680015399',
    'logo' => 'https://cdn2.steamgriddb.com/logo/5c333c4ffd55c7a3576e6a614d81af82.png',
    'sampul' => 'https://cdn2.steamgriddb.com/hero_thumb/044c326638b59e6c638ce6abe8635a01.jpg',
    'platform' => 'PC',
    'deskripsi' => <<<TEXT
           Dunia telah runtuh, bukan hanya oleh wabah—tetapi oleh hilangnya kepercayaan, harapan, dan kemanusiaan itu sendiri.

           Joel telah kehilangan segalanya. Ellie belum tahu apa artinya kehilangan.
           Tapi dalam perjalanan yang penuh bahaya, di reruntuhan kota dan kesunyian hutan, keduanya akan menemukan sesuatu yang lebih kuat dari peluru dan kekerasan: koneksi.

           **The Last of Us Part I** bukan sekadar bertahan hidup. Ini adalah kisah tentang cinta yang tumbuh di antara abu dunia.
           Tentang pilihan sulit, tentang luka yang tak terlihat, dan tentang harapan yang muncul ketika semua sudah hilang.

           Karena terkadang, musuh terbesarmu bukan yang membawa infeksi... tapi yang tinggal di dalam hatimu.

           Apakah kamu siap menyusuri jejak yang tak ada jaminan kembali?
           TEXT,

  ],

  'marvel-spider-man-2' => [
    'nama' => 'Marvel’s Spider-Man 2',
    'rating' => 4.9,
    'fitur' => ['Superhero', 'Action', 'Open-World', 'PS5'],
    'harga' => 'Rp 703.200',
    'diskon' => '10%',
    'harga_asli' => 'Rp 780.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2651280/ss_0fda7c96ee3f16038559fffa8c2cd7b3ac433c2b.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2651280/ss_2fb76f7e76dbddf87715d18ae1bcb5cd1dda5747.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2651280/ss_7ef8bc176702470fdc73f62f8e537c3912e70444.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2651280/ss_474a7ffe98998719c22025cc99da1f45dfca025e.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2651280/ss_cde4862328227ea8cfb2981c92b6411b705ed0f4.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/257093509/movie_max_vp9.webm?t=1738262051',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/49ac4dcbd03f3f39085f257edefb5d0d.png',
    'platform' => 'PC',
    'deskripsi' => <<<TEXT
           Di langit senja kota New York, dua pahlawan berayun di antara bayang-bayang gedung pencakar langit.
           Peter Parker, sang penjaga lama, dan Miles Morales, generasi baru harapan. Dua jiwa, satu misi: melindungi kota dari kegelapan yang terus merayap.

           Tapi kali ini, ancaman tak datang dari luar—melainkan dari dalam. Simbiot yang misterius mulai merenggut kendali. 
           Musuh bermunculan, tak hanya menguji kekuatan, tapi juga hati.

           Marvel’s Spider-Man 2 bukan sekadar aksi. Ia adalah kisah persahabatan, kehilangan, dan keberanian dalam menghadapi diri sendiri.
           Karena di balik topeng itu, mereka tetap manusia.
           TEXT,
  ],

  'valorant' => [
    'nama' => 'Valorant',
    'rating' => 4.7,
    'fitur' => ['Shooter', 'Multiplayer', 'Tactical FPS', 'PC'],
    'harga' => 'Gratis',
    'diskon' => '0%',
    'harga_asli' => 'Gratis',
    'gambar' => [
      'https://cdn2.steamgriddb.com/hero_thumb/fb6c84779f12283a81d739d8f088fc12.jpg',
      'https://i.imgur.com/valorant2.jpg'
    ],
    'video' => 'https://www.youtube.com/embed/e_E9W2vsRbQ',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/c5ba4cd6a42c8364c6ff42b91db8d2ac.png',
    'platform' => 'PC'
  ],

  'the-last-of-us-part-II-remastered' => [
    'nama' => 'The Last of Us™ Part II-Remastered',
    'rating' => 4.7,
     'fitur' => ['Action', 'Narrative', 'Survival', 'PC', 'PS4', 'PS5'],
    'harga' => 'Rp 729.000',
    'diskon' => '12%',
    'harga_asli' => 'Rp 829.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2531310/0597b93e5e3d50cf6bd64bc8814386cd65f03410/ss_0597b93e5e3d50cf6bd64bc8814386cd65f03410.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2531310/ebd2126cf786cea9a0c245fe386b7343e368be53/ss_ebd2126cf786cea9a0c245fe386b7343e368be53.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2531310/96a6281cea2e9b76b56af8a13e7cb2b59efd8b5c/ss_96a6281cea2e9b76b56af8a13e7cb2b59efd8b5c.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2531310/7e084e3f8f5a3d8dd8858516bf4cd2da6b8a6f02/ss_7e084e3f8f5a3d8dd8858516bf4cd2da6b8a6f02.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2531310/d0138412577f8f37d885d9cfa6753951111040dc/ss_d0138412577f8f37d885d9cfa6753951111040dc.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/257121063/movie_max_vp9.webm?t=1746152569',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/cad44517b35950ca85cffe44458ff25a.png',
    'platform' => 'PC',
    'deskripsi' => <<<TEXT
           Dulu, ia hanya ingin bertahan hidup. Sekarang, ia ingin membalas.

           Ellie tumbuh di dunia tanpa belas kasihan, di mana cinta bisa menjadi kelemahan—dan dendam terasa seperti satu-satunya keadilan.
           Tapi setiap langkah menuju pembalasan, setiap peluru yang ditembakkan, membawa luka yang tak terlihat.

           **The Last of Us Part II** adalah perjalanan emosional tentang kehilangan dan harga yang harus dibayar untuk membalasnya.
           Di balik dunia yang hancur, tersimpan keputusan-keputusan yang membentuk jiwa… atau menghancurkannya.

           Tidak ada benar dan salah. Hanya rasa sakit, dan pilihan.
           Apakah kamu siap menghadapi kebenaran di balik balas dendam?

           Karena terkadang... yang hancur bukan hanya dunia. Tapi dirimu sendiri.
           TEXT,

  ],

  'red-dead-redemption-2' => [
    'nama' => 'Red Dead Redemption II',
    'rating' => 4.9,
    'fitur' => ['Open-World', 'Western', 'Story Rich', 'Action Adventure', 'PC', 'PS4', 'Xbox One'],
    'harga' => 'Rp 879.000',
    'diskon' => '10%',
    'harga_asli' => 'Rp 976.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1174180/ss_668dafe477743f8b50b818d5bbfcec669e9ba93e.600x338.jpg',
      'https://cdn2.steamgriddb.com/hero_thumb/38a8e18d75e95ca619af8df0da1417f2.jpg',
      'https://cdn2.steamgriddb.com/hero_thumb/e79bb200d83ee7fe727a8bbd41bc5bea.jpg',
      'https://cdn2.steamgriddb.com/hero_thumb/38666406942c316d3edffbe503493dd6.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1174180/ss_d1a8f5a69155c3186c65d1da90491fcfd43663d9.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/256767979/movie_max.webm?t=1574881964',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/ff38348a5adb1889dd55c7ccba583c43.png',
    'platform' => 'PC, PS4, PS5, Xbox',
    'deskripsi' => <<<TEXT
           Di tanah luas Amerika yang masih liar, kehormatan dan peluru berjalan beriringan.

           Arthur Morgan bukan sekadar penjahat. Ia adalah pria yang hidup di ambang zaman yang memudar—dimana geng, persaudaraan, dan pengkhianatan tak bisa dipisahkan.
           Dunia berubah, tapi apakah jiwa bisa ikut berubah?

           **Red Dead Redemption 2** adalah kisah tentang kehilangan, kesetiaan, dan pencarian makna di tengah kekacauan hidup.
           Setiap langkah di padang rumput, setiap tembakan, dan setiap keputusan... membentuk akhir yang tak bisa dihindari.

           Bukan hanya game. Ini adalah pengalaman hidup di masa lalu—saat satu-satunya hukum adalah apa yang kau bawa di pinggangmu.

           Karena kadang... menebus dosa dimulai dari menatap langit senja, sendirian di pelana kuda.
           TEXT,

  ],

  'god-of-war' => [
    'nama' => 'God Of War',
    'rating' => '4,8',
    'fitur' => ['Action', 'Mythology', 'Hack and Slash', 'PC', 'PS4', 'PS5'],
    'harga' => 'Rp 300.000',
    'diskon' => '50%',
    'harga_asli' => 'Rp 600.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1593500/ss_6eccc970b5de2943546d93d319be1b5c0618f21b.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1593500/ss_f1bff24d3967a21d303d95e11ed892e3d9113057.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1593500/ss_93a3ca63aa2cd8c675bbb6430324ee3f2d44b845.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1593500/ss_3670ba72c7e3e9c3c3225547ef2c1053504e62b8.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1593500/ss_e0edce62c590bc063a90a1296184392d0a9521da.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/256864004/movie_max_vp9.webm?t=1639001817',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/20ba7f85c05c5e5b75abced9ece67ac9.png',
    'platfrom' => 'PC, PS4, PS5, Xbox',
    'deskripsi' => <<<TEXT
           Di balik salju Norse yang membeku, seorang dewa yang dulu dikenal karena amarahnya kini berjalan sebagai ayah—terdiam, namun menyimpan dunia dalam dadanya.

           **Kratos**, sang Dewa Perang, tak lagi mengayunkan pedang demi balas dendam… tapi demi anaknya, **Atreus**, demi warisan, dan demi penebusan.
           Tapi masa lalu tak mudah dilupakan. Dan dewa-dewa baru mulai mengguncang dunia yang ia coba lindungi.

           **God of War** bukan sekadar pertarungan brutal. Ini adalah perjalanan batin dua jiwa—ayah dan anak—yang belajar arti kepercayaan, keberanian, dan cinta dalam dunia yang terus menantang mereka.

           Karena monster terbesar bukan yang kau bunuh… tapi yang kau coba redam dalam dirimu sendiri.
           TEXT,

  ],
  'cyberpunk-2077' => [
    'nama' => 'Cyberpunk 2077',
    'rating' => '4,9',
    'fitur' => ['Open-World', 'Action RPG', 'Sci-Fi', 'PC', 'PS5', 'Xbox Series X/S'],
    'harga' => 'Rp 699.000',
    'diskon' => '15%',
    'harga_asli' => 'Rp 822.352',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1091500/ss_4bda6f67580d94832ed2d5814e41ebe018ba1d9e.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1091500/ss_af2804aa4bf35d4251043744412ce3b359a125ef.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1091500/ss_2f649b68d579bf87011487d29bc4ccbfdd97d34f.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1091500/ss_b20689e73e3ac19bcc5fad2c18d0353c769de144.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1091500/ss_0002f18563d313bdd1d82c725d411408ebf762b0.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/257082775/movie_max_vp9.webm?t=1734434767',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/c5de923f1e4f4b9f4d0546b22e91586f.png',
    'platfrom' => 'PC, Ps5',
    'deskripsi' => <<<TEXT
           Di kota masa depan yang tak pernah tidur—**Night City**—kematian hanyalah satu keputusan digital.  
           Jalanan dipenuhi neon, bahaya, dan kebebasan yang bisa dibeli… jika kau cukup gila untuk mengejarnya.

           Kau adalah **V**, seorang tentara bayaran dengan masa lalu misterius dan masa depan yang terikat pada biochip abadi—yang membawa bayang-bayang seorang legenda: **Johnny Silverhand**.

           Dalam dunia di mana tubuh bisa dimodifikasi dan pikiran bisa dijual,  
           siapa kau sebenarnya? Dan berapa harga jiwa manusia jika mesin bisa menggantikannya?

           **Cyberpunk 2077** adalah lebih dari sekadar open-world futuristik—  
           Ini adalah pertarungan identitas, kekuasaan, dan pilihan di tengah kota yang membakar perlahan dari dalam.
           TEXT,

  ],
  'resident-evil-4' => [
    'nama' => 'Resident Evil 4',
    'rating' => '4,9',
    'fitur' => ['Horror', 'Action', 'Remake', 'PC', 'PS4', 'PS5', 'Xbox'],
    'harga' => 'Rp 519.000',
    'diskon' => '30%',
    'harga_asli' => 'Rp 648.750',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2050650/ss_0442f7fb4327d79802c2db8ea8d23d228a28d896.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2050650/ss_0596bac955340495562f3ff2538756ebd9a7f073.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2050650/ss_5a4297e594297a13f1f4c665966eb3d88d37b58d.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2050650/ss_b9fbb8b2d7e1204a074033e9bb9a19fa54f765fb.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2050650/ss_72888d13c9e3995f05a2886a51f0dc8791e28afa.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/256998128/movie_max_vp9.webm?t=1707455759',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/047fa8363682f54fa65b443edd7cf07d.png',
    'platfrom' => 'PC, Ps5',
    'deskripsi' => <<<TEXT
           Enam tahun setelah tragedi Raccoon City, **Leon S. Kennedy** kembali… bukan sebagai korban, tapi sebagai penyelamat.

           Di desa terpencil yang tersembunyi di jantung Eropa, teror memiliki wajah baru—  
           makhluk-makhluk haus darah, penduduk yang dikendalikan oleh parasit, dan kultus misterius yang menyembunyikan kegelapan kuno.

           Misi Leon? Menyelamatkan putri presiden.  
           Tapi setiap langkahnya membawa dia lebih dekat pada kegilaan, dan masa lalu yang belum selesai.

           **Resident Evil 4 Remake** bukan hanya horor—  
           Ini adalah ujian mental, refleks, dan keputusan.  
           Siapkah kamu menghadapi kengerian yang kini tampak lebih nyata dari sebelumnya?
           TEXT,
  ],
  'naruto-boruto-ultimate-ninja-storm-connections' => [
    'nama' => 'Naruto X Boruto Ultimate Ninja STORM Connections',
    'rating' => '4,7',
    'fitur' => ['Action', 'Fighting', 'Story Rich', 'Anime', 'PC', 'PS4', 'PS5'],
    'harga' => 'Rp 299.500',
    'diskon' => '50%',
    'harga_asli' => ' Rp 825.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1020790/ss_b335f364a9e7bef84c54f5236f8557279e0f7ceb.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1020790/ss_a0b87a40e03a8e172ea9d9ed6569d1cb75031c1c.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1020790/ss_7148349d63019945d71d6057c002994807eb5c9d.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1020790/ss_726a0954289660537a03f058ffa44aa42a199edc.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/1020790/ss_ec54af0d418014b5248ee6f8a1b66545b4baa29b.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/256937648/movie_max_vp9.webm?t=1681347078',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/4f87316aad8152983ec104de3351aba9.png',
    'platfrom' => 'PC, Ps5, Xbox',
  ],
  'call-of-duty-modern-warfare' => [
    'nama' => 'Call of Duty®: Modern Warfare®',
    'rating' => '4,8',
    'fitur' => ['Action', 'Tactical Shooter', 'Story Rich', 'Multiplayer', 'PC', 'PS4', 'Xbox One'],
    'harga' => 'Rp 849.000',
    'diskon' => '30%',
    'harga_asli' => 'Rp 1.199.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2000950/ss_ffb62483729a5c8f3aff1d1cb29da6562f947750.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2000950/ss_c15d3bbc88fb942c72663e89cb6e0e23aad6cec3.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2000950/ss_5e04b4e328be7b06feae4529e22a8d2b6a4e2cb1.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2000950/ss_8cfeab83b903aeb2939481f4ed932aa01d879434.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2000950/ss_aa043742143d678b18c27c6035c23ea8a1c26544.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/256932337/movie_max_vp9.webm?t=1678294785',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/cd8ac8f67b25299ae08b9bde7cdb7b69.png',
    'platfrom' => 'PC, PS4, Xbox One',
],
'call-of-duty-modern-warfare-2' => [
    'nama' => 'Call of Duty®: Modern Warfare® II',
    'rating' => '4,8',
    'fitur' => ['Shooter', 'First-Person', 'Story Rich', 'Modern Warfare', 'PvP', 'Co-op', 'PC', 'PS5', 'Xbox'],
    'harga' => 'Rp 749.000',
    'diskon' => '30%',
    'harga_asli' => 'Rp 1.059.000',
    'gambar' => [
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3595230/3a1a6fc37621de00944b9c77f27891cb3c5cd38e/ss_3a1a6fc37621de00944b9c77f27891cb3c5cd38e.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3595230/b1232b0c2f0f854ef006a598a7952ae24ebd0bea/ss_b1232b0c2f0f854ef006a598a7952ae24ebd0bea.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3595230/1c3624c55a8b7d6f49f9ffe7f8e4a2ac71aab0c6/ss_1c3624c55a8b7d6f49f9ffe7f8e4a2ac71aab0c6.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3595230/dd05935dce85d5d334b86609f9488113fc8aad30/ss_dd05935dce85d5d334b86609f9488113fc8aad30.600x338.jpg',
      'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/3595230/29420d302e8ba6caae95d555fa09faae1b90d711/ss_29420d302e8ba6caae95d555fa09faae1b90d711.600x338.jpg'
    ],
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/257173515/movie_max_vp9.webm?t=1753804835',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/e6def24b1dfd5adc86b11066a32a9d59.png',
    'platfrom' => 'PC, PS5, Xbox',
],
'nba-2k24' => [
  'nama' => 'NBA 2K24',
  'rating' => '4,5',
  'fitur' => ['Sports', 'Basketball', 'Multiplayer', 'Career Mode', 'Competitive', 'Crossplay', 'PC', 'PS5', 'Xbox'],
  'harga' => 'Rp 879.000',
  'diskon' => '20%',
  'harga_asli' => 'Rp 1.099.000',
  'gambar' => [
    'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2338770/ss_5995ac468ec5bdc4d136a2556fa3b71e23b69842.600x338.jpg',
    'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2338770/ss_8c214bbc6c34b2d681628e94c2f3158cd9d6eb3a.600x338.jpg',
    'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2338770/ss_8484c2049f7b9ddefed2ccd83136be68cf7d44ee.600x338.jpg',
    'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2338770/ss_bf27fa4c07f92e0bebc487e134657fc3bd3523df.600x338.jpg',
    'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2338770/ss_91c4e1cd57a692d6fe6ebbc662cd549820e42de1.600x338.jpg',
    'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2338770/ss_55a604839cbea17adb19a1941a497f3ce11e470e.600x338.jpg'
  ],
  'video' => 'https://video.fastly.steamstatic.com/store_trailers/256968104/movie_max_vp9.webm?t=1694019900',
  'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/26ca1c534cf26cc7b2d53a3be06cd663.png',
  'platfrom' => 'PC, PS4, PS5, Xbox One, Xbox Series',
],
'f1-24' => [
    'nama' => 'F1® 24',
    'rating' => '4,6',
    'fitur' => ['Racing', 'Simulation', 'Sports', 'Realistic', 'Multiplayer', 'PvP', 'PC', 'PS5', 'Xbox'],

    'highlight' => [
        'Mode Karir Autentik dengan 24 Pebalap F1',
        'Grafik Ultra-Realistis',
        'Replay Highlights & Sinematik Balapan',
        'Gameplay Online PvP Multiplayer',
        'Kustomisasi Mobil & Tim',
    ],

    'spek' => [
        'OS' => 'Windows 10 64-bit',
        'Prosesor' => 'Intel Core i5-9600k / AMD Ryzen 5 2600X',
        'RAM' => '16 GB',
        'Grafis' => 'NVIDIA GTX 1660 Ti / AMD RX 590',
        'DirectX' => 'Versi 12',
        'Storage' => '80 GB tersedia',
    ],

    'ulasan' => [
        [
            'nama' => 'RezaGamer',
            'komentar' => 'Grafiknya gila sih! Mode karirnya bikin nagih.',
            'rating' => 5
        ],
        [
            'nama' => 'AndreSim',
            'komentar' => 'Realistis banget, tapi butuh spek tinggi.',
            'rating' => 4
        ],
        [
            'nama' => 'Putra88',
            'komentar' => 'Worth it banget buat fans F1. PvP nya rame!',
            'rating' => 5
        ]
    ],

    'developer' => 'Codemasters',
    'rilis' => '31 Mei 2024',

    'harga' => 'Rp 849.000',
    'diskon' => '10%',
    'harga_asli' => 'Rp 944.000',

    'gambar' => [
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2488620/5e9f7ae751c222dd81e76b8db856e573ee85e2c6/ss_5e9f7ae751c222dd81e76b8db856e573ee85e2c6.600x338.jpg',
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2488620/ef2ffcbbe719f986d6f00512c49ebee93588639c/ss_ef2ffcbbe719f986d6f00512c49ebee93588639c.600x338.jpg',
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2488620/54eaf8552dc23a87b7e66c97b319a6c201a7b3a9/ss_54eaf8552dc23a87b7e66c97b319a6c201a7b3a9.600x338.jpg',
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2488620/6e7eb01b7d75672c0e511307c56e41f1aad0871c/ss_6e7eb01b7d75672c0e511307c56e41f1aad0871c.600x338.jpg',
        'https://shared.fastly.steamstatic.com/store_item_assets/steam/apps/2488620/5e9f7ae751c222dd81e76b8db856e573ee85e2c6/ss_5e9f7ae751c222dd81e76b8db856e573ee85e2c6.600x338.jpg',
        'https://video.fastly.steamstatic.com/store_trailers/257132665/movie_max_vp9.webm?t=1745932715'
    ],
    
    'video' => 'https://video.fastly.steamstatic.com/store_trailers/257027461/movie_max_vp9.webm?t=1717208070',
    'logo' => 'https://cdn2.steamgriddb.com/logo_thumb/1aa51b13d95e357dc621348556434f02.png',
    'platfrom' => 'PC, PS5, Xbox Series X/S',
],

];

$game = $games[$gameId] ?? null;
if (!$game) {
  echo "Game tidak ditemukan.";
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $game['nama'] ?></title>
   <link rel="icon" type="image/png" href="logo/logo.png">
  <style>
    body {
  background-color: #121212;
  font-family: 'Segoe UI', sans-serif;
  color: white;
  margin: 0;
  padding: 0;
}

.container {
  display: flex;
  padding: 40px;
  gap: 40px;
}
/* isi sebelumnya cuma flex:2;*/
.left-section {
  flex:2;
  display:flex;
  flex-direction: column;
  align-items: center; /* ini yang penting */
}

.right-section {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.video-wrapper {
  position: relative;
  width: 100%;
  max-width: 960px; /* Sesuaikan lebar maksimal */
  aspect-ratio: 16 / 9;
  margin: 0 auto;
  overflow: hidden;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
  background-color: #000;
}

.video-wrapper video {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  border: none;
}


.gallery {
  display: flex;
  gap: 10px;
  margin-top: 15px;
}

.gallery img {
  width: 120px;
  height: 70px;
  border-radius: 6px;
  object-fit: cover;
  cursor: pointer;
  transition: transform 0.3s ease;
}

.gallery img:hover {
  transform: scale(1.05);
}

.logo {
  width: 220px;
  object-fit: contain;
}

.harga-asli {
  text-decoration: line-through;
  color: gray;
}

.diskon {
  color: #00ffc8;
  margin-left: 10px;
}

.harga-sekarang {
  font-size: 24px;
  color: white;
  font-weight: bold;
  margin-top: 10px;
}

.aksi a {
  display: inline-block;
  background-color: #66c0f4;
  color: black;
  padding: 12px 18px;
  border-radius: 8px;
  text-decoration: none;
  margin-bottom: 10px;
  font-weight: bold;
  text-align: center;
}

.aksi a:hover {
  background-color: #4ea3db;
}

.game-title {
  font-size: 2.5rem;
  font-weight: bold;
  color: #ffffff;
  text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
  margin-left: 40px; /* geser lebih ke kanan */
  margin-top: 50px;   /* turun sedikit ke bawah */
  margin-bottom: 1rem;
}

.modal {
  display: none;
  position: fixed;
  z-index: 999;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.8);
}

.modal-content {
  display: block;
  margin: 5% auto;
  max-width: 80%;
  border-radius: 10px;
}

.close {
  position: absolute;
  top: 20px;
  right: 40px;
  color: white;
  font-size: 36px;
  font-weight: bold;
  cursor: pointer;
  z-index: 1000;
}

.description-wrapper {
  background: linear-gradient(135deg, #1c1c1c, #2a2a2a);
  border-radius: 1rem;
  padding: 2rem;
  margin-top: 2rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
  transition: background 0.3s ease;
  color: #e0e0e0;
}

.description-wrapper:hover {
  background: linear-gradient(135deg, #222, #333);
}

.game-description h2 {
  font-size: 1.5rem;
  color: #0af;
  margin-bottom: 1rem;
  border-bottom: 2px solid #0af;
  display: inline-block;
  padding-bottom: 0.25rem;
}

.game-description p {
  line-height: 1.7;
  font-size: 1rem;
  color: #ccc;
  text-align: justify;
  text-wrap: balance;
}


.game-info {
  margin-top: 20px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  padding: 0 20px;
}

.rating {
  font-size: 1.2rem;
  font-weight: bold;
  color: #ffc107; /* warna bintang */
}

.fitur {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.fitur-tag {
  background-color: #333;
  color: white;
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 0.9rem;
}

/* ====== FITUR UNGGULAN ====== */
.fitur-game {
  background: linear-gradient(135deg, #1e1e1e, #252525);
  padding: 1.5rem;
  border-radius: 150px;
  margin-top: 2rem;
  color: #fff;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
  transition: background 0.3s;
}

.fitur-game:hover {
  background: linear-gradient(135deg, red, #66c0f4);
}

.fitur-game h2 {
  font-size: 1.4rem;
  font-weight: bold;
  margin-bottom: 1rem;
  border-left: 4px solid #0af;
  padding-left: 0.75rem;
}

.fitur-game ul li {
  padding-left: 0.25rem;
  position: relative;
  padding-left: 1rem;
}

.fitur-game ul li::before {
  content: '✔';
  color: #0af;
  position: absolute;
  left: 0;
}


/* ====== SPESIFIKASI PC ====== */
.spesifikasi {
  background: linear-gradient(135deg, #1a1a1a, #262626);
  padding: 1.5rem;
  border-radius: 150px;
  margin-top: 2rem;
  color: #fff;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
}

.spesifikasi h2 {
  font-size: 1.4rem;
  font-weight: bold;
  margin-bottom: 1rem;
  border-left: 4px solid #0af;
  padding-left: 0.75rem;
}

.spesifikasi ul li {
  margin-bottom: 0.4rem;
  padding-left: 1rem;
  position: relative;
}

.spesifikasi ul li::before {
  content: '🖥️';
  position: absolute;
  left: 0;
}


/* ====== ULASAN PEMAIN ====== */
.reviews {
  background: linear-gradient(135deg, #1a1a1a, #292929);
  padding: 1.5rem;
  border-radius: 1rem;
  margin-top: 2rem;
  color: #fff;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
}

.reviews h2 {
  font-size: 1.4rem;
  font-weight: bold;
  margin-bottom: 1rem;
  border-left: 4px solid #0af;
  padding-left: 0.75rem;
}

.reviews .review-box {
  background-color: #2f2f2f;
  border-left: 4px solid #0af;
  padding: 1rem;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  transition: background 0.3s;
}

.reviews .review-box:hover {
  background-color: #383838;
}

.reviews .review-box p:first-child {
  font-weight: 600;
  color: #0af;
  margin-bottom: 0.3rem;
}

.reviews .review-box p:last-child {
  font-size: 0.95rem;
  color: #ddd;
}


/* ====== DEV / PUB INFO ====== */
.devpub {
  background: linear-gradient(135deg, #1a1a1a, #232323);
  color: #ddd;
  font-size: 0.95rem;
  padding: 1rem 1.5rem;
  border-radius: 0.75rem;
  margin-top: 2rem;
  box-shadow: inset 0 0 10px rgba(0,0,0,0.4);
  border-left: 4px solid #0af;
  transition: background 0.3s ease;
}

.devpub:hover {
  background: linear-gradient(135deg, #1e1e1e, #2a2a2a);
}

.devpub p {
  margin-bottom: 0.5rem;
  display: flex;
  gap: 0.5rem;
  align-items: center;
}

.devpub strong {
  color: #fff;
  min-width: 90px;
  display: inline-block;
}



  </style>
</head>
<body>

 
<h1 class="game-title"><?php echo $game['nama']; ?></h1>

<div class="container">
  <div class="left-section">
   <div class="video-wrapper">
  <video id="mainVideo" autoplay muted loop controls>
    <source src="<?= $game['video'] ?>" type="video/webm">
    Your browser does not support the video tag.
  </video>
</div>

    <div class="gallery">
      <?php foreach ($game ['gambar'] as $img): ?>
        <img src="<?= $img ?>" alt="Preview">
      <?php endforeach; ?>
    </div>
  </div>

  <div class="right-section">
    <img class="logo" src="<?= $game['logo'] ?>" alt="<?= $game['nama'] ?>">

      <div class="game-info">
  <div class="rating">
    ⭐ <?= $game['rating'] ?> / 5
  </div>
  <div class="fitur">
    <?php foreach ($game['fitur'] as $fitur): ?>
      <span class="fitur-tag"><?= $fitur ?></span>
    <?php endforeach; ?>
  </div>
</div>

    <!-- Modal Gambar -->
     <div id="imageModal" class="modal">
     <span class="close" onclick="closeModal()">&times;</span>
     <img class="modal-content" id="modalImage">
     </div>


    <div class="harga">
      <span class="harga-asli"><?= $game['harga_asli'] ?></span>
      <span class="diskon"><?= $game['diskon'] ?></span>
      <div class="harga-sekarang"><?= $game['harga'] ?></div>
    </div>

    <div class="aksi">
      <a href="beli.php?game=<?= $gameId ?>" class="btn-beli">Beli Sekarang</a>
      <a href="keranjang.php?game=<?= $gameId ?>" class="btn-keranjang">Simpan di Keranjang</a>
    </div>
  </div>
</div>

 <div class="description-wrapper">
  <div class="game-description">
    <h2>Deskripsi Game</h2>
    <p><?= $game['deskripsi'] ?? 'Deskripsi belum tersedia.' ?></p>
  </div>
</div>

<!-- HTML BAWAHNYA -->
<div class="fitur-game bg-[#1a1a1a] p-6 rounded-xl mt-6 text-white">
  <h2 class="text-xl font-semibold mb-4">Fitur Unggulan</h2>
  <ul class="list-disc list-inside text-sm space-y-2">
    <?php foreach ($game['highlight'] as $fitur): ?> <!-- ganti 'fitur' jadi 'highlight' -->
      <li><?= $fitur ?></li>
    <?php endforeach; ?>
  </ul>
</div>

<?php if (isset($game['spek'])): ?>
<div class="spesifikasi bg-[#1a1a1a] p-6 rounded-xl mt-6 text-white">
  <h2 class="text-xl font-semibold mb-4">Spesifikasi PC</h2>
  <ul class="list-disc list-inside text-sm">
    <?php foreach ($game['spek'] as $key => $val): ?>
      <li><strong><?= $key ?>:</strong> <?= $val ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<!-- Ulasan -->
<?php if (isset($game['ulasan'])): ?>
<div class="reviews bg-[#1a1a1a] p-6 rounded-xl mt-6 text-white">
  <h2 class="text-xl font-semibold mb-4">Ulasan Pemain</h2>
  <?php foreach ($game['ulasan'] as $review): ?>
    <div class="bg-[#2a2a2a] p-4 rounded-md mb-2">
      <p class="font-semibold">★ <?= $review['rating'] ?> / 5 – <?= $review['nama'] ?></p>
      <p class="text-sm"><?= $review['komentar'] ?></p>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Info Developer & Publisher -->
<div class="devpub mt-6 text-white text-sm">
  <p><strong>Developer:</strong> <?= $game['developer'] ?></p>
  <?php if (isset($game['publisher'])): ?>
    <p><strong>Publisher:</strong> <?= $game['publisher'] ?></p>
  <?php endif; ?>
  <p><strong>Rilis:</strong> <?= $game['rilis'] ?></p>
</div>

<script>
function changeVideo(videoUrl) {
  const videoWrapper = document.querySelector('.video-wrapper');
  videoWrapper.innerHTML = `
    <video id="mainVideo" autoplay muted loop controls>
      <source src="${videoUrl}" type="video/webm">
      Your browser does not support the video tag.
    </video>`;
}

function changeImage(imageUrl) {
  const videoWrapper = document.querySelector('.video-wrapper');
  videoWrapper.innerHTML = `<img src="${imageUrl}" style="width: 100%; height: auto;" />`;
}
</script>




<script>
  const modal = document.getElementById("imageModal");
  const modalImg = document.getElementById("modalImage");

  // Tangkap semua gambar di galeri
  document.querySelectorAll(".gallery img").forEach(img => {
    img.addEventListener("click", () => {
      modal.style.display = "block";
      modalImg.src = img.src;
    });
  });

  function closeModal() {
    modal.style.display = "none";
  }

  // Tutup modal jika klik luar gambar
  window.onclick = function(event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  };
</script>
</body>
</html>
