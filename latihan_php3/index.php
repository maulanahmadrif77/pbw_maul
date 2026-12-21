<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Maul Sport</title>
    <link rel="icon" href="img/Logo Balap Motor Maul Sport.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <style>
      html {
        scroll-padding-top: 70px;
      }
    </style>
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">Maul Sport</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">login</a>
            </li>
          </ul>
          <!-- theme switcher begin -->
          <div class="d-flex gap-1 ms-lg-3 mb-2 mb-lg-0">
            <button
              id="btnDark"
              type="button"
              class="btn btn-dark"
              title="Dark"
              aria-label="Dark mode"
            >
              <i class="bi bi-moon-stars-fill"></i>
            </button>
            <button
              id="btnLight"
              type="button"
              class="btn btn-danger"
              title="Light"
              aria-label="Light mode"
            >
              <i class="bi bi-brightness-high-fill"></i>
            </button>
          </div>
          <!-- theme switcher end -->
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="home" class="text-center p-5 bg-secondary-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img
            src="img/Logo Balap Motor Maul Sport.png"
            class="img-fluid"
            width="300"
            alt="Logo Maul Sport"
          />
          <div>
            <h1 class="fw-bold display-4">
              Your Dream Bike, Your Winning Ride — MAUL SPORT
            </h1>
            <h4 class="lead display-6">
              Bagi kami, motor bukan hanya alat transportasi, tetapi juga bagian
              dari gaya hidup dan kebebasan dalam berkendara.Temukan motor
              impianmu dan nikmati perjalanan dengan penuh percaya diri bersama
              MAUL SPORT!
            </h4>
            <h6>
              <span id="tanggal"></span>
              <span id="jam"></span>
            </h6>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">ARTICLE</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            				<?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){ 
 
        ?>
            <!-- col begin -->
         <!-- col begin -->
<div class="col">
  <div class="card h-100">
    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
    <div class="card-body">
      <h5 class="card-title"><?= $row['judul']?></h5>
      <p class="card-text">
        <?= $row['isi']?>
      </p>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"
        ><?= $row['tanggal']?></small
      >
    </div>
  </div>
