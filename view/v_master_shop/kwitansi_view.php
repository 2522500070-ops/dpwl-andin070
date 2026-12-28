<?php
$kwitansi = $dtkwitansi[0];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran - Rental Mobil</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
            color: #343a40;
        }

        .kwitansi {
            background-color: #ffffff;
            max-width: 700px;
            margin: 0 auto;
            padding: 20px 12px;
        }

        .judul {
            text-align: center;
            border-bottom: 1px solid #007bff;
            padding-bottom: 18px;
            margin-bottom: 15px;
        }

        .judul h3 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }

        .judul p {
            margin: 7px 0 0;
            font-size: 10px;
            color: #6c757d;
        }

        .subjudul {
            color: #007bff;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .informasi {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .informasi td {
            padding: 7px 4px;
            font-size: 13px;
        }

        .informasi td:first-child {
            width: 180px;
            font-weight: bold;
        }

        .informasi td:nth-child(2) {
            width: 15px;
        }

        .nominal {
            color: #007bff;
            font-weight: bold;
        }

        .mobil {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .mobil th,
        .mobil td {
            border: 1px solid #dee2e6;
            padding: 7px;
            font-size: 12px;
        }

        .mobil th {
            background-color: #f8f9fa;
            text-align: center;
        }

        .mobil td:first-child {
            text-align: center;
        }

        .penutup {
            border-top: 1px solid #dee2e6;
            margin-top: 15px;
            padding-top: 15px;
            text-align: center;
            font-size: 11px;
            color: #6c757d;
        }

        .penutup h4 {
            color: #343a40;
            font-size: 13px;
            margin-top: 10px;
        }

        .aksi {
            text-align: center;
            margin-top: 15px;
        }

        .btn {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 3px;
            text-decoration: none;
            color: #ffffff;
            font-size: 12px;
            border: none;
            cursor: pointer;
        }

        .btn-cetak {
            background-color: #007bff;
        }

        .btn-kembali {
            background-color: #6c757d;
        }

        @media print {
            body {
                background-color: #ffffff;
                padding: 0;
            }

            .kwitansi {
                max-width: 100%;
                padding: 15px;
            }

            .aksi {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="kwitansi">

        <!-- Judul Kwitansi -->
        <div class="judul">
            <h3>RENTAL MOBIL</h3>
            <p>BUKTI PEMBAYARAN</p>
        </div>

        <!-- Informasi Pembayaran -->
        <div class="subjudul">
            INFORMASI PEMBAYARAN
        </div>

        <table class="informasi">
            <tr>
                <td>Kode Pembayaran</td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($kwitansi['kode_bayar']) ?>
                </td>
            </tr>

            <tr>
                <td>Kode Sewa</td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($kwitansi['kode_sewa']) ?>
                </td>
            </tr>

            <tr>
                <td>Nama Penyewa</td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($kwitansi['nm_lngkp']) ?>
                </td>
            </tr>

            <tr>
                <td>Jenis Pembayaran</td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($kwitansi['jns_byr']) ?>
                </td>
            </tr>

            <tr>
                <td>Metode Pembayaran</td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($kwitansi['mtode_byr']) ?>
                </td>
            </tr>

            <tr>
                <td>Nominal</td>
                <td>:</td>
                <td class="nominal">
                    Rp <?= number_format($kwitansi['nominal'], 0, ',', '.') ?>
                </td>
            </tr>

            <tr>
                <td>Tanggal Pembayaran</td>
                <td>:</td>
                <td>
                    <?= date('d-m-Y H:i', strtotime($kwitansi['tgl_wkt_byr'])) ?>
                </td>
            </tr>
        </table>

        <!-- Mobil yang Disewa -->
        <div class="subjudul">
            MOBIL YANG DISEWA
        </div>

        <table class="mobil">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Plat</th>
                    <th>Nama Mobil</th>
                    <th>Jenis Transmisi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($dtkwitansi as $m) : ?>
                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($m['no_plat']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($m['nm_mobil']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($m['transmisi']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Penutup -->
        <div class="penutup">
            Terima kasih telah menggunakan layanan kami.

            <h4>RENTAL MOBIL</h4>
        </div>

        <!-- Tombol Aksi -->
        <div class="aksi">
            <button type="button" class="btn btn-cetak" onclick="window.print()">
                <i class="fas fa-print"></i>
                Cetak Bukti Pembayaran
            </button>

            <a href="<?= base_url('Sewa_C/data_bayar') ?>"
                class="btn btn-kembali">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>

    </div>

</body>
</html>
