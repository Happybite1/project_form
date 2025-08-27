<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <a href=""><i class="bi bi-tiktok"></i></a>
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
                <div class="progress-3"></div>
            </div>
            <!-- <div class="progress-text">30% Selesai</div> -->
        </div>

        <div class="form-container">
            <form action="/submit" method="POST" id="property-survey-C">
              @csrf
                <div class="section">
                    <h2 class="section-title">C. NEEDS (kebutuhan)</h2>

                    <div class="form-group">
                        <label class="required">C1.  Apakah Anda sudah memiliki rumah atas nama Anda sendiri saat ini?</label>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="radio" name="rumah" value="Sudah" required>
                                Sudah
                            </label>
                            <label class="option-item">
                                <input type="radio" name="rumah" value="Belum">
                                Belum
                            </label>
                        </div>

                        <div class="form-group">
                        <label class="required">C2. Kalau BELUM Isi Jawaban ini:</label>
                        <p>1. Apa alasan Anda belum memiliki rumah atas nama sendiri?</p>
                        <p>2. Dengan alasan tersebut, dalam kondisi seperti apa, Anda akan sangat MEMBUTUHKAN dengan MENDESAK, untuk membeli rumah?</p>
                        <span> </span>
                        <input type="text" name="alasan" class="input-field" placeholder="Contoh: 1. Ya, saya belum memiliki rumah atas nama sendiri"required></div>

                        <div class="required">
                            <b>C3.</b> Kalau <b>SUDAH</b> Isi Jawaban ini: <br>
                            Mungkinkah Puas Anda memiliki properti tersebut?
                        </div>
                        <!-- Rating responsive -->
                         <div class="rating-container">
                            <div class="rating-item">
                                <input type="radio" id="r1" name="kepuasan" value="1">
                                <label for="r1">1</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="r2" name="kepuasan" value="2">
                                <label for="r2">2</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="r3" name="kepuasan" value="3">
                                <label for="r3">3</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="r4" name="kepuasan" value="4">
                                <label for="r4">4</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="r5" name="kepuasan" value="5">
                                <label for="r5">5</label>
                            </div>
                        </div>

                        <!-- Label keterangan -->
                         <div class="scale-text">
                            <span>Sangat Tidak Puas</span>
                            <span>Sangat Puas</span>
                        </div>


                        <label class="required">C4. Jika C3 Anda menjawab 4 atau 5, Apakah Anda akan memberikan Rekomendasi kepada orang lain?</label>
                        <div class="options-container">
                            <label class="option-item">
                                <input type="radio" name="rekomendasi" value="Sudah" required>
                                Ya
                            </label>
                            <label class="option-item">
                                <input type="radio" name="rekomendasi" value="Belum">
                                Tidak
                            </label>
                        </div>

                        <div class="form-group">
                        <label class="required">Jika menjawab YA: <br>
                            Hal apa yang akan Anda rekomendasikan kepada orang lain? (Mohon jelaskan dengan singkat)</label>
                        <!-- <p>1. Apa alasan Anda belum memiliki rumah atas nama sendiri?</p> -->
                        <!-- <p>2. Dengan alasan tersebut, dalam kondisi seperti apa, Anda akan sangat MEMBUTUHKAN dengan MENDESAK, untuk membeli rumah?</p> -->
                        <span> </span>
                        <input type="text" name="ya" class="input-field" placeholder=""required></div>

                        <div class="form-group">
                        <label class="required">Jika menjawab Tidak: <br>
                            Apa alasan Anda tidak memberikannya kepada orang lain? (Mohon jelaskan dengan singkat) </label>
                        <!-- <p>1. Apa alasan Anda belum memiliki rumah atas nama sendiri?</p> -->
                        <!-- <p>2. Dengan alasan tersebut, dalam kondisi seperti apa, Anda akan sangat MEMBUTUHKAN dengan MENDESAK, untuk membeli rumah?</p> -->
                        <span> </span>
                        <input type="text" name="tidak" class="input-field" placeholder=""required></div>

                        <div class="required">
                            C5. Seberapa besar minat Anda untuk berinvestasi di properti?
                        </div>
                        <!-- Rating responsive -->
                         <div class="rating-container">
                            <div class="rating-item">
                                <input type="radio" id="m1" name="minat" value="1">
                                <label for="m1">1</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="m2" name="minat" value="2">
                                <label for="m2">2</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="m3" name="minat" value="3">
                                <label for="m3">3</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="m4" name="minat" value="4">
                                <label for="m4">4</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="m5" name="minat" value="5">
                                <label for="m5">5</label>
                            </div>
                        </div>

                        <!-- Label keterangan -->
                         <div class="scale-text">
                            <span>Biasa Saja</span>
                            <span>Sangat Besar</span>
                        </div>

                        <div class="form-group">
                        <label class="required">C6. Menurut Anda, berapa persen dari penghasilan Anda yang dibutuhkan untuk mulai berinvestasi di properti? (Mohon jelaskan secara singkat)</label>
                        <!-- <p>1. Apa alasan Anda belum memiliki rumah atas nama sendiri?</p> -->
                        <!-- <p>2. Dengan alasan tersebut, dalam kondisi seperti apa, Anda akan sangat MEMBUTUHKAN dengan MENDESAK, untuk membeli rumah?</p> -->
                        <span> </span>
                        <input type="text" name="alasan_investasi" class="input-field" placeholder=""required></div>

                        <div class="form-group">
                        <label class="required">C7. Berdasarkan penghasilan Anda saat ini, di usia berapa menurut Anda bisa memiliki properti pertama Anda? (Mohon jelaskan secara singkat)</label>
                        <!-- <p>1. Apa alasan Anda belum memiliki rumah atas nama sendiri?</p> -->
                        <!-- <p>2. Dengan alasan tersebut, dalam kondisi seperti apa, Anda akan sangat MEMBUTUHKAN dengan MENDESAK, untuk membeli rumah?</p> -->
                        <span> </span>
                        <input type="text" name="alasan_properti" class="input-field" placeholder=""required></div>

                        <div class="form-group">
                        <label class="required">C8. Dengan alasan tersebut, dalam kondisi seperti apa, Anda akan sangat MENGINGINKAN, untuk membeli rumah kedua dst?</label>
                        <!-- <p>1. Apa alasan Anda belum memiliki rumah atas nama sendiri?</p> -->
                        <!-- <p>2. Dengan alasan tersebut, dalam kondisi seperti apa, Anda akan sangat MEMBUTUHKAN dengan MENDESAK, untuk membeli rumah?</p> -->
                        <span> </span>
                        <input type="text" name="keinginan" class="input-field" placeholder=""required></div>

                        <h3 class="required"><b>C9.</b> Apa yang menjadi kriteria utama bagi Anda dalam memilih Rumah / Apartemen? (Urutkan)</h3>
                        <div class="table-responsive">
                          <table>
                            <thead>
                              <tr>
                                <th></th>
                                <th>1</th>
                                <th>2</th>
                                <th>3</th>
                                <th>4</th>
                                <th>5</th>
                                <th>6</th>
                                <th>7</th>
                                <th>8</th>
                                <th>9</th>
                                <th>10</th>
                              </tr>
                            </thead>
      <tbody>
        <tr>
          <td>Lokasi strategis</td>
          <td><input type="radio" name="lokasi" value="1"></td>
          <td><input type="radio" name="lokasi" value="2"></td>
          <td><input type="radio" name="lokasi" value="3"></td>
          <td><input type="radio" name="lokasi" value="4"></td>
          <td><input type="radio" name="lokasi" value="5"></td>
          <td><input type="radio" name="lokasi" value="6"></td>
          <td><input type="radio" name="lokasi" value="7"></td>
          <td><input type="radio" name="lokasi" value="8"></td>
          <td><input type="radio" name="lokasi" value="9"></td>
          <td><input type="radio" name="lokasi" value="10"></td>
        </tr>
        <tr>
          <td>Harga terjangkau</td>
          <td><input type="radio" name="harga" value="1"></td>
          <td><input type="radio" name="harga" value="2"></td>
          <td><input type="radio" name="harga" value="3"></td>
          <td><input type="radio" name="harga" value="4"></td>
          <td><input type="radio" name="harga" value="5"></td>
          <td><input type="radio" name="harga" value="6"></td>
          <td><input type="radio" name="harga" value="7"></td>
          <td><input type="radio" name="harga" value="8"></td>
          <td><input type="radio" name="harga" value="9"></td>
          <td><input type="radio" name="harga" value="10"></td>
        </tr>
        <tr>
          <td>Akses transportasi mudah</td>
          <td><input type="radio" name="transportasi" value="1"></td>
          <td><input type="radio" name="transportasi" value="2"></td>
          <td><input type="radio" name="transportasi" value="3"></td>
          <td><input type="radio" name="transportasi" value="4"></td>
          <td><input type="radio" name="transportasi" value="5"></td>
          <td><input type="radio" name="transportasi" value="6"></td>
          <td><input type="radio" name="transportasi" value="7"></td>
          <td><input type="radio" name="transportasi" value="8"></td>
          <td><input type="radio" name="transportasi" value="9"></td>
          <td><input type="radio" name="transportasi" value="10"></td>
        </tr>
        <tr>
          <td>Keamanan lingkungan</td>
          <td><input type="radio" name="keamanan" value="1"></td>
          <td><input type="radio" name="keamanan" value="2"></td>
          <td><input type="radio" name="keamanan" value="3"></td>
          <td><input type="radio" name="keamanan" value="4"></td>
          <td><input type="radio" name="keamanan" value="5"></td>
          <td><input type="radio" name="keamanan" value="6"></td>
          <td><input type="radio" name="keamanan" value="7"></td>
          <td><input type="radio" name="keamanan" value="8"></td>
          <td><input type="radio" name="keamanan" value="9"></td>
          <td><input type="radio" name="keamanan" value="10"></td>
        </tr>
        <tr>
          <td>Fasilitas pendukung lengkap</td>
          <td><input type="radio" name="fasilitas" value="1"></td>
          <td><input type="radio" name="fasilitas" value="2"></td>
          <td><input type="radio" name="fasilitas" value="3"></td>
          <td><input type="radio" name="fasilitas" value="4"></td>
          <td><input type="radio" name="fasilitas" value="5"></td>
          <td><input type="radio" name="fasilitas" value="6"></td>
          <td><input type="radio" name="fasilitas" value="7"></td>
          <td><input type="radio" name="fasilitas" value="8"></td>
          <td><input type="radio" name="fasilitas" value="9"></td>
          <td><input type="radio" name="fasilitas" value="10"></td>
        </tr>
        <tr>
          <td>Nilai investasi tinggi</td>
          <td><input type="radio" name="investasi" value="1"></td>
          <td><input type="radio" name="investasi" value="2"></td>
          <td><input type="radio" name="investasi" value="3"></td>
          <td><input type="radio" name="investasi" value="4"></td>
          <td><input type="radio" name="investasi" value="5"></td>
          <td><input type="radio" name="investasi" value="6"></td>
          <td><input type="radio" name="investasi" value="7"></td>
          <td><input type="radio" name="investasi" value="8"></td>
          <td><input type="radio" name="investasi" value="9"></td>
          <td><input type="radio" name="investasi" value="10"></td>
        </tr>
        <tr>
          <td>Reputasi developer terpercaya</td>
          <td><input type="radio" name="reputasi" value="1"></td>
          <td><input type="radio" name="reputasi" value="2"></td>
          <td><input type="radio" name="reputasi" value="3"></td>
          <td><input type="radio" name="reputasi" value="4"></td>
          <td><input type="radio" name="reputasi" value="5"></td>
          <td><input type="radio" name="reputasi" value="6"></td>
          <td><input type="radio" name="reputasi" value="7"></td>
          <td><input type="radio" name="reputasi" value="8"></td>
          <td><input type="radio" name="reputasi" value="9"></td>
          <td><input type="radio" name="reputasi" value="10"></td>
        </tr>
        <tr>
          <td>Desain & tata ruang menarik</td>
          <td><input type="radio" name="desain" value="1"></td>
          <td><input type="radio" name="desain" value="2"></td>
          <td><input type="radio" name="desain" value="3"></td>
          <td><input type="radio" name="desain" value="4"></td>
          <td><input type="radio" name="desain" value="5"></td>
          <td><input type="radio" name="desain" value="6"></td>
          <td><input type="radio" name="desain" value="7"></td>
          <td><input type="radio" name="desain" value="8"></td>
          <td><input type="radio" name="desain" value="9"></td>
          <td><input type="radio" name="desain" value="10"></td>
        </tr>
        <tr>
          <td>Lingkungan hidup nyaman</td>
          <td><input type="radio" name="lingkungan" value="1"></td>
          <td><input type="radio" name="lingkungan" value="2"></td>
          <td><input type="radio" name="lingkungan" value="3"></td>
          <td><input type="radio" name="lingkungan" value="4"></td>
          <td><input type="radio" name="lingkungan" value="5"></td>
          <td><input type="radio" name="lingkungan" value="6"></td>
          <td><input type="radio" name="lingkungan" value="7"></td>
          <td><input type="radio" name="lingkungan" value="8"></td>
          <td><input type="radio" name="lingkungan" value="9"></td>
          <td><input type="radio" name="lingkungan" value="10"></td>
        </tr>
        <tr>
          <td>Legalitas & dokumen aman</td>
          <td><input type="radio" name="legalitas" value="1"></td>
          <td><input type="radio" name="legalitas" value="2"></td>
          <td><input type="radio" name="legalitas" value="3"></td>
          <td><input type="radio" name="legalitas" value="4"></td>
          <td><input type="radio" name="legalitas" value="5"></td>
          <td><input type="radio" name="legalitas" value="6"></td>
          <td><input type="radio" name="legalitas" value="7"></td>
          <td><input type="radio" name="legalitas" value="8"></td>
          <td><input type="radio" name="legalitas" value="9"></td>
          <td><input type="radio" name="legalitas" value="10"></td>
        </tr>
      </tbody>
    </table>
  </div>

  <h3 class="required"><b>C10.</b> Berikan Penilaian seberapa penting atribut sebagaimana Jawaban C9. dalam menentukan pemilihan properti pengembang.</h3>

  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th></th>
          <th>1</th>
          <th>2</th>
          <th>3</th>
          <th>4</th>
          <th>5</th>
          <th>6</th>
          <th>7</th>
          <th>8</th>
          <th>9</th>
          <th>10</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Lokasi strategis</td>
          <td><input type="radio" name="lokasi_2" value="1"></td>
          <td><input type="radio" name="lokasi_2" value="2"></td>
          <td><input type="radio" name="lokasi_2" value="3"></td>
          <td><input type="radio" name="lokasi_2" value="4"></td>
          <td><input type="radio" name="lokasi_2" value="5"></td>
          <td><input type="radio" name="lokasi_2" value="6"></td>
          <td><input type="radio" name="lokasi_2" value="7"></td>
          <td><input type="radio" name="lokasi_2" value="8"></td>
          <td><input type="radio" name="lokasi_2" value="9"></td>
          <td><input type="radio" name="lokasi_2" value="10"></td>
        </tr>
        <tr>
          <td>Harga terjangkau</td>
          <td><input type="radio" name="harga_2" value="1"></td>
          <td><input type="radio" name="harga_2" value="2"></td>
          <td><input type="radio" name="harga_2" value="3"></td>
          <td><input type="radio" name="harga_2" value="4"></td>
          <td><input type="radio" name="harga_2" value="5"></td>
          <td><input type="radio" name="harga_2" value="6"></td>
          <td><input type="radio" name="harga_2" value="7"></td>
          <td><input type="radio" name="harga_2" value="8"></td>
          <td><input type="radio" name="harga_2" value="9"></td>
          <td><input type="radio" name="harga_2" value="10"></td>
        </tr>
        <tr>
          <td>Akses transportasi mudah</td>
          <td><input type="radio" name="transportasi_2" value="1"></td>
          <td><input type="radio" name="transportasi_2" value="2"></td>
          <td><input type="radio" name="transportasi_2" value="3"></td>
          <td><input type="radio" name="transportasi_2" value="4"></td>
          <td><input type="radio" name="transportasi_2" value="5"></td>
          <td><input type="radio" name="transportasi_2" value="6"></td>
          <td><input type="radio" name="transportasi_2" value="7"></td>
          <td><input type="radio" name="transportasi_2" value="8"></td>
          <td><input type="radio" name="transportasi_2" value="9"></td>
          <td><input type="radio" name="transportasi_2" value="10"></td>
        </tr>
        <tr>
          <td>Keamanan lingkungan</td>
          <td><input type="radio" name="keamanan_2" value="1"></td>
          <td><input type="radio" name="keamanan_2" value="2"></td>
          <td><input type="radio" name="keamanan_2" value="3"></td>
          <td><input type="radio" name="keamanan_2" value="4"></td>
          <td><input type="radio" name="keamanan_2" value="5"></td>
          <td><input type="radio" name="keamanan_2" value="6"></td>
          <td><input type="radio" name="keamanan_2" value="7"></td>
          <td><input type="radio" name="keamanan_2" value="8"></td>
          <td><input type="radio" name="keamanan_2" value="9"></td>
          <td><input type="radio" name="keamanan_2" value="10"></td>
        </tr>
        <tr>
          <td>Fasilitas pendukung lengkap</td>
          <td><input type="radio" name="fasilitas_2" value="1"></td>
          <td><input type="radio" name="fasilitas_2" value="2"></td>
          <td><input type="radio" name="fasilitas_2" value="3"></td>
          <td><input type="radio" name="fasilitas_2" value="4"></td>
          <td><input type="radio" name="fasilitas_2" value="5"></td>
          <td><input type="radio" name="fasilitas_2" value="6"></td>
          <td><input type="radio" name="fasilitas_2" value="7"></td>
          <td><input type="radio" name="fasilitas_2" value="8"></td>
          <td><input type="radio" name="fasilitas_2" value="9"></td>
          <td><input type="radio" name="fasilitas_2" value="10"></td>
        </tr>
        <tr>
          <td>Nilai investasi tinggi</td>
          <td><input type="radio" name="investasi_2" value="1"></td>
          <td><input type="radio" name="investasi_2" value="2"></td>
          <td><input type="radio" name="investasi_2" value="3"></td>
          <td><input type="radio" name="investasi_2" value="4"></td>
          <td><input type="radio" name="investasi_2" value="5"></td>
          <td><input type="radio" name="investasi_2" value="6"></td>
          <td><input type="radio" name="investasi_2" value="7"></td>
          <td><input type="radio" name="investasi_2" value="8"></td>
          <td><input type="radio" name="investasi_2" value="9"></td>
          <td><input type="radio" name="investasi_2" value="10"></td>
        </tr>
        <tr>
          <td>Reputasi developer terpercaya</td>
          <td><input type="radio" name="reputasi_2" value="1"></td>
          <td><input type="radio" name="reputasi_2" value="2"></td>
          <td><input type="radio" name="reputasi_2" value="3"></td>
          <td><input type="radio" name="reputasi_2" value="4"></td>
          <td><input type="radio" name="reputasi_2" value="5"></td>
          <td><input type="radio" name="reputasi_2" value="6"></td>
          <td><input type="radio" name="reputasi_2" value="7"></td>
          <td><input type="radio" name="reputasi_2" value="8"></td>
          <td><input type="radio" name="reputasi_2" value="9"></td>
          <td><input type="radio" name="reputasi_2" value="10"></td>
        </tr>
        <tr>
          <td>Desain & tata ruang menarik</td>
          <td><input type="radio" name="desain_2" value="1"></td>
          <td><input type="radio" name="desain_2" value="2"></td>
          <td><input type="radio" name="desain_2" value="3"></td>
          <td><input type="radio" name="desain_2" value="4"></td>
          <td><input type="radio" name="desain_2" value="5"></td>
          <td><input type="radio" name="desain_2" value="6"></td>
          <td><input type="radio" name="desain_2" value="7"></td>
          <td><input type="radio" name="desain_2" value="8"></td>
          <td><input type="radio" name="desain_2" value="9"></td>
          <td><input type="radio" name="desain_2" value="10"></td>
        </tr>
        <tr>
          <td>Lingkungan hidup nyaman</td>
          <td><input type="radio" name="lingkungan_2" value="1"></td>
          <td><input type="radio" name="lingkungan_2" value="2"></td>
          <td><input type="radio" name="lingkungan_2" value="3"></td>
          <td><input type="radio" name="lingkungan_2" value="4"></td>
          <td><input type="radio" name="lingkungan_2" value="5"></td>
          <td><input type="radio" name="lingkungan_2" value="6"></td>
          <td><input type="radio" name="lingkungan_2" value="7"></td>
          <td><input type="radio" name="lingkungan_2" value="8"></td>
          <td><input type="radio" name="lingkungan_2" value="9"></td>
          <td><input type="radio" name="lingkungan_2" value="10"></td>
        </tr>
        <tr>
          <td>Legalitas & dokumen aman</td>
          <td><input type="radio" name="legalitas_2" value="1"></td>
          <td><input type="radio" name="legalitas_2" value="2"></td>
          <td><input type="radio" name="legalitas_2" value="3"></td>
          <td><input type="radio" name="legalitas_2" value="4"></td>
          <td><input type="radio" name="legalitas_2" value="5"></td>
          <td><input type="radio" name="legalitas_2" value="6"></td>
          <td><input type="radio" name="legalitas_2" value="7"></td>
          <td><input type="radio" name="legalitas_2" value="8"></td>
          <td><input type="radio" name="legalitas_2" value="9"></td>
          <td><input type="radio" name="legalitas_2" value="10"></td>
        </tr>
      </tbody>
    </table>
  </div>

   <div class="required">
                         Mau Tau Lebih Lanjut Tentang Ternak Properti? <br>
                         *Follow Sosial Media Kami dibawah ini!!
                        </div>
                        <!-- Rating responsive -->
                         <div class="rating-container">
                            <div class="rating-item">
                                <input type="radio" id="k1" name="media" value="1">
                                <label for="k1">1</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="k2" name="media" value="2">
                                <label for="k2">2</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="k3" name="media" value="3">
                                <label for="k3">3</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="k4" name="media" value="4">
                                <label for="k4">4</label>
                            </div>
                            <div class="rating-item">
                                <input type="radio" id="k5" name="media" value="5">
                                <label for="k5">5</label>
                            </div>
                        </div>

                        <div class="button-group">
                        <button class="btn-next">Kembali</button>
                        <button class="btn-next">Submit</button>
                        <!-- <button class="btn-next">Selanjutnya</button> -->
                    </div>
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

    <script src="main.js"></script>
</body>
</html>