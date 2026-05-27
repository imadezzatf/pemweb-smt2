<nav class="navbar navbar-expand-lg bg-transparent elegant-border-bottom py-3">
  <div class="container-fluid px-0">
    <a class="navbar-brand fs-3" href="index.php?page=home">Imad Ezzat.</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px; color:#111;" href="index.php?page=home">Home</a></li>
        <li class="nav-item"><a class="nav-link text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px; color:#111;" href="index.php?page=about">About</a></li>
        <li class="nav-item"><a class="nav-link text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px; color:#111;" href="index.php?page=contact">Contact</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px; color:#111;" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
            Studies
          </a>
          <ul class="dropdown-menu rounded-0 border elegant-border mt-2">
            <li><a class="dropdown-item py-2" href="index.php?page=level">Data Level</a></li>
            <li><a class="dropdown-item py-2" href="index.php?page=studies">Data Studies</a></li>
          </ul>
        </li>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" style="color:#111;" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
              <?= $_SESSION['user']; ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end rounded-0 border elegant-border mt-2">
              <li><a class="dropdown-item py-2" href="logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="elegant-btn" href="login.php">Login</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>