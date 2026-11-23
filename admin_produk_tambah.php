<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga     = intval($_POST['harga']);
    $stok      = intval($_POST['stok']); // Menangkap input stok dari admin
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $ukuran    = mysqli_real_escape_string($koneksi, $_POST['ukuran']);
    
    $nama_gambar = "";

    // Logika penanganan file upload dari komputer ke folder img/
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $ekstensi_boleh = ['jpg', 'jpeg', 'png', 'webp'];
        $nama_file_asli = $_FILES['gambar']['name'];
        $ukuran_file    = $_FILES['gambar']['size'];
        $tmp_file       = $_FILES['gambar']['tmp_name'];
        $ekstensi       = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

        if (in_array($ekstensi, $ekstensi_boleh)) {
            if ($ukuran_file <= 2 * 1024 * 1024) { // Maksimal 2MB
                $nama_gambar = time() . '_' . rand(100, 999) . '.' . $ekstensi;
                
                // Pastikan folder img/ sudah ada
                if (!is_dir('img')) {
                    mkdir('img', 0777, true);
                }
                
                move_uploaded_file($tmp_file, 'img/' . $nama_gambar);
            }
        }
    }

    // Menyimpan data produk beserta stok ke database
    $query = "INSERT INTO products (nama, harga, stok, gambar, deskripsi, ukuran) VALUES ('$nama', '$harga', '$stok', '$nama_gambar', '$deskripsi', '$ukuran')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: admin_produk.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * { box-sizing: border-box; }
        body { background: #f4f6f9; margin: 0; overflow-x: hidden; }

        .admin-nav {
            background: #2d3436;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            position: relative;
            z-index: 100;
            box-shadow: 0 3px 12px rgba(0,0,0,0.12);
        }
        .admin-nav h2 {
            margin: 0;
            font-size: 1.25rem;
            color: #fff;
        }
        .admin-nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }
        .admin-nav-links a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.92rem;
            transition: opacity 0.2s;
        }
        .admin-nav-links a:hover {
            opacity: 0.8;
        }

        /* Tombol Titik Tiga (⋮) di Samping Kanan untuk HP */
        .kebab-btn {
            display: none;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 10px;
            cursor: pointer;
            padding: 0;
        }
        .kebab-btn span {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #ffffff;
            display: block;
        }

        main {
            max-width: 600px;
            margin: 30px auto;
            padding: 0 20px 36px 20px;
        }
        main > h2 {
            margin: 0;
        }
        .form-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #593539; font-size: 0.92rem; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.95rem;
            background: #fff;
            color: #2d3436;
        }

        @media (max-width: 768px) {
            .admin-nav { padding: 12px 4%; }
            .admin-nav h2 { font-size: 1.05rem; }
            .kebab-btn { display: flex; }

            .admin-nav-links {
                display: none;
                position: absolute;
                top: calc(100% + 6px);
                right: 4%;
                width: 210px;
                background: #2d3436;
                border: 1px solid rgba(255, 255, 255, 0.16);
                border-radius: 12px;
                padding: 10px;
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
                z-index: 200;
            }
            .admin-nav-links.active {
                display: flex;
            }
            .admin-nav-links a {
                padding: 9px 12px;
                border-radius: 8px;
                background: rgba(255, 255, 255, 0.06);
                font-size: 0.88rem;
            }
            .admin-nav-links a:hover {
                background: rgba(255, 255, 255, 0.14);
                opacity: 1;
            }

            main { margin: 16px auto 32px auto; padding: 0 4%; }
            main > h2 { font-size: 1.2rem; }
            .form-card { padding: 18px 16px; border-radius: 10px; }
        }
    </style>
</head>
<body>

    <div class="admin-nav">
        <h2>halaman admin BinIce</h2>

        <button type="button" class="kebab-btn" id="kebabBtn" aria-label="Menu Admin" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="admin-nav-links" id="adminNavLinks">
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_produk.php">Kelola Produk</a>
        </div>
    </div>

    <main>
        <h2>Tambah Produk Baru</h2>
        <br>
        <div class="form-card">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama" required placeholder="Contoh: Gabin Es Krim Durian">
                </div>

                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" required placeholder="Contoh: 6000">
                </div>

                <!-- Input Stok Produk yang Ditambahkan -->
                <div class="form-group">
                    <label>Stok Produk</label>
                    <input type="number" name="stok" required placeholder="Contoh: 20" min="0">
                </div>

                <div class="form-group">
                    <label>Pilih Ukuran / Baris Katalog</label>
                    <select name="ukuran" required>
                        <option value="large">Large (Masuk Baris Atas)</option>
                        <option value="medium">Medium (Masuk Baris Bawah)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Upload Foto Produk (Dari Komputer)</label>
                    <input type="file" name="gambar" accept="image/*" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="3" required placeholder="Penjelasan singkat produk..."></textarea>
                </div>

                <button type="submit" class="btn" style="background: #00b894; color: white; padding: 11px; border: none; border-radius: 8px; font-weight: bold; width: 100%; cursor: pointer;">Simpan Produk</button>
                <a href="admin_produk.php" class="btn" style="background: #636e72; color: white; padding: 11px; text-decoration: none; border-radius: 8px; text-align: center; margin-top: 10px; display: block;">Batal</a>
            </form>
        </div>
    </main>

    <script>
        const kebabBtn = document.getElementById('kebabBtn');
        const adminNavLinks = document.getElementById('adminNavLinks');

        if (kebabBtn && adminNavLinks) {
            kebabBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isOpen = adminNavLinks.classList.toggle('active');
                kebabBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function(e) {
                if (!adminNavLinks.contains(e.target) && !kebabBtn.contains(e.target)) {
                    adminNavLinks.classList.remove('active');
                    kebabBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }
    </script>

</body>
</html>