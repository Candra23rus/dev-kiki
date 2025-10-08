<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Cek Pengajuan</title>
<link rel="stylesheet" type="text/css" href="{{asset('css/dashboard.css')}}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<!-- Navbar -->
<div class="navbar-biru">
    <div class="logo"><img src="{{asset('logo.png')}}" height="80rem"></div>
</div>

  <!-- Navbar hitam -->
  <div class="navbar">
    <div class="navbar-left">
  <div class="dropdown">
    <a href="#">Layanan Administrasi ▾</a>
    <div class="dropdown-content">
      <a href="{{route('pengajuan')}}">Pengajuan Baru</a>
      <a href="{{route('tracking')}}">Tracking Pengajuan</a>
    </div>
  </div>
</div>

    <div class="navbar-right" id="userMenu">
        <span>{{ Auth::user()->name }}</span>
        <img src="{{ asset('user.png') }}" alt="User">
        <!-- Dropdown User -->
        <div class="dropdown-user" id="dropdownUser">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>
  </div>
<script>
    // Toggle dropdown saat avatar diklik
    document.getElementById("userMenu").addEventListener("click", function() {
        let menu = document.getElementById("dropdownUser");
        menu.style.display = (menu.style.display === "block") ? "none" : "block";
    });

    // Klik di luar dropdown menutup menu
    document.addEventListener("click", function(event) {
        let userMenu = document.getElementById("userMenu");
        let dropdown = document.getElementById("dropdownUser");
        if (!userMenu.contains(event.target)) {
            dropdown.style.display = "none";
        }
    });
</script>

</body>
</html>

