<?php
session_start();
include 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = mysqli_query($koneksi, "SELECT * FROM products WHERE id = '$id'");
$p = mysqli_fetch_assoc($query);

if (!$p) {
    header("Location: admin_produk.php");
    exit;
}

// Definisikan harga dari database (atau set default jika belum ada)
$harga_large_db = isset($p['harga']) ? intval($p['harga']) : 11000;
$harga_medium_db = 6000; // Harga medium tetap 6000 atau bisa disesuaikan

$stok_large_db = isset($p['stok_large']) ? intval($p['stok_large']) : 0;
$stok_medium_db = isset($p['stok_medium']) ? intval($p['stok_medium']) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga     = intval($_POST['harga']);
    $stok      = intval($_POST['stok']); 
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $ukuran    = mysqli_real_escape_string($koneksi, $_POST['ukuran']); 
    
    $nama_gambar = $p['gambar']; 

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $ekstensi_boleh = ['jpg', 'jpeg', 'png', 'webp'];
        $nama_file_asli = $_FILES['gambar']['name'];
        $ukuran_file    = $_FILES['gambar']['size'];
        $tmp_file       = $_FILES['gambar']['tmp_name'];
        $ekstensi       = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));

        if (in_array($ekstensi, $ekstensi_boleh)) {
            if ($ukuran_file <= (2 * 1024 * 1024)) {
                $nama_gambar = time() . '_' . rand(100, 999) . '.' . $ekstensi;
                
                if (!is_dir('img')) {
                    mkdir('img', 0777, true);
                }
                
                move_uploaded_file($tmp_file, 'img/' . $nama_gambar);
            }
        }
    }

    // Update data berdasarkan ukuran yang dipilih admin saat form dikirim
    if ($ukuran == 'medium') {
        $update = "UPDATE products SET nama='$nama', stok_medium='$stok', gambar='$nama_gambar', deskripsi='$deskripsi' WHERE id='$id'";
    } else {
        // Jika large, update harga dan stok large-nya
        $update = "UPDATE products SET nama='$nama', harga='$harga', stok_large='$stok', gambar='$nama_gambar', deskripsi='$deskripsi' WHERE id='$id'";
    }

    if (mysqli_query($koneksi, $update)) {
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
    <title>Edit Produk - Admin</title>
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
        <h2>Edit Produk #<?= $p['id'] ?></h2>
        <br>
        <div class="form-card">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($p['nama']) ?>" required>
                </div>

                <div class="form-group">
                    <label id="labelHarga">Harga (Rp)</label>
                    <input type="number" name="harga" id="inputHarga" value="<?= $harga_large_db ?>" required>
                </div>

                <div class="form-group">
                    <label>Pilih Ukuran yang Ingin Diatur</label>
                    <select name="ukuran" id="pilihUkuran" required onchange="ubahUkuranAdmin()">
                        <option value="large">Large</option>
                        <option value="medium">Medium</option>
                    </select>
                </div>

                <div class="form-group">
                    <label id="labelStok">Stok Produk</label>
                    <input type="number" name="stok" id="inputStok" value="<?= $stok_large_db ?>" required min="0">
                </div>

                <div class="form-group">
                    <label>Ganti Foto Produk (Opsional)</label>
                    <p style="font-size: 0.85rem; color: #666; margin-bottom: 5px;">Foto saat ini: <?= htmlspecialchars($p['gambar']) ?></p>
                    <input type="file" name="gambar" accept="image/*">
                </div>

                <div class="form-group">
                    <label>Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="3" required><?= htmlspecialchars($p['deskripsi']) ?></textarea>
                </div>

                <button type="submit" class="btn" style="background: #0984e3; color: white; padding: 11px; border: none; border-radius: 8px; font-weight: bold; width: 100%; cursor: pointer;">Update Produk</button>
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

        const hargaLarge = <?= $harga_large_db ?>;
        const hargaMedium = <?= $harga_medium_db ?>;
        
        const stokLarge = <?= $stok_large_db ?>;
        const stokMedium = <?= $stok_medium_db ?>;

        function ubahUkuranAdmin() {
            const pilihan = document.getElementById('pilihUkuran').value;
            const inputStok = document.getElementById('inputStok');
            const labelStok = document.getElementById('labelStok');
            const inputHarga = document.getElementById('inputHarga');
            const labelHarga = document.getElementById('labelHarga');

            if (pilihan === 'medium') {
                inputStok.value = stokMedium;
                labelStok.textContent = 'Stok Ukuran Medium';
                
                inputHarga.value = hargaMedium;
                inputHarga.readOnly = true; // Medium harganya fix, jadi gak perlu diubah-ubah di sini
                inputHarga.style.background = '#eee';
                labelHarga.textContent = 'Harga Ukuran Medium (Fix)';
            } else {
                inputStok.value = stokLarge;
                labelStok.textContent = 'Stok Ukuran Large';
                
                inputHarga.value = hargaLarge; // Pakai harga tersimpan dari database (misal udah diubah jadi 12000)
                inputHarga.readOnly = false; // Large boleh diedit harganya
                inputHarga.style.background = '#fff';
                labelHarga.textContent = 'Harga Ukuran Large (Rp)';
            }
        }
        ubahUkuranAdmin();
    </script>
</body>
</html>