</div> 
<!-- col end --> 
          <!-- col end -->
           <?php
            }
            ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-secondary-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img
                src="img/image_1ac8c052.jpeg"
                class="d-block w-100"
                alt="Gallery 1"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/image_83837a12.jpeg"
                class="d-block w-100"
                alt="Gallery 2"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/image_ea9bb19f.jpeg"
                class="d-block w-100"
                alt="Gallery 3"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/image_e547f06c.jpeg"
                class="d-block w-100"
                alt="Gallery 4"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/image_d001c46d.jpeg"
                class="d-block w-100"
                alt="Gallery 5"
              />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">JADWAL KULIAH DAN KEGIATAN</h1>
        <div class="row row-cols-1 row-cols-md-4 g-4">
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-primary">
                <small class="text-light">Senin</small>
              </div>
              <div class="card-body">
                <h5 class="card-title">09.30-12.00</h5>
                <p class="card-text">
                  Penambangan Data
                  <br />Kulino
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-success">
                <small class="text-light">Selasa</small>
              </div>
              <div class="card-body">
                <h5 class="card-title">12.30-14.10</h5>
                <p class="card-text">
                  Basis Data
                  <br />D.3.M
                </p>
                <h5 class="card-title">18.30-20.10</h5>
                <p class="card-text">
                  Pendidikan Kewarganegaraan
                  <br />Kulino
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-danger">
                <small class="text-light">Rabu</small>
              </div>
              <div class="card-body">
                <h5 class="card-title">09.30-12.00</h5>
                <p class="card-text">
                  Logika Informatika
                  <br />H.3.1
                </p>
                <h5 class="card-title">14.10-15.50</h5>
                <p class="card-text">
                  Pemograman Berbasis Web
                  <br />D.2.k
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-warning">
                <small class="text-light">Kamis</small>
              </div>
              <div class="card-body">
                <h5 class="card-title">09.30-12.00</h5>
                <p class="card-text">
                  Sistem Operasi
                  <br />H.3.2
                </p>
                <h5 class="card-title">12.30-15.00</h5>
                <p class="card-text">
                  Probabilitas Dan Statistik
                  <br />H.4.2
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-info">
                <small class="text-light">Jumat</small>
              </div>
              <div class="card-body">
                <h5 class="card-title">08.40-10.20</h5>
                <p class="card-text">
                  Basis Data
                  <br />H.5.6
                </p>
                <h5 class="card-title">12.30-15.00</h5>
                <p class="card-text">
                  Basis Data
                  <br />H.4.10
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-secondary">
                <small class="text-light">Sabtu</small>
              </div>
              <div class="card-body">
                <h5 class="card-title">LIBUR</h5>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-dark">
                <small class="text-light">Minggu</small>
              </div>
              <div class="card-body">
                <h5 class="card-title">LIBUR</h5>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- profile begin -->
    <section id="profile" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Profil Mahasiswa</h1>
        <div class="row align-items-center justify-content-center g-4">
          <div class="col-12 col-md-4 text-center">
            <img
              src="img/WhatsApp Image 2026-10-30 at 14.27.47.jpeg"
              class="rounded-circle img-fluid border border-4 border-white shadow profile-photo"
              style="width: 220px; height: 220px; object-fit: cover"
              alt="Foto Maulana Ahmad Rifai"
            />
          </div>
          <div class="col-12 col-md-6 col-lg-5">
            <div class="card shadow-sm card-hover">
              <div class="card-body">
                <h5 class="card-title fw-bold mb-0">Maulana Ahmad Rifai</h5>
                <p class="card-subtitle text-body-secondary mb-3">
                  <small>Mahasiswa Teknik Informatika</small>
                </p>
                <div class="table-responsive">
                  <table
                    class="table table-borderless table-sm mx-auto w-auto text-start mb-0"
                  >
                    <tbody>
                      <tr>
                        <th scope="row" class="text-md-end">
                          <i class="bi bi-person-badge me-1"></i>NIM
                        </th>
                        <td>: A11.2025.16584</td>
                      </tr>
                      <tr>
                        <th scope="row" class="text-md-end">
                          <i class="bi bi-mortarboard me-1"></i>Program Studi
                        </th>
                        <td>: Teknik Informatika</td>
                      </tr>
                      <tr>
                        <th scope="row" class="text-md-end">
                          <i class="bi bi-envelope me-1"></i>Email
                        </th>
                        <td>: 11202516584@mhs.dinus.ac.id</td>
                      </tr>
                      <tr>
                        <th scope="row" class="text-md-end">
                          <i class="bi bi-telephone me-1"></i>Telepon
                        </th>
                        <td>: 089510287744</td>
                      </tr>
                      <tr>
                        <th scope="row" class="text-md-end">
                          <i class="bi bi-geo-alt me-1"></i>Alamat
                        </th>
                        <td>: Jl.Citarum</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- profile end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/mallrif" target="_blank"
          ><i class="bi bi-instagram h2 p-2 text-dark"></i
        ></a>
        <a href="https://wa.me/6289510287744" target="_blank"
          ><i class="bi bi-whatsapp h2 p-2 text-dark"></i
        ></a>
      </div>
      <div>Maul Sport &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <!-- Script Tanggal dan Jam -->
    <script type="text/javascript">
      function tampilWaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = [
          "1",
          "2",
          "3",
          "4",
          "5",
          "6",
          "7",
          "8",
          "9",
          "10",
          "11",
          "12",
        ];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }

      tampilWaktu();
      setInterval(tampilWaktu, 1000);
    </script>

    <!-- Script Scroll to Top -->
    <script type="text/javascript">
      const backToTop = document.getElementById("backToTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    </script>

    <!-- Script Theme Switcher (Dark / Light) -->
    <script type="text/javascript">
      const btnDark = document.getElementById("btnDark");
      const btnLight = document.getElementById("btnLight");

      function setTheme(mode) {
        const html = document.documentElement;
        const gelap = mode === "dark";

        html.setAttribute("data-bs-theme", gelap ? "dark" : "light");
        document.body.style.backgroundColor = gelap ? "#212529" : "#ffffff";
        document.body.style.color = gelap ? "#f8f9fa" : "#212529";

        document.querySelectorAll(".text-dark").forEach(function (el) {
          if (gelap) {
            el.style.setProperty("color", "#f8f9fa", "important");
          } else {
            el.style.removeProperty("color");
          }
        });

        try {
          localStorage.setItem("theme", mode);
        } catch (e) {}
      }

      btnDark.addEventListener("click", function () {
        setTheme("dark");
      });
      btnLight.addEventListener("click", function () {
        setTheme("light");
      });

      let temaTersimpan = "light";
      try {
        temaTersimpan = localStorage.getItem("theme") || "light";
      } catch (e) {}
      setTheme(temaTersimpan);
    </script>
  </body>
</html>
