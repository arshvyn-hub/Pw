<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perpustakaan SMKN 1 Sijunjung</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    html, body {
      height: 100%;
      margin: 0;
    }

    body {
      display: flex;
      flex-direction: column;
    }

    main {
      flex: 1;
    }

    .navbar {
      background-color: #f8f9fa !important;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      font-size: 18px;
      padding: 10px 20px;
    }

    .navbar-brand img {
      width: 60px;
      height: 60px;
      margin-right: 10px;
      border-radius: 10px;
    }

    .navbar-brand span {
      font-weight: 700;
      font-size: 24px;
      color: #003366;
    }

    .nav-link {
      color: #003366 !important;
      font-weight: 500;
      margin-right: 15px;
      transition: 0.3s;
    }

    .nav-link:hover {
      color: #0055aa !important;
    }

    .hero {
      text-align: center;
      padding: 120px 20px 80px 20px;
      background: linear-gradient(to bottom, #ffffff, #e9f2ff);
    }

    .hero img {
      width: 200px;
      height: auto;
      margin-bottom: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .hero h1 {
      font-size: 36px;
      font-weight: 700;
      color: #003366;
      margin-bottom: 15px;
    }

    .hero p {
      max-width: 700px;
      margin: 0 auto;
      font-size: 18px;
      color: #333;
    }

    footer {
      background: linear-gradient(90deg, #002244, #004488);
      color: white;
      padding: 25px 0;
      text-align: center;
      margin-top: auto;
      font-size: 16px;
      letter-spacing: 0.5px;
    }

    footer p {
      margin: 0;
    }

    @media (max-width: 768px) {
      .hero h1 {
        font-size: 28px;
      }
      .navbar-brand span {
        font-size: 20px;
      }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center" href="#">
        <img src="Gambar/perpus.jpg" alt="Logo">
        <span>Perpustakaan</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="buku.php">Buku</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <main>
    <section class="hero">
      <img src="Gambar/logo.png" alt="Logo Perpustakaan">
      <h1>Selamat Datang di Perpustakaan SMKN 1 Sijunjung</h1>
      <p>Temukan berbagai koleksi buku, referensi digital, dan sumber belajar yang membantu pengembangan ilmu dan kreativitasmu.</p>
    </section>

    <div class="container mb-5">
      <h3 class="text-center mb-3">Daftar Koleksi Buku</h3>
      <table class="table table-bordered table-striped table-hover text-center">
        <tr class="table-primary">
          <th>No</th>
          <th>Penulis</th>
          <th>Deskripsi</th>
        </tr>

<?php
// pastikan koneksi.php berisi variabel $conn yang aktif
include 'koneksi.php';

$sql = "SELECT * FROM perpustakaan";
$result = mysqli_query($conn, $sql);

// cek hasil query
if (!$result) {
  echo "<tr><td colspan='3'>Query gagal: " . mysqli_error($conn) . "</td></tr>";
} else {
  if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>";
      echo "<td>" . htmlspecialchars($row['no']) . "</td>";
      echo "<td>" . htmlspecialchars($row['penulis']) . "</td>";
      echo "<td>" . htmlspecialchars($row['deskripsi']) . "</td>";
      echo "</tr>";
    }
  } else {
    echo "<tr><td colspan='3'>Tidak ada data buku.</td></tr>";
  }
}
?>
      </table>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    <p>© 2025 Perpustakaan SMKN 1 Sijunjung | Semua Hak Dilindungi</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>