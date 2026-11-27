<x-app-layout>

    <!-- Tambahkan link AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Hero Section -->
    <div class="position-relative text-center text-white mb-5" 
         style="background-image: url('{{ asset('image/Tampilan.png') }}'); background-size: cover; background-position: center; height: 300px;"
         data-aos="fade-up">
        <div class="position-absolute top-50 start-50 translate-middle" style="background-color: rgba(0, 0, 0, 0.4); padding: 20px; border-radius: 10px;">
            <h1 class="fw-bold" style="font-size: 2rem;">Barang Daur Ulang Bukan Berarti Gak Keren!</h1>
            <p class="mt-2 fw-semibold" style="font-size: 1.2rem;">#BanggaPakaiBarangDaurUlang</p>
        </div>
    </div>

    <!-- Prinsip 3R Section -->
    <div class="d-flex justify-content-center mb-5" data-aos="zoom-in">
        <div class="d-flex align-items-center justify-content-center rounded-pill px-4 py-3"
            style="width: 400px; height: 60px; border: 1px solid #299E63;">
            <h2 class="fw-bold mb-0" style="color: #299E63;">
                Prinsip 3R
                <small class="text-muted ms-2" style="font-size: 0.9rem;">(Reduce, Reuse, Recycle)</small>
            </h2>
        </div>
    </div>

    <!-- Barang Daur Ulang Section -->
    <div class="container mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <!-- Judul di kiri -->
            <div>
                <h2 class="fw-bold mb-0" style="font-size: 1.5rem; color: #299E63;" data-aos="fade-right">Barang Daur Ulang</h2>
            </div>

            <!-- Search and Filter di kanan -->
            <form method="GET" action="{{ route('user.catalog') }}" class="d-flex align-items-center" style="gap: 10px; position: relative;">
                <!-- Search Box -->
                <div class="d-flex align-items-center px-3 py-2" 
                     style="border: 1px solid #299E63; border-radius: 50px; background: white; min-height: 45px; width: 200px;"
                     data-aos="fade-up">
                    <i class="bi bi-search me-2" style="color: #299E63;"></i>
                    <input type="text" id="searchInput" name="search" value="{{ isset($search) ? $search : '' }}" class="form-control border-0 p-0" placeholder="Cari Barang" style="box-shadow: none;">
                </div>

                <!-- Filter Button -->
                <button type="button" id="filterToggle" class="btn p-2 bi bi-sliders" style="font-size: 1.5rem; color: #299E63;" data-aos="fade-up"></button>

                <!-- Sort Dropdown -->
                <div id="sortDropdown" style="position: absolute; top: 55px; right: 0; background: white; border: 1px solid #299E63; border-radius: 10px; padding: 10px; display: none; z-index: 1000;">
                    <select name="sort" class="form-select mb-2" style="width: 150px;">
                        <option value="" {{ (empty($sort)) ? 'selected' : '' }}>Urutkan</option>
                        <option value="termurah" {{ (isset($sort) && $sort === 'termurah') ? 'selected' : '' }}>Termurah</option>
                        <option value="termahal" {{ (isset($sort) && $sort === 'termahal') ? 'selected' : '' }}>Termahal</option>
                        <option value="az" {{ $sort === 'az' ? 'selected' : '' }}>Nama (A-Z)</option>
                        <option value="za" {{ $sort === 'za' ? 'selected' : '' }}>Nama (Z-A)</option>
                    </select>
                    <button type="submit" class="btn btn-success w-100">Apply</button>
                </div>
            </form>
        </div>

        <!-- Riwayat Pencarian -->
        <div id="searchHistoryContainer" class="mb-3" data-aos="fade-up">
            <p class="fw-semibold text-muted mb-2">Riwayat Pencarian:</p>
            <div id="searchHistoryList" class="d-flex flex-wrap" style="gap: 10px;"></div>
        </div>
    </div>

    <!-- Produk List -->
    <div class="container mb-4">
        <div class="row g-4">
            @forelse ($catalogs as $catalog)
                <div class="col-12 col-sm-6 col-md-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" 
                        style="transition: transform 0.3s, box-shadow 0.3s, border 0.3s;"
                        onmouseover="this.style.boxShadow='0 6px 20px rgba(0,0,0,0.2)'; this.style.transform='translateY(-5px)'; this.style.border='2px solid #299E63';"
                        onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'; this.style.border='none';">

                        <div class="bg-light d-flex justify-content-center align-items-center" style="height: 200px; overflow: hidden;">
                            <img src="{{ asset('storage/catalogs/' . $catalog->gambar) }}" 
                                alt="{{ $catalog->nama }}" 
                                style="max-height: 100%; max-width: 100%; object-fit: contain; transition: transform 0.3s;"
                                onmouseover="this.style.transform='scale(1.05)'" 
                                onmouseout="this.style.transform='scale(1)'">
                        </div>

                        <div class="card-body d-flex flex-column text-center px-3 py-4">
                            <h5 class="card-title mb-2 text-dark fw-semibold">{{ $catalog->nama }}</h5>
                            <p class="fw-bold mb-3" style="font-size: 1.1rem; color: #299E63;">Rp {{ number_format($catalog->harga, 0, ',', '.') }}</p>
                            <a href="{{ route('order.create', $catalog->id) }}" 
                            class="btn mt-auto px-4 py-2 fw-semibold shadow-sm rounded-pill"
                            style="background-color: #299E63; color: white; border: none; transition: background-color 0.3s;">
                                🛒 Beli Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">
                    <p class="fs-5">Tidak ada barang dalam katalog saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    <footer style="background-color: #299E63; color: white; padding: 40px 20px; text-align: center; font-family: 'Arial', sans-serif; margin-top: 60px;" data-aos="fade-up">
        <div style="max-width: 1100px; margin: 0 auto;">
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 30px;">
                <div style="flex: 1; min-width: 250px; text-align: left;">
                    <h3 style="font-size: 22px; font-weight: bold; margin-bottom: 10px;">Bank Sampah Induk Kota Bandung</h3>
                    <p style="font-size: 16px;">Menginspirasi masyarakat Bandung untuk hidup lebih hijau melalui daur ulang dan pemanfaatan limbah.</p>
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <h4 style="font-size: 18px; font-weight: bold;">Hubungi Kami</h4>
                    <p style="font-size: 16px; margin-top: 10px;">
                        Jl. Cicukang No.60, Bandung<br>
                        Telp: (022) 1234567<br>
                        Email: info@banksampahbdg.com
                    </p>
                </div>
            </div>
            <hr style="margin: 30px 0; border-color: rgba(255, 255, 255, 0.3);">
            <p style="font-size: 14px;">&copy; {{ date('Y') }} Bank Sampah Induk Kota Bandung. All rights reserved.</p>
        </div>
    </footer>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Search History Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById('searchInput');
            const historyContainer = document.getElementById('searchHistoryList');
            const form = searchInput.closest('form');
    
            // Buat tombol hapus semua
            const deleteAllBtn = document.createElement('button');
            deleteAllBtn.innerText = '🗑️ Hapus Semua Riwayat';
            deleteAllBtn.className = 'btn btn-sm btn-outline-danger mb-3';
            deleteAllBtn.style.display = 'none'; // default hidden
            deleteAllBtn.onclick = () => {
                localStorage.removeItem('searchHistory');
                renderHistory();
            };
    
            historyContainer.parentNode.insertBefore(deleteAllBtn, historyContainer);
    
            function renderHistory() {
                const keywords = JSON.parse(localStorage.getItem('searchHistory')) || [];
                historyContainer.innerHTML = '';
                deleteAllBtn.style.display = keywords.length > 0 ? 'inline-block' : 'none';
    
                keywords.slice().reverse().forEach((keyword, index) => {
                    const badgeWrapper = document.createElement('div');
                    badgeWrapper.className = 'position-relative d-inline-block';
    
                    const badge = document.createElement('span');
                    badge.className = 'badge bg-light text-dark border px-3 py-2 pe-4';
                    badge.style.cursor = 'pointer';
                    badge.innerText = keyword;
                    badge.onclick = () => {
                        searchInput.value = keyword;
                        form.submit();
                    };
    
                    const closeBtn = document.createElement('span');
                    closeBtn.innerHTML = '&times;';
                    closeBtn.className = 'position-absolute top-0 end-0 translate-middle badge rounded-pill bg-danger';
                    closeBtn.style.cursor = 'pointer';
                    closeBtn.style.fontSize = '0.7rem';
                    closeBtn.style.marginTop = '-4px';
                    closeBtn.style.marginRight = '-6px';
                    closeBtn.onclick = (e) => {
                        e.stopPropagation();
                        removeKeyword(keyword);
                    };
    
                    badgeWrapper.appendChild(badge);
                    badgeWrapper.appendChild(closeBtn);
                    historyContainer.appendChild(badgeWrapper);
                });
            }
    
            function removeKeyword(keyword) {
                let history = JSON.parse(localStorage.getItem('searchHistory')) || [];
                history = history.filter(item => item !== keyword);
                localStorage.setItem('searchHistory', JSON.stringify(history));
                renderHistory();
            }
    
            form.addEventListener('submit', () => {
                const keyword = searchInput.value.trim();
                if (keyword) {
                    let history = JSON.parse(localStorage.getItem('searchHistory')) || [];
                    if (!history.includes(keyword)) {
                        history.push(keyword);
                        if (history.length > 10) history.shift(); // max 10 keyword
                        localStorage.setItem('searchHistory', JSON.stringify(history));
                    }
                }
            });
    
            renderHistory();
        });
    
        // Filter dropdown toggle
        document.getElementById('filterToggle').addEventListener('click', function () {
            var dropdown = document.getElementById('sortDropdown');
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        });
    
        document.addEventListener('click', function (event) {
            var dropdown = document.getElementById('sortDropdown');
            var button = document.getElementById('filterToggle');
            if (!dropdown.contains(event.target) && !button.contains(event.target)) {
                dropdown.style.display = 'none';
            }
        });
    </script>
    

</x-app-layout>
