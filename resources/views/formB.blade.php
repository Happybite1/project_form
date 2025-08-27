<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survei Tren Desain Properti Indonesia untuk Gen-Z</title>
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
                <div class="progress-2"></div>
            </div>
            <!-- <div class="progress-text">30% Selesai</div> -->
        </div>

        <div class="form-container">
            <form action="/saveCheckboxData" method="POST" id="property-survey-B">
                @csrf
                <div class="section">
                    <h2 class="section-title">B. PREFERENSI DESAIN PROPERTI</h2>

                    <div class="form-group">
                        <label class="required">B.1 Sebutkan Developer Properti yang Anda Ingat?</label>
                        <span class="mandatory">Pertanyaan ini wajib diisi</span>
                        <input type="text" name="name" class="input-field" placeholder="Contoh: Ternak Properti, Agung Sedayu Group, dll" required>
                    </div>

                    <div class="question">
                        <label class="required">B.2. Sebutkan Developer Properti Landed House (Real Estate atau Town House) yang Anda Ingat (sesuai urutan) (MA):
                             Dan Dari mana mengetahui tentang Developer Landed House(sesuai urutan) (MA):
                        </label>
                        <p>Silakan Isi Sesuai Yang anda ingat maksimal 10 Jawaban</p>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_1[]" rows="3" style="width:150px;" placeholder="no 1">
                                    </td>
                                    <td><input type="checkbox" name="developer_1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_1[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_2[]" rows="3" style="width:150px;" placeholder="no 2">
                                    </td>
                                    <td><input type="checkbox" name="developer_2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_2[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_3[]" rows="3" style="width:150px;" placeholder="no 3">
                                    </td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_3[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_4[]" rows="3" style="width:150px;" placeholder="no 4">
                                    </td>
                                    <td><input type="checkbox" name="developer_4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_4[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_5[]" rows="3" style="width:150px;" placeholder="no 5">
                                    </td>
                                    <td><input type="checkbox" name="developer_5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_5[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_6[]" rows="3" style="width:150px;" placeholder="no 6">
                                    </td>
                                    <td><input type="checkbox" name="developer_6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_6[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_7[]" rows="3" style="width:150px;" placeholder="no 7">
                                    </td>
                                    <td><input type="checkbox" name="developer_7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_7[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_8[]" rows="3" style="width:150px;" placeholder="no 8">
                                    </td>
                                    <td><input type="checkbox" name="developer_8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_8[]" value="yes"></td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_9[]" rows="3" style="width:150px;" placeholder="no 9">
                                    </td>
                                    <td><input type="checkbox" name="developer_9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_9[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lainnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_10[]" rows="3" style="width:150px;" placeholder="no 10">
                                    </td>
                                    <td><input type="checkbox" name="developer_10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_10[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="question">
                        <label class="required">B.3 PALING menggambarkan Developer Landed House (sesuai urutan) (MA):</label>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value1[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value1[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value1[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value1[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value1[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value1[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value2[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value2[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value2[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value2[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value2[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value2[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value3[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value3[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value3[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value3[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value3[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value3[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value4[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value4[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value4[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value4[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value4[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value4[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value5[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value5[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value5[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value5[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value5[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value5[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value6[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value6[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value6[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value6[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value6[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value6[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value7[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value7[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value7[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value7[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value7[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value7[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value8[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value8[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value8[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value8[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value8[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value8[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value9[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value9[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value9[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value9[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value9[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value9[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_value10[]" value="terkenal"></td>
                                    <td><input type="checkbox" name="developer_value10[]" value="harga"></td>
                                    <td><input type="checkbox" name="developer_value10[]" value="promo"></td>
                                    <td><input type="checkbox" name="developer_value10[]" value="mudah"></td>
                                    <td><input type="checkbox" name="developer_value10[]" value="waktu"></td>
                                    <td><input type="checkbox" name="developer_value10[]" value="kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="question">
                        <label class="required">B.4  Sebutkan Developer Properti Apartemen  yang Anda Ingat (sesuai urutan) (MA):
                             Dan Dari mana mengetahui tentang  Developer Apartemen  (sesuai urutan) (MA):
                        </label>
                        <p>Silakan Isi Sesuai Yang anda ingat maksimal 10 Jawaban</p>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti1[]" rows="3" style="width:150px;" placeholder="no 1">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti1[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti1[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti2[]" rows="3" style="width:150px;" placeholder="no 2">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti2[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti2[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti3[]" rows="3" style="width:150px;" placeholder="no 3">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti3[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti3[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti4[]" rows="3" style="width:150px;" placeholder="no 4">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti4[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti4[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti5[]" rows="3" style="width:150px;" placeholder="no 5">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti5[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti5[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti6[]" rows="3" style="width:150px;" placeholder="no 6">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti6[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti6[]" value="yes"></td>  
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti7[]" rows="3" style="width:150px;" placeholder="no 7">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti7[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti7[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti8[]" rows="3" style="width:150px;" placeholder="no 8">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti8[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti8[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti9[]" rows="3" style="width:150px;" placeholder="no 9">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti9[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti9[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Developer</th>
                                    <th>Teman/Kolega</th>
                                    <th>Iklan TV</th>
                                    <th>Melihat di Internet</th>
                                    <th>Pamflet/Brosur</th>
                                    <th>Media Sosial</th>
                                    <th>Billboard</th>
                                    <th>Neon/Wall Sign</th>
                                    <th>Videotron</th>
                                    <th>Lain</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" name="developer_properti10[]" rows="3" style="width:150px;" placeholder="no 10">
                                    </td>
                                    <td><input type="checkbox" name="developer_properti10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti10[]" value="yes"></td>
                                    <td><input type="checkbox" name="developer_properti10[]" value="yes"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="question">
                        <label class="required">B5. Apa Yang PALING Menggambarkan Developer Apartemen (sesuai urutan) (MA):</label>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value1[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value1[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value1[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value1[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value1[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value1[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value2[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value2[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value2[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value2[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value2[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value2[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value3[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value3[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value3[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value3[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value3[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value3[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value4[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value4[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value4[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value4[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value4[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value4[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value5[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value5[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value5[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value5[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value5[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value5[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value6[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value6[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value6[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value6[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value6[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value6[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value7[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value7[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value7[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value7[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value7[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value7[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value8[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value8[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value8[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value8[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value8[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value8[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value9[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value9[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value9[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value9[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value9[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value9[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <!-- <th>n</th> -->
                                    <th>Terkenal</th>
                                    <th>Harga Menarik</th>
                                    <th>Promo Menarik</th>
                                    <th>Mudah Syarat Kreditnya</th>
                                    <th>Jangka Waktu Cash Bertahap Menarik</th>
                                    <th>Kualitas Bangunan Yang Bagus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td> -->
                                        <!-- <input type="text" name="essay" rows="3" style="width:150px;" placeholder="Tulis jawaban"> -->
                                    <!-- </td> -->
                                    <td><input type="checkbox" name="developer_properti_value10[]" value="Terkenal"></td>
                                    <td><input type="checkbox" name="developer_properti_value10[]" value="Harga"></td>
                                    <td><input type="checkbox" name="developer_properti_value10[]" value="Promo"></td>
                                    <td><input type="checkbox" name="developer_properti_value10[]" value="Mudah"></td>
                                    <td><input type="checkbox" name="developer_properti_value10[]" value="Waktu"></td>
                                    <td><input type="checkbox" name="developer_properti_value10[]" value="Kualitas"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="button-group">
                        <a href="/form" class="btn-next">Kembali</a>
                        <button class="btn-next">Selanjutnya</button>
                    </div>
                </div>
            </form>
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