<header class="content-header">
    {{-- Bagian Kiri: Judul Halaman --}}
    <h4 class="fw-bold mb-0">@yield('page-title', 'Dashboard')</h4>

    {{-- Bagian Kanan: Search, Notifikasi, Profil --}}
    <div class="d-flex align-items-center gap-3">
        <div class="input-group">
            <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
            <input type="text" class="form-control bg-light border-0" placeholder="Search...">
        </div>
        <a href="#" class="text-secondary fs-5"><i class="fas fa-bell"></i></a>
        <span class="fw-bold text-dark">
            {{ Auth::user()->name }}
        </span>
        <div class="profile-dropdown">
            <button onclick="toggleDropdown()" class="profile-btn">
                
                <img src="https://i.pravatar.cc/150?u=admin" alt="User Avatar" class="profile-img">
                       
            </button>
            <div id="myDropdown" class="dropdown-content">
                
                {{-- Edit Profile --}}
                <a href="#">Edit Profile</a>

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Logout') }}
                    </a>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
function toggleDropdown() {
    document.getElementById("myDropdown").classList.toggle("show");
}

// Tutup dropdown jika pengguna mengklik di luar menu
window.onclick = function(event) {
    // Pastikan target klik bukan tombol ATAU elemen di dalam tombol
    if (!event.target.closest('.profile-btn')) {
        var dropdowns = document.getElementsByClassName("dropdown-content");
        for (var i = 0; i < dropdowns.length; i++) {
            var openDropdown = dropdowns[i];
            if (openDropdown.classList.contains('show')) {
                openDropdown.classList.remove('show');
            }
        }
    }
}
</script>