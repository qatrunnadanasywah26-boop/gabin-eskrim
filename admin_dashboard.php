<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['hapus_order'])) {
    $id_order = intval($_GET['hapus_order']);
    $q_foto = mysqli_query($koneksi, "SELECT bukti_pembayaran FROM orders WHERE id = '$id_order'");
    $d_foto = mysqli_fetch_assoc($q_foto);
    if ($d_foto && !empty($d_foto['bukti_pembayaran']) && file_exists('uploads/' . $d_foto['bukti_pembayaran'])) {
        unlink('uploads/' . $d_foto['bukti_pembayaran']);
    }

    mysqli_query($koneksi, "DELETE FROM orders WHERE id = '$id_order'");
    header("Location: admin_dashboard.php");
    exit;
}

$q_orders = mysqli_query($koneksi, "SELECT COUNT(*) as total_order, SUM(total_harga) as total_omset FROM orders");
$d_orders = mysqli_fetch_assoc($q_orders);

$q_products = mysqli_query($koneksi, "SELECT COUNT(*) as total_produk FROM products");
$d_products = mysqli_fetch_assoc($q_products);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Gabin Es Krim</title>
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

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            text-align: center;
            border-bottom: 4px solid #ff5252;
        }
        .stat-card p { margin: 0; color: #636e72; font-size: 0.9rem; }
        .stat-card h3 { font-size: 1.85rem; color: #ff5252; margin: 6px 0 0 0; }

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
            min-width: 780px;
            border-collapse: collapse;
        }

        .badge { padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 0.8rem; text-transform: uppercase; display: inline-block; }
        .badge-dana { background: #0080ff; color: white; }
        .badge-gopay { background: #00a5cf; color: white; }
        .badge-qris { background: #d81b60; color: white; }
        .badge-cod { background: #2ed573; color: white; }
        .bukti-img { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; cursor: pointer; transition: 0.3s; }
        .bukti-img:hover { transform: scale(2.2); }
        .btn-bill-admin { display: inline-block; background: #0984e3; color: white; padding: 5px 10px; border-radius: 5px; font-size: 0.85rem; text-decoration: none; font-weight: bold; margin-bottom: 6px; }
        .btn-bill-admin:hover { background: #74b9ff; }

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
            main > h2 { font-size: 1.2rem; }
            .stat-grid { grid-template-columns: 1fr; gap: 12px; margin-bottom: 20px; }
            .stat-card { padding: 15px; }
            .stat-card h3 { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

    <div class="admin-nav">
        <h2>halaman admin binice</h2>

        <button type="button" class="kebab-btn" id="kebabBtn" aria-label="Menu Admin" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="admin-nav-links" id="adminNavLinks">
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_produk.php">Kelola Produk</a>
            <a href="home.php" target="_blank">Lihat Website ↗</a>
            <a href="logout.php" style="background: #ff5252; padding: 6px 12px; border-radius: 6px; text-align: center;">Logout</a>
        </div>
    </div>

    <main style="padding: 20px 5%;">
        <h2>Dashboard Ringkasan</h2>
        <br>

        <div class="stat-grid">
            <div class="stat-card">
                <p>Total Pesanan Masuk</p>
                <h3><?= number_format($d_orders['total_order'] ?? 0) ?></h3>
            </div>
            <div class="stat-card">
                <p>Total Pendapatan (Omset)</p>
                <h3>Rp <?= number_format($d_orders['total_omset'] ?? 0, 0, ',', '.') ?></h3>
            </div>
            <div class="stat-card">
                <p>Total Variasi Produk</p>
                <h3><?= number_format($d_products['total_produk'] ?? 0) ?></h3>
            </div>
        </div>

        <h2>Daftar Pesanan Masuk</h2>
        <br>
        <!-- Pembungkus agar tabel rapi di HP -->
        <div class="table-responsive">
            <table>
                <thead>
                    <tr style="background: #f1f2f6; text-align: left;">
                        <th style="padding: 12px;">ID</th>
                        <th style="padding: 12px;">Tanggal</th>
                        <th style="padding: 12px;">Pelanggan</th>
                        <th style="padding: 12px;">WhatsApp</th>
                        <th style="padding: 12px;">Alamat</th>
                        <th style="padding: 12px;">Rincian</th>
                        <th style="padding: 12px;">Metode & Bukti</th>
                        <th style="padding: 12px;">Total</th>
                        <th style="padding: 12px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $orders = mysqli_query($koneksi, "SELECT * FROM orders ORDER BY id DESC");
                    if (mysqli_num_rows($orders) == 0):
                    ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 20px;">Belum ada pesanan masuk.</td>
                    </tr>
                    <?php else: ?>
                        <?php while ($o = mysqli_fetch_assoc($orders)): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">#<?= $o['id'] ?></td>
                            <td style="padding: 12px;"><small><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></small></td>
                            <td style="padding: 12px;"><strong><?= htmlspecialchars($o['nama_pelanggan']) ?></strong></td>
                            <td style="padding: 12px;"><a href="https://wa.me/<?= $o['whatsapp'] ?>" target="_blank" style="color:#00b894; font-weight:bold;"><?= htmlspecialchars($o['whatsapp']) ?></a></td>
                            <td style="padding: 12px;"><small><?= htmlspecialchars($o['alamat']) ?></small></td>
                            <td style="padding: 12px;"><pre style="font-family: inherit; font-size: 0.85rem; margin: 0;"><?= htmlspecialchars($o['rincian_pesanan']) ?></pre></td>
                            <td style="padding: 12px;">
                                <?php
                                $m = strtolower($o['metode_pembayaran']);
                                $badgeClass = $m == 'dana' ? 'badge-dana' : ($m == 'gopay' ? 'badge-gopay' : ($m == 'qris' ? 'badge-qris' : 'badge-cod'));
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($o['metode_pembayaran']) ?></span>
                                <?php if(!empty($o['bukti_pembayaran'])): ?>
                                    <br><br>
                                    <a href="uploads/<?= $o['bukti_pembayaran'] ?>" target="_blank" title="Klik untuk memperbesar">
                                        <img src="uploads/<?= $o['bukti_pembayaran'] ?>" class="bukti-img" alt="Bukti Transfer">
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px; font-weight: bold; color: #ff5252;">Rp <?= number_format($o['total_harga'], 0, ',', '.') ?></td>
                            <td style="padding: 12px;">
                                <!-- Tombol Lihat Bill -->
                                <a href="bill.php?id=<?= $o['id'] ?>" target="_blank" class="btn-bill-admin">📄 Lihat Bill</a><br>
                                <a href="admin_dashboard.php?hapus_order=<?= $o['id'] ?>" onclick="return confirm('Yakin ingin menghapus pesanan ini?')" style="color: red; font-weight: bold; text-decoration: none; font-size: 0.9rem;">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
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