<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cv- Keysa Amelia</title>
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h2>Follow Me</h2>

  <!-- Sosial Media -->
  <div class="sidebar-social">
    <a href="https://wa.me/6285888210977" target="_blank"><i class="fab fa-whatsapp"></i></a>
    <a href="https://www.tiktok.com/@me.flouqis" target="_blank"><i class="fab fa-tiktok"></i></a>
    <a href="https://www.instagram.com/akeysaa.luvs" target="_blank"><i class="fab fa-instagram"></i></a>
  </div>

  <ul>
    <a href="#hero"><i class="fas fa-house"></i> Home</a>
    <a href="#about"><i class="fas fa-user"></i> About</a>
    <a href="#resume"><i class="fas fa-file-alt"></i> Resume</a>
    <a href="#portfolio"><i class="fas fa-briefcase"></i> Portfolio</a>
    <a href="#skills"><i class="fas fa-code"></i> Skills</a>
    <a href="#contact"><i class="fas fa-envelope"></i> Contact</a>
  </ul>
</div>

<!-- Main Content -->
<div class="main-content">

  <!-- Hero -->
  <section id="hero" class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <div class="hero-text">
        <h1>Welcome My Portofolio</h1>
        <p class="typing">Portfolio of Keysa Amelia (Web Developer)</p>
      </div>
      <div class="hero-photo">
        <img src="<?php echo e(asset('assets/img/delow.jpg')); ?>" alt="Foto Profil">
      </div>
    </div>
  </section>

  <!-- About -->
  <section id="about">
    <h2 class="section-title">About</h2>
    <div class="about-container">
      <div class="about-img">
        <img src="<?php echo e(asset('assets/img/aky.jpg')); ?>" alt="Foto Profil">
      </div>
      <div class="about-content">
        <h3>Web Developer</h3>
        <p>
          Saya adalah seorang Web Developer dengan pengalaman membuat website
          menggunakan HTML, CSS, JavaScript, dan Laravel.
        </p>
        <ul class="about-info">
          <li><span class="label">Nama:</span> Keysa Amelia</li>
          <li><span class="label">Tempat, Tanggal Lahir:</span> Surakarta, 24 December 2007</li>
          <li><span class="label">No HP:</span> +62 858 8821 0977</li>
          <li><span class="label">Email:</span> akeysaa124@gmail.com</li>
          <li><span class="label">Alamat:</span> Jl. Lengkong Wetan, Kec Serpong Utara, Kab Kota Tangerang Selatan</li>
          <li><span class="label">Status:</span> Mahasiswa</li>
        </ul>
        <p class="about-footer">
          Motto hidup: <em>“Belajar setiap hari, berkembang tanpa henti.”</em>
        </p>
      </div>
    </div>
  </section>

  <!-- Resume -->
  <section id="resume">
    <h2 class="section-title">Resume</h2>

    <!-- Summary -->
    <div class="summary-box">
      <h3 class="summary-name">Keysa Amelia</h3>
      <p>Saya masih ingin terus belajar dan mencoba pengembangan web, terutama mendalami framework Laravel dan Wordpress. <em>Saya terbiasa menggunakan HTML, CSS, dan JavaScript,</em> senang mempelajari hal baru, serta mampu bekerja baik secara individu maupun dalam tim. Saya selalu bersemangat untuk mengembangkan keterampilan di dunia teknologi.</p>
    </div>

    <!-- Resume Container -->
    <div class="resume-container">

      <!-- Kolom kiri -->
      <div class="resume-column">
        <h3>Education</h3>
        <div class="resume-item">
          <span class="year">2014 - 2020</span>
          <h4>MI Raudhatul Muta'alimin</h4>
          <p><em>Jl. Kp. Ciater II No.007/01, Lengkong Wetan, Kec. Serpong, Kota Tangerang Selatan, Banten 15310</em></p>
        </div>
        <div class="resume-item">
          <span class="year">2020 - 2023</span>
          <h4>SMP Negeri 1 Solear</h4>
          <p><em>Perum Bukit, Jl. Bukit, Cikasungka, Kec. Solear, Kabupaten Tangerang, Banten 15730</em></p>
        </div>
        <div class="resume-item">
          <span class="year">2023 - 2026</span>
          <h4>SMKN 6 Tangerang Selatan</h4>
          <p><em>Jurusan Rekayasa Perangkat Lunak</em></p>
          <p><em>Jl. Magnolia VI No.6, Jelupang, Kec. Serpong Utara, Kota Tangerang Selatan, Banten 15323</em></p>
        </div>

        <h3>Skills</h3>
        <div class="skill"><span class="skill-name">HTML</span><div class="skill-bar"><div class="skill-progress" style="width: 90%;"></div></div></div>
        <div class="skill"><span class="skill-name">CSS</span><div class="skill-bar"><div class="skill-progress" style="width: 80%;"></div></div></div>
        <div class="skill"><span class="skill-name">JavaScript</span><div class="skill-bar"><div class="skill-progress" style="width: 75%;"></div></div></div>
        <div class="skill"><span class="skill-name">PHP</span><div class="skill-bar"><div class="skill-progress" style="width: 70%;"></div></div></div>
        <div class="skill"><span class="skill-name">Wordpress</span><div class="skill-bar"><div class="skill-progress" style="width: 45%;"></div></div></div>
        <div class="skill"><span class="skill-name">Laravel</span><div class="skill-bar"><div class="skill-progress" style="width: 30%;"></div></div></div>
      </div>

      <!-- Kolom kanan -->
      <div class="resume-column">
        <h3>Certificate</h3>
        <div class="resume-item">
          <span class="year">November 2024</span>
          <h4>Certificate Junior Backend Developer</h4>
          <p>- Industri KI</p>
        </div>
        <div class="resume-item">
          <span class="year">2025</span>
          <h4>Certificate Tes TOEIC</h4>
          <p>Test of English for International Communication</p>
        </div>

        <h3>Project</h3>
        <div class="resume-item">
          <span class="year">September 2025</span>
          <h4>Membuat CRUD Data Buku Perpustakaan</h4>
          <p>Memerlukan PHP, Composer, database, dan struktur proyek Laravel.</p>
        </div>
        <div class="resume-item">
          <span class="year">September 2025</span>
          <h4>Membuat Website Skincare Dengan Wordpress</h4>
          <p>Project Website Menggunakan PHP, MySQL, Struktur Proyek Wordpress Dll.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact">
    <h2 class="section-title">Contact</h2>
    <div class="contact-container">
      <div class="contact-info">
        <p><i class="fas fa-map-marker-alt"></i> Jl. Lengkong Wetan, Kec Serpong Utara, Kab Kota Tangerang Selatan</p>
        <p><i class="fas fa-phone"></i> +62 858 8821 0977</p>
        <p><i class="fas fa-envelope"></i> akeysaa124@gmail.com</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy; 2025 Keysa Amelia</p>
  </footer>

</div> <!-- end .main-content -->

<!-- Tombol Scroll ke Atas -->
<button id="scrollTopBtn"><i class="fas fa-arrow-up"></i></button>

<script>
  // Smooth scroll sidebar
  const links = document.querySelectorAll('.sidebar a');
  links.forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const targetId = link.getAttribute('href').substring(1);
      const targetSection = document.getElementById(targetId);
      window.scrollTo({
        top: targetSection.offsetTop - 20,
        behavior: 'smooth'
      });
    });
  });

  // Scroll to top
  const scrollBtn = document.getElementById("scrollTopBtn");
  window.addEventListener("scroll", () => {
    if (window.scrollY > 300) {
      scrollBtn.style.display = "flex";
    } else {
      scrollBtn.style.display = "none";
    }
  });
  scrollBtn.addEventListener("click", () => {
    window.scrollTo({
      top: 0,
      behavior: "smooth"
    });
  });
</script>

</body>
</html><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/cv-portfolio-laravel/cv-portfolio-laravel/resources/views/index.blade.php ENDPATH**/ ?>