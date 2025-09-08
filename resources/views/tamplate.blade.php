<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Dinas Komunikasi, Informatika dan Statistik</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Bebas+Neue&family=Trykker&display=swap"
        rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</head>

<style>
/* ===== Header Unit / Layanan / Sublayanan ===== */ 
.subsubcategory-header {
    cursor: pointer;
    padding: 8px 10px;
    margin-bottom: 5px;
    background-color: #f1f1f1;
    border-radius: 5px;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background-color 0.3s ease;
}
 

/* ===== Arrow Icon ===== */
.arrow {
    transition: transform 0.3s ease;
}

/* ===== Container Layanan ===== */
.layanan-content {
    display: none; /* default hidden */
    margin-left: 20px;
}

/* ===== List FAQ ===== */
.faq-list {
    list-style: none;
    padding-left: 0;
    margin-left: 10px;
    display: none; /* default hidden, akan di-toggle JS */
}

/* ===== Item FAQ ===== */
.faq-item {
    margin-bottom: 5px;
    overflow: visible; /* pastikan jawaban terlihat */
}

/* ===== Pertanyaan ===== */
.faq-question {
    cursor: pointer;
    background-color: #f9f9f9;
    padding: 6px 8px;
    border-radius: 5px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background-color 0.3s ease;
}

.faq-question:hover {
    background-color: #ececec;
}
</style>

<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <div class="logo-icon">
                        <img src="assets/logo-kominfo.png" alt="">
                    </div>
                    <div class="logo-text">
                        <!-- <h1>DISKOMINFOTIK</h1> -->
                        <p>Frequently Asked Questions<span>DISKOMINFOTIK BLITAR</span></p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h2>Cari Tau <span id="element"></span></h2>
            <p>Yuk, temukan info tentang layanan digital dan program Dinas Kominfo dengan cara yang gampang dan cepat.
            </p>
            <div class="search-box">
                <input type="text" class="search-input" placeholder="Cari pertanyaan atau kata kunci..."
                    id="searchInput">
                <button class="search-btn" onclick="searchFAQ()">🔍</button>
            </div>
            <div id="searchResults"></div>
        </div>
    </section>
    <main class="main-content">
        <div class="container">
            <div class="content-header">
                <h3>Frequently Asked Questions</h3>
                <p>Pertanyaan yang Sering Diajukan</p>
            </div>

                <div class="categories">
                    @foreach($faqs->groupBy('unitKerja.nama_unit_kerja') as $unitNama => $faqsByUnit)
                        <div class="category-card">
                            <div class="category-header">
                                <div class="category-title">{{ $unitNama }}</div>
                            </div>

                            <div class="deskripsi-container">
                                @if(optional($faqsByUnit->first()->unitKerja)->foto_ketua_unit)
                                    <img src="{{ asset('storage/' . $faqsByUnit->first()->unitKerja->foto_ketua_unit) }}"
                                        alt="Foto Ketua Unit {{ $unitNama }}" class="info-image">
                                @endif
                                <div class="info-deskripsi">
                                    <p>{{ $faqsByUnit->first()->unitKerja->deskripsi ?? '-' }}</p>
                                </div>
                            </div>

                            {{-- Loop layanan --}}
                            @foreach($faqsByUnit->groupBy('layanan.nama_layanan') as $layananNama => $faqsByLayanan)
                                <div class="subcategory-header" style="margin: 10px 0 5px 10px; font-weight:bold;">
                                    {{ $layananNama ?? 'Layanan Tidak Diketahui' }}
                                </div>

                                {{-- Cek apakah ada sublayanan --}}
                                @foreach($faqsByLayanan->groupBy('sublayanan.nama_sub_layanan') as $sublayananNama => $faqList)
                                    @if($sublayananNama !== '')
                                        <div class="subsubcategory-header dropdown-toggle" 
                                            onclick="toggleSubLayanan(this)" 
                                            style="margin: 5px 0 5px 20px; cursor: pointer; font-weight: bold;">
                                            {{ $sublayananNama ?? 'Sublayanan Tidak Diketahui' }}
                                            <span class="arrow">▶</span>
                                        </div>
                                    @endif

                                    <ul class="faq-list" style="margin-left: {{ $sublayananNama !== '' ? '30px' : '10px' }}; display: none;">
                                        @foreach($faqList as $faq)
                                            <li class="faq-item">
                                                <div class="faq-question" onclick="toggleFAQ(this)" style="cursor: pointer;">
                                                    <span>{{ $faq->question }}</span>
                                                    <span class="arrow">▼</span>
                                                </div>
                                                <div class="faq-answer">
                                                    {{ $faq->answer }}
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endforeach

                            @endforeach
                        </div>
                    @endforeach
                </div>


        </div>
    </main>
    <section class="contact-section">
        <div class="container">
            <h3>Butuh Bantuan Lebih Lanjut?</h3>
            <p>Tim customer service kami siap membantu Anda</p>
            <div class="contact-grid">
                <div class="contact-card">
                    <div class="contact-icon">📞</div>
                    <h4>Halo Diskominfotik</h4>
                    <p>(0342) 801734</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">✉️</div>
                    <h4>Email Support</h4>
                    <p>diskominfo@blitarkota.go.id</p>
                    <p>Respon dalam 1x24 jam</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">💬</div>
                    <a href="http://diskominfotik.blitarkota.go.id/">
                        <h4>Website Resmi DisKominfotik</h4>
                    </a>
                    <p>Jam Kerja Dinas Komunikasi, Informatika dan Statistik Kota Blitar </p>
                    <p>Senin - Jumat, 08:00-15:30</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon"><i class="fa-solid fa-eye"></i></div>
                    <div class="visitor-counter" style="margin-bottom:20px;">
                        <h4>Total Pengunjung Hari ini</h4>
                        <h5>{{ $totalViews }}</h5>
                        <p>Terimakasih atas kunjungannya </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<div class="form-container">
    <div class="form-header">
        <h1>Form Pengajuan & Saran</h1>
        <p>Silakan isi formulir di bawah ini untuk mengirimkan pengajuan atau saran Anda</p>
    </div>

    <form action="{{ route('masukan.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Masukkan nama lengkap Anda">
            @error('nama')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="contoh@email.com">
            @error('email')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="saran">Pengajuan/Saran</label>
            <textarea id="saran" name="saran" required placeholder="Tuliskan pengajuan atau saran Anda di sini...">{{ old('saran') }}</textarea>
            @error('saran')
                <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>

        <!-- reCAPTCHA -->
        <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
        @if ($errors->has('g-recaptcha-response'))
            <small style="color:rgb(0, 0, 0); background-color: rgb(255, 208, 0); border-radius: 4px; padding: 10px;">{{ $errors->first('g-recaptcha-response') }}</small>
        @endif

        <button type="submit" class="submit-btn">Kirim Pengajuan</button>
    </form>
