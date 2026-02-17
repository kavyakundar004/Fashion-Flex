<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Welcome | FASHION FLEX</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet"/>

  <!-- AOS Animation CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet"/>

  <style>
    body {
      background-image: url('images/store.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      min-height: 100vh;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
    }

    .navbar-brand {
      font-weight: bold;
      color: #ff69b4 !important;
    }

    .navbar-nav .nav-link.active,
    .navbar-nav .nav-link:hover {
      color: #ff69b4 !important;
    }

    .welcome-box {
      background: rgba(255, 255, 255, 0.9);
      padding: 50px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      max-width: 600px;
      margin: 100px auto;
      text-align: center;
    }

    .btn-custom {
      width: 100%;
      margin-top: 20px;
      padding: 12px;
      font-size: 18px;
      font-weight: 600;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .btn-custom:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    }

    h1 {
      color: #d63384;
      font-weight: bold;
    }

    p {
      font-size: 18px;
      color: #333;
    }
  </style>
</head>
<body>

  <!-- Background Music -->
  <audio autoplay loop hidden>
    <source src="music/background.mp3" type="audio/mpeg">
    <source src="music/background.ogg" type="audio/ogg">
    Your browser does not support the audio element.
  </audio>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">FASHION FLEX</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="welcome.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.html">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="contactuss.html">Contact Us</a></li>
          <li class="nav-item"><a class="nav-link" href="help.html">Help</a></li>
          <li class="nav-item"><a class="nav-link" href="feedback.php">Feedback</a></li>
          <li class="nav-item"><a class="nav-link" href="order_history.php">History</a></li>
          <li class="nav-item"><a class="nav-link" href="order_tracking.html">Order Tracking</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Welcome Section -->
  <div class="container welcome-box" data-aos="zoom-in">
    <h1 class="mb-3">Welcome to <span style="color:#ff4081;">FASHION FLEX</span></h1>
    <p class="mb-4">Hello, <strong>Guest</strong>! Choose an option to continue:</p>

    <button class="btn btn-primary btn-custom" onclick="selectOption('buy')" data-aos="fade-up" data-aos-delay="100">
      <i class="bi bi-bag-fill me-2"></i>Buy Clothes
    </button>

    <button class="btn btn-success btn-custom" onclick="selectOption('rent')" data-aos="fade-up" data-aos-delay="200">
      <i class="bi bi-recycle me-2"></i>Rent Clothes
    </button>

    <button class="btn btn-warning text-white btn-custom" onclick="selectOption('admin')" data-aos="fade-up" data-aos-delay="300">
      <i class="bi bi-person-lock me-2"></i>Admin
    </button>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- AOS JS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });

    function selectOption(option) {
      if (option === 'buy') {
        window.location.href = 'buy_cloths.php';
      } else if (option === 'rent') {
        window.location.href = 'rent.php';
      } else {
        window.location.href = 'admin_login.php';
      }
    }
  </script>
</body>
</html>
