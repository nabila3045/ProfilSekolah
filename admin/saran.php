<?php
include "../config/koneksi.php";

// ambil data kritik & saran
$query = mysqli_query($koneksi, "SELECT * FROM kritik_saran ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kritik & Saran</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }

        h1 {
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .back {
            text-decoration: none;
            color: #2563eb;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f9fafb;
            font-weight: bold;
        }

        tr:hover {
            background: #f3f4f6;
        }

        .btn-hapus {
            background: #dc2626;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn-hapus:hover {
            background: #b91c1c;
        }

        .empty {
            text-align: center;
            color: #6b7280;
            padding: 30px;
        }

        footer {
            margin-top: auto;
            background: #0f172a;
            color: #cbd5f5;
            text-align: center;
            padding: 15px 0;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="back">← Kembali ke Dashboard</a>

    <h1>Kritik & Saran</h1>

    <table>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Pesan</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php if(mysqli_num_rows($query) == 0): ?>
            <tr>
                <td colspan="5" class="empty">Belum ada kritik & saran</td>
            </tr>
        <?php else: ?>
            <?php while($row = mysqli_fetch_assoc($query)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= nl2br(htmlspecialchars($row['pesan'])) ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="hapus_saran.php?id=<?= $row['id'] ?>"
                           class="btn-hapus"
                           onclick="return confirm('Hapus kritik & saran ini?')">
                            Hapus
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>
</div>

<footer>
    © <?= date('Y'); ?> SMK 1 Trunojoyo Madura
</footer>

</body>
</html>
