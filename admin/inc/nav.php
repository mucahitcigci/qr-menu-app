<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3">
            <button class="btn btn-primary btn-sm me-3 d-md-none" id="menu-toggle" onclick="toggleMenu()">
    <i class="fa-solid fa-bars"></i>
</button>
            <div class="container-fluid">
                <span class="navbar-text ms-auto">
                  <div class="dropdown">
    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="me-2">Hoşgeldin, <b><?php echo $_SESSION['full_name']; ?></b></span> 
        👋
    </a>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
        <li>
            <a class="dropdown-item" href="profile.php">
                <i class="fa-solid fa-user-gear me-2"></i> Profilim
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        <li>
            <a class="dropdown-item text-danger" href="logout.php" onclick="sessionStorage.clear()">
                <i class="fa-solid fa-right-from-bracket me-2"></i> Çıkış Yap
            </a>
        </li>
    </ul>
</div>
                </span>
            </div>
        </nav>