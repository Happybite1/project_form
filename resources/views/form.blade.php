<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survei Tren Desain Properti Indonesia untuk Gen-Z</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.min.css">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous"> -->
     <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>
    <div class="container-navbar">
        <nav>
            <div class="nav-logo">
                <!-- <img src="img/tp.jpeg" alt="logo" width="50" height="50"> -->
                <a href="#">Ternak<span>Properti's</span></a>
            </div>

            <div class="media-social">
                <a href="https://www.facebook.com/ternakproperti?igsh=MTVkZGZqcjJlNWQwdg=="><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.twitter.com/ternakproperti?igsh=MTVkZGZqcjJlNWQwdg=="><i class="fab fa-twitter"></i></a>
                <a href="https://www.instagram.com/ternakproperti?igsh=MTVkZGZqcjJlNWQwdg=="><i class="fab fa-instagram"></i></a>
                <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
            </div>
        </nav>
    </div>

    <div class="container">
        <header>
            <!-- <div class="logo">TERN<span style="color: #63b3ed;">AK</span></div> -->
            <h1>Indonesia Property Design Trend From Gen-Z</h1>
            <p>Survei Preferensi Desain Properti untuk Generasi Z</p>
        </header>
        
        <div class="progress-container">
            <div class="progress-bar">
                <div class="progress"></div>
            </div>
            <!-- <div class="progress-text">30% Selesai</div> -->
        </div>
        
        <div class="form-container">
            <form action="/store" method="POST" id="property-survey">
                @csrf
                <!-- Section A: Profil Resp onden -->
                <div class="section">
                    <h2 class="section-title">A. PROFIL RESPONDEN</h2>    
                    <div class="form-group">
                        <label for="name" class="required">Nama Lengkap</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="required">Nomor Telepon</label>
                        <input type="number" id="phone" name="phone" placeholder="Contoh: 081212361234" required>
                        <!-- <div class="example">Contoh: 081212361234</div> -->
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email">
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Jenis Kelamin</label>
                        <span class="mandatory">Pertanyaan ini wajib diisi</span>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="radio" name="gender" value="Laki-laki" required>
                                Laki-laki
                            </label>
                            <label class="option-item">
                                <input type="radio" name="gender" value="Perempuan">
                                Perempuan
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Umur</label>
                        <span class="mandatory">Pertanyaan ini wajib diisi</span>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="radio" name="age" value="20-25 Tahun" required>
                                20 - 25 Tahun
                            </label>
                            <label class="option-item">
                                <input type="radio" name="age" value="25-30 Tahun">
                                25 - 30 Tahun
                            </label>
                            <label class="option-item">
                                <input type="radio" name="age" value="30-35 Tahun">
                                30 - 35 Tahun
                            </label>
                            <label class="option-item">
                                <input type="radio" name="age" value="35-40 Tahun">
                                35 - 40 Tahun
                            </label>
                            <label class="option-item">
                                <input type="radio" name="age" value="40-45 Tahun">
                                40 - 45 Tahun
                            </label>
                            <label class="option-item">
                                <input type="radio" name="age" value="45-50 Tahun">
                                45 - 50 Tahun
                            </label>
                            <label class="option-item">
                                <input type="radio" name="age" value="55-60 Tahun">
                                55 - 60 Tahun
                            </label>
                            <label class="option-item">
                                <input type="radio" name="age" value="60+ Tahun">
                                60+ Tahun
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Pendidikan Terakhir</label>
                        <span class="mandatory">Pertanyaan ini wajib diisi</span>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="radio" name="education" value="Tidak Sekolah" required>
                                Tidak Sekolah
                            </label>
                            <label class="option-item">
                                <input type="radio" name="education" value="SD/Sederajat">
                                SD/Sederajat
                            </label>
                            <label class="option-item">
                                <input type="radio" name="education" value="SMP/Sederajat">
                                SMP/Sederajat
                            </label>
                            <label class="option-item">
                                <input type="radio" name="education" value="SMA/Sederajat">
                                SMA/Sederajat
                            </label>
                            <label class="option-item">
                                <input type="radio" name="education" value="Sarjana (S1)">
                                Sarjana (S1)
                            </label>
                            <label class="option-item">
                                <input type="radio" name="education" value="Pascasarjana (S2/S3)">
                                Pascasarjana (S2/S3)
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Agama</label>
                        <span class="mandatory">Pertanyaan ini wajib diisi</span>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="radio" name="religion" value="Islam" required>
                                Islam
                            </label>
                            <label class="option-item">
                                <input type="radio" name="religion" value="Kristen Protestan">
                                Kristen Protestan
                            </label>
                            <label class="option-item">
                                <input type="radio" name="religion" value="Kristen Katolik">
                                Kristen Katolik
                            </label>
                            <label class="option-item">
                                <input type="radio" name="religion" value="Hindu">
                                Hindu
                            </label>
                            <label class="option-item">
                                <input type="radio" name="religion" value="Budha">
                                Budha
                            </label>
                            <label class="option-item">
                                <input type="radio" name="religion" value="Khonghucu">
                                Khonghucu
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Status</label>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="radio" name="status" value="Belum Menikah" required>
                                Belum Menikah
                            </label>
                            <label class="option-item">
                                <input type="radio" name="status" value="Sudah Menikah">
                                Sudah Menikah
                            </label>
                            <label class="option-item">
                                <input type="radio" name="status" value="Janda/Duda">
                                Janda/Duda
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="children">Jumlah Anak</label>
                        <input type="number" id="children" name="children" min="0" value="0">
                        <div class="example">Ketik 0 jika tidak ada</div>
                    </div>

                    <div class="form-group">
                        <label for="required">Pekerjaan</label>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="checkbox" name="occupation" value="Mahasiswa">
                                Mahasiswa
                            </label>
                            <label class="option-item">
                                <input type="checkbox" name="occupation" value="PNS">
                                PNS
                            </label>
                            <label class="option-item">
                                <input type="checkbox" name="occupation" value="Pegawai Swasta">
                                Pegawai Swasta
                            </label>
                            <label class="option-item">
                                <input type="checkbox" name="occupation" value="TNI/POLRI">
                                TNI/POLRI
                            </label>
                            <label class="option-item">
                                <input type="checkbox" name="occupation" value="Wiraswasta">
                                Wiraswasta
                            </label>
                            <label class="option-item">
                                <input type="checkbox" name="occupation" value="Professional">
                                Professional, sebutkan
                            </label>
                            <label class="option-item">
                                <input type="checkbox" name="occupation" value="Lainnya">
                                Lainnya
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Tempat Tinggal</label>
                        <input type="text" name="address" placeholder="Contoh: Jl. Raya No. 123, Jakarta">
                    </div>

                    <div class="form-group">
                        <label>Bidang usaha</label>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="checkbox" name="business" value="Produksi Barang">
                                Produksi Barang
                            </label>
                            <label class="option-item">
                                <input type="checkbox" name="business" value="Perdagangan Barang">
                                Perdagangan Barang
                            </label>
                            <label class="option-item">
                                <input type="checkbox" name="business" value="Jasa">
                                Jasa
                            </label>
                            <label class="option-item">
                                <input type="checkbox" name="business" value="Lainnya">
                                Lainnya
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Alamat Tempat Usaha</label>
                        <input type="text" name="business_address" placeholder="Contoh: Jl. Usaha No. 456, Jakarta">
                    </div>
                    
                    <div class="form-group">
                        <label>Omzet Usaha keseluruhan perbulan (Rp)</label>
                        <input type="text" name="revenue" placeholder="Contoh: 10000000">
                    </div>
                    
                    <div class="form-group">
                        <label>Manakah Bidang usaha yang utama</label>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="radio" name="main_business" value="Produksi Barang">
                                Produksi Barang
                            </label>
                            <label class="option-item">
                                <input type="radio" name="main_business" value="Perdagangan Barang">
                                Perdagangan Barang
                            </label>
                            <label class="option-item">
                                <input type="radio" name="main_business" value="Jasa">
                                Jasa
                            </label>
                            <label class="option-item">
                                <input type="radio" name="main_business" value="Lainnya">
                                Lainnya
                            </label>
                        </div>
                    </div>
                </div>
                
                
                <!-- <div class="section"> -->
                <!-- </div> -->
                    
                <div class="button-group">
                        <!-- <button class="btn">Kembali</button> -->
                        <button class="btn-next">Selanjutnya</button>
                    </div>
            </form>
            </div>
        </div>
    </div>

    <div class="footer">
        <!-- <img src="img/logo_TP.jpeg" alt="" width="30" height="30"> -->
        <a class="footer__title">Ternak<span>Properti</span>.</a>
        <div class="footer__social">
            <a href="https://www.facebook.com/ternakproperti?igsh=MTVkZGZqcjJlNWQwdg==" class="footer__icon"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.twitter.com/ternakproperti?igsh=MTVkZGZqcjJlNWQwdg==" class="footer__icon"><i class="fab fa-twitter"></i></a>
            <a href="https://www.instagram.com/ternakproperti?igsh=MTVkZGZqcjJlNWQwdg==" class="footer__icon"><i class="fab fa-instagram"></i></a>
        </div>
        <p class="footer__copy">&#169; 2025 TernakProperti. All rigths reserved</p>
    </div>
    <script src="main.js"></script>
</body>
</html>