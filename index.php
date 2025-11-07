<!doctype html>
<html lang="en" data-bs-theme="auto">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.112.5">
  <title>SIMDU INTERNAL</title>

  <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/headers/">
  <link href="dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <!-- Custom styles for this template -->
  <link rel="stylesheet" href="dist/css/custom.css">
  <style>
    /* CSS tambahan untuk menyamakan tinggi kartu subcontent */
    .card.bg-sim.subcontent-card {
        min-height: 180px; /* Sesuaikan tinggi ini sesuai kebutuhan Anda */
        display: flex;
        flex-direction: column;
    }
    .card.bg-sim.subcontent-card .card-body {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between; /* Mendorong tombol ke bawah */
    }
    /* Menyesuaikan margin-top untuk gambar di subcontent agar konsisten */
    .card.bg-sim.subcontent-card .col-md-3 img {
        margin-top: 1rem !important; /* Menggunakan !important untuk menimpa inline style jika ada */
    }
  </style>

  <!-- Icon Title -->
  <link rel="shortcut icon" href="img/HESTI-WIRA-SAKTI.jpg" />

</head>

<body>

  <?php
  // Memuat data dari file data.json
  $jsonData = file_get_contents('data.json');
  $data = json_decode($jsonData, true); // true untuk mendapatkan array asosiatif

  // Pastikan data berhasil dimuat dan di-decode
  if ($data === null) {
      echo '<div class="alert alert-danger" role="alert">Gagal memuat atau mengurai data.json. Pastikan file ada dan formatnya benar.</div>';
      $mainContent = [];
      $subContent = [];
  } else {
      $mainContent = $data['mainContent'] ?? [];
      $subContent = $data['subContent'] ?? [];
  }

  // Fungsi untuk merender kartu maincontent
  function renderCard($item) {
    $linkHtml = '';
    $target = '_BLANK';
    $dataBsToggle = '';
    $dataBsTarget = '';

    // Margin-top konsisten untuk semua teks "Click dibawah untuk membukanya!" (dihapus)
    // $marginTop = 'margin-top:8mm;';


    if ($item['status'] === 'active' && !empty($item['link'])) {
        $linkHtml = '<a class="button position-absolute bottom-0 end-0 mb-2" style="vertical-align:middle" href="' . htmlspecialchars($item['link']) . '" target="' . $target . '"><span>Open Link <i class="bi bi-link-45deg"></i> </span></a>';
    } elseif ($item['status'] === 'modal_error') {
        $dataBsToggle = 'data-bs-toggle="modal"';
        $dataBsTarget = 'data-bs-target="#exampleModal"';
        $linkHtml = '<button type="button" class="button position-absolute bottom-0 end-0 mb-2" style="vertical-align:middle" ' . $dataBsToggle . ' ' . $dataBsTarget . '><span>Open Link <i class="bi bi-link-45deg"></i> </span></button>';
    }

    $noteHtml = '';
    if (isset($item['note']) && !empty($item['note'])) {
        $noteHtml = '<p class="card-text text-title"><small style="color: red; font-weight: 300; font-style: italic;">Note* : ' . htmlspecialchars($item['note']) . '</small></p>';
    }

    echo '
    <div class="col-md-9">
      <div class="card bg-sim">
        <div class="row g-0">
          <div class="col-md-3">
            <img src="' . htmlspecialchars($item['image']) . '" class="img-fluid rounded-start mt-lg-2 m-lg-1" alt="' . htmlspecialchars($item['title']) . '">
          </div>
          <div class="col-md-9">
            <div class="card-body">
              <h3 class="card-title">' . htmlspecialchars($item['title']) . '</h3>
              <p class="card-text text-muted sub-title">' . htmlspecialchars($item['subtitle']) . '</p>
              ' . $noteHtml . '
              ' . $linkHtml . '
            </div>
          </div>
        </div>
      </div>
    </div>';
  }

  // Fungsi untuk merender kartu subcontent
  function renderSubCard($item) {
    $linkHtml = '';
    $target = '_BLANK';
    $dataBsToggle = '';
    $dataBsTarget = '';

    // Margin-top konsisten untuk semua teks "Click dibawah untuk membukanya!" (dihapus)
    // $marginTop = 'margin-top:8mm;';

    if ($item['status'] === 'active' && !empty($item['link'])) {
        $linkHtml = '<a class="button position-absolute bottom-0 end-0 mb-2" style="vertical-align:middle" href="' . htmlspecialchars($item['link']) . '" target="' . $target . '"><span>Open Link <i class="bi bi-link-45deg"></i> </span></a>';
    } elseif ($item['status'] === 'modal_error') {
        $dataBsToggle = 'data-bs-toggle="modal"';
        $dataBsTarget = 'data-bs-target="#exampleModal"';
        $linkHtml = '<button type="button" class="button position-absolute bottom-0 end-0 mb-2" style="vertical-align:middle" ' . $dataBsToggle . ' ' . $dataBsTarget . '><span>Open Link <i class="bi bi-link-45deg"></i> </span></button>';
    }

    $noteHtml = '';
    if (isset($item['note']) && !empty($item['note'])) {
        $noteHtml = '<p class="card-text text-title"><small style="color: red; font-weight: 300; font-style: italic;">Note* : ' . htmlspecialchars($item['note']) . '</small></p>';
    }

    echo '
    <div class="col">
      <div class="card bg-sim subcontent-card"> <!-- Tambahkan class subcontent-card di sini -->
        <div class="row g-0 h-100"> <!-- Tambahkan h-100 di sini -->
          <div class="col-md-3">
            <img src="' . htmlspecialchars($item['image']) . '" class="img-fluid rounded-start mt-lg-5 m-lg-1" alt="' . htmlspecialchars($item['title']) . '">
          </div>
          <div class="col-md-9">
            <div class="card-body d-flex flex-column justify-content-between"> <!-- Tambahkan d-flex flex-column justify-content-between -->
              <div> <!-- Pembungkus untuk judul dan subtitle agar tombol tetap di bawah -->
                <h5 class="card-title">' . htmlspecialchars($item['title']) . '</h5>
                <p class="card-text text-muted sub-title">' . htmlspecialchars($item['subtitle']) . '</p>
                ' . $noteHtml . '
              </div>
              ' . $linkHtml . '
            </div>
          </div>
        </div>
      </div>
    </div>';
  }
  ?>

  <main>
    <h1 class="visually-hidden">Headers examples</h1>

    <header class="p-2 header">
      <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-center">
          <div class="row">
            <img src="img/im-logo.png" class="logo" alt="">
            <img src="img/logo-rsim2.png" class="logo-rs mt-lg-3" alt="">
            <img src="img/HESTI-WIRA-SAKTI.jpg" class="logo-ws" alt="">
          </div>
        </div>
      </div>
    </header>

    <div class="b-example-divider text-center">
      <div class="align-items-center justify-content-center justify-content-lg-center font-header mt-1">SELAMAT DATANG </div>
      <div class="align-items-center justify-content-center justify-content-lg-center font-rs">SISTEM INFORMASI MANAJEMEN TERPADU</div>
      <div class="align-items-center justify-content-center justify-content-lg-center font-rs">RUMAH SAKIT TK. II ISKANDAR MUDA BANDA ACEH</div>
    </div>

    <!-- MAINCONTENT -->
    <div class="container ">
      <div class="row g-2 g-lg-3 mt-3 justify-content-center">
        <?php
        foreach ($mainContent as $item) {
            renderCard($item);
        }
        ?>
      </div>
    </div>
    <!-- END MAINCONTENT -->

    <!-- SUBCONTENT -->
    <div class="container"> <!-- Tambahkan container di sini untuk padding -->
      <div class="row row-cols-1 row-cols-lg-3 g-2 g-lg-3 mt-3">
        <?php
        foreach ($subContent as $item) {
            renderSubCard($item);
        }
        ?>
      </div>
    </div>
    <!-- END SUBCONTENT -->

  </main>

  <!-- Footer -->
  <div class="footer">
    <div class="container">
      <footer class="d-flex flex-wrap justify-content-center align-items-center py-2 mt-4">
        <span class="mb-3 mb-md-0 pt-1 text-center copyright">Copyright &copy;2025 RSTIM. All rights reserved</span>
      </footer>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-body">
          <img src="img/error-404.jpeg" alt="">
          <p class="card-text text-center mb-0"><small class="text-muted">Laman tidak ditemukan!</small></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <script src="dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
