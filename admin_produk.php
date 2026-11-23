<?php
session_start();
include 'koneksi.php';

if (isset($_GET['hapus_produk'])) {
    $id_produk = intval($_GET['hapus_produk']);
    mysqli_query($koneksi, "DELETE FROM products WHERE id = '$id_produk'");
    header("Location: admin_produk.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin Gabin Es Krim</title>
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
            padding: 20px 5% 36px 5%;
        }
        .page-header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .page-header-bar h2 {
            margin: 0;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .table-responsive table {
            width: 100%;
            min-width: 620px;
            border-collapse: collapse;
        }
        .table-responsive th,
        .table-responsive td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .table-responsive thead tr {
            background: #f1f2f6;
        }

        .img-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
        }
        .aksi-link-edit {
            color: #0984e3;
            font-weight: bold;
            margin-right: 10px;
            text-decoration: none;
        }
        .aksi-link-hapus {
            color: red;
            font-weight: bold;
            text-decoration: none;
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

            main { padding: 16px 4% 32px 4%; }
            .page-header-bar h2 { font-size: 1.2rem; }
            .page-header-bar .btn { width: 100%; text-align: center; }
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
            <a href="index.php" target="_blank" style="color: #ffda79;">Lihat Website ↗</a>
        </div>
    </div>

    <main>
        <div class="page-header-bar">
            <h2>Daftar Produk Gabin Es Krim</h2>
            <a href="admin_produk_tambah.php" class="btn" style="background: #00b894;">+ Tambah Produk Baru</a>
        </div>
        <br>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $products = mysqli_query($koneksi, "SELECT * FROM products ORDER BY id DESC");
                    while ($p = mysqli_fetch_assoc($products)):
                    ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($p['gambar']) ?>" class="img-thumb" alt="produk"></td>
                        <td><strong><?= htmlspecialchars($p['nama']) ?></strong></td>
                        <td><small><?= htmlspecialchars($p['deskripsi']) ?></small></td>
                        <td style="font-weight: bold; color: #ff5252;">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
                        <td>
                            <a href="admin_produk_edit.php?id=<?= $p['id'] ?>" class="aksi-link-edit">Edit</a>
                            <a href="admin_produk.php?hapus_produk=<?= $p['id'] ?>" onclick="return confirm('Yakin ingin menghapus produk ini?')" class="aksi-link-hapus">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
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