</div>
    <footer>
        <div class="container">
            <p>&copy;Dinas Komunikasi, Informatika dan Statistik Kota Blitar - PKL UNU BLITAR 2025</p>
        </div>
    </footer>
    
    <script>
function toggleLayanan(element) {
    element.classList.toggle('open');

    // Cari container div yang berisi sublayanan & FAQ
    const container = element.nextElementSibling;
    if (!container) return;

    if (container.style.display === 'none' || container.style.display === '') {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }

    // Putar panah
    const arrow = element.querySelector('.arrow');
    if (arrow) {
        arrow.style.transform = container.style.display === 'block' ? 'rotate(90deg)' : 'rotate(0deg)';
    }
}

function toggleSubLayanan(element) {
    element.classList.toggle('open');

    // Cari ul yang berisi FAQ
    let nextUl = element.nextElementSibling;
    // Jika ada wrapper lain, cari ul secara fleksibel
    while (nextUl && nextUl.tagName !== 'UL') {
        nextUl = nextUl.nextElementSibling;
    }
    if (!nextUl) return;

    if (nextUl.style.display === 'none' || nextUl.style.display === '') {
        nextUl.style.display = 'block';
    } else {
        nextUl.style.display = 'none';
    }

    // Putar panah
    const arrow = element.querySelector('.arrow');
    if (arrow) {
        arrow.style.transform = nextUl.style.display === 'block' ? 'rotate(90deg)' : 'rotate(0deg)';
    }
}

function toggleFAQ(element) {
    const li = element.closest('.faq-item'); 
    if (!li) return;

    const answer = li.querySelector('.faq-answer'); 
    const arrow = element.querySelector('.arrow');

    if (!answer) return;

    // Toggle class 'show' agar bisa dikontrol dengan CSS
    answer.classList.toggle('show');

    // Ubah panah
    if(arrow) {
        arrow.textContent = answer.classList.contains('show') ? '▲' : '▼';
    }
}
    </script>


<script>
const searchInput = document.getElementById('searchInput');

// Jalankan pencarian ketika tekan Enter
searchInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        searchFAQ();
    }
});

function searchFAQ() {
    let keyword = searchInput.value.trim();

    if (keyword === "") {
        document.getElementById('searchResults').innerHTML = "";
        return;
    }

    fetch(`/search-faq?keyword=${encodeURIComponent(keyword)}`)
        .then(response => response.json())
        .then(data => {
            let resultDiv = document.getElementById('searchResults');
            resultDiv.innerHTML = "";

            if (data.length === 0) {
                resultDiv.innerHTML = "<p>Tidak ada hasil ditemukan.</p>";
            } else {
                data.forEach(faq => {
                    resultDiv.innerHTML += `
                        <div class="faq-item">
                            <strong>${faq.question}</strong><br>
                            <small>${faq.answer}</small>
                        </div>
                        <hr>
                    `;
                });
            }
        })
        .catch(error => console.error('Error:', error));
}
</script>






    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <!-- Setup and start animation! -->
    <script>
        var typed = new Typed('#element', {
            strings: ["Tentang Diskominfotik", "Terkait Layanan", "Informasi Aktual"],
            loop: true,
            typeSpeed: 50,
        });
    </script>
    <!-- Script Masukkan/Saran -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('suggestionForm').addEventListener('submit', function(e) {
    e.preventDefault(); // hentikan submit normal

    const form = e.target;
    const formData = new FormData(form);

    // Validasi input wajib
    if (!form.nama.value.trim() || !form.email.value.trim() || !form.saran.value.trim()) {
        Swal.fire({
            icon: 'warning',
            title: 'Oops!',
            text: 'Semua kolom harus diisi!'
        });
        return;
    }

    // Validasi reCAPTCHA
    if (typeof grecaptcha !== 'undefined') {
        const captchaResponse = grecaptcha.getResponse();
        if (!captchaResponse) {
            Swal.fire({
                icon: 'warning',
                title: 'Captcha belum dicentang',
                text: 'Silakan verifikasi bahwa Anda bukan robot.'
            });
            return;
        }
    }

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Masukan Anda sudah terkirim.',
                timer: 2000,
                showConfirmButton: false
            });

            // Reset form input
            form.reset();

            // Reset reCAPTCHA (hanya jika pakai reCAPTCHA v2)
            if (typeof grecaptcha !== 'undefined') {
                grecaptcha.reset();
            }
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message || 'Terjadi kesalahan. Coba lagi.'
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: 'Terjadi kesalahan pada server.'
        });
        console.error(error);
    });
});
</script>
</body>

</html>