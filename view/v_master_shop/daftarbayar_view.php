<!-- Daftar Pembayaran Start -->
<div class="container-fluid pt-2 pb-5">

    <!-- Judul dan Breadcrumb -->
    <div class="container-fluid px-xl-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="font-weight-bold mb-0">
                DAFTAR PEMBAYARAN
            </h2>

            <!-- Breadcrumb -->
            <div style="background-color: #f1f1f1;
                        padding: 8px 14px;
                        font-size: 13px;
                        line-height: 1.5;
                        white-space: nowrap;
                        display: inline-block;">

                <a href="<?= base_url() ?>"
                   style="color: #379b8b;
                          font-size: 13px;
                          text-decoration: none;">
                    Home
                </a>

                <span style="color: #999; font-size: 13px;">
                    /
                </span>

                <span style="color: #777; font-size: 13px;">
                    Daftar Pembayaran
                </span>

            </div>
        </div>

        <!-- Riwayat Penyewaan -->
        <div class="bg-light px-0 py-2 mb-3">
            <h5 class="mb-0">
                Riwayat Penyewaan
            </h5>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>No.</th>
                        <th>Kode Sewa</th>
                        <th>Tanggal Sewa</th>
                        <th>Waktu Pengambilan</th>
                        <th>Mobil yang Disewa</th>
                        <th>Status Sewa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($dtsewa)) : ?>
                        <?php $no = 1; ?>

                        <?php foreach ($dtsewa as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($row['kode_sewa']) ?>
                                </td>

                                <td>
                                    <strong>Mulai:</strong><br>
                                    <?= date('d M Y', strtotime($row['tgl_mulai'])) ?>

                                    <br><br>

                                    <strong>Selesai:</strong><br>
                                    <?= date('d M Y', strtotime($row['tgl_selesai'])) ?>
                                </td>

                                <td>
                                    <?= !empty($row['wkt_ambil'])
                                        ? date('d M Y H:i', strtotime($row['wkt_ambil']))
                                        : '-' ?>
                                </td>

                                <td>
                                    <?php
                                    if (!empty($row['nm_mobil'])) {
                                        $daftarmobil = explode('||', $row['nm_mobil']);

                                        foreach ($daftarmobil as $mobil) {
                                            echo htmlspecialchars($mobil) . '<br>';
                                        }
                                    } else {
                                        echo '-';
                                    }
                                    ?>
                                </td>

                                <td>
                                    <?php if ($row['status_sewa'] == 'Keranjang') : ?>

                                        <span class="badge badge-secondary">
                                            <?= htmlspecialchars($row['status_sewa']) ?>
                                        </span>

                                    <?php elseif ($row['status_sewa'] == 'Verifikasi'
                                        || $row['status_sewa'] == 'Diajukan') : ?>

                                        <span class="badge badge-success">
                                            <?= htmlspecialchars($row['status_sewa']) ?>
                                        </span>

                                    <?php elseif ($row['status_sewa'] == 'DP') : ?>

                                        <span class="badge badge-info">
                                            <?= htmlspecialchars($row['status_sewa']) ?>
                                        </span>

                                    <?php elseif ($row['status_sewa'] == 'Lunas') : ?>

                                        <span class="badge badge-success">
                                            <?= htmlspecialchars($row['status_sewa']) ?>
                                        </span>

                                    <?php else : ?>

                                        <span class="badge badge-warning">
                                            <?= htmlspecialchars($row['status_sewa']) ?>
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($row['status_sewa'] == 'Keranjang') : ?>

                                        <button type="button"
                                                class="btn btn-secondary btn-sm"
                                                disabled>
                                            <i class="fas fa-money-bill"></i>
                                            Pembayaran
                                        </button>

                                    <?php elseif ($row['status_sewa'] == 'Verifikasi'
                                        || $row['status_sewa'] == 'Diajukan') : ?>

                                        <?php if (!empty($row['mobil_tidak_tersedia'])) : ?>

                                            <button type="button"
                                                    class="btn btn-secondary btn-sm"
                                                    disabled>
                                                <i class="fas fa-money-bill"></i>
                                                Pembayaran
                                            </button>

                                            <br>

                                            <small class="text-danger d-block mt-1">
                                                Mobil sudah disewa
                                            </small>

                                        <?php else : ?>

                                            <a href="<?= base_url('Bayar_C/pembayaran/' . $row['kode_sewa']) ?>"
                                               class="btn btn-success btn-sm">
                                                <i class="fas fa-money-bill"></i>
                                                Pembayaran
                                            </a>

                                        <?php endif; ?>

                                    <?php elseif ($row['status_sewa'] == 'DP') : ?>

                                        <button type="button"
                                                class="btn btn-secondary btn-sm"
                                                disabled>
                                            <i class="fas fa-money-bill"></i>
                                            Pembayaran
                                        </button>

                                        <br>

                                        <a href="<?= base_url('Bayar_C/pelunasan/' . $row['kode_sewa']) ?>"
                                           class="btn btn-danger btn-sm mt-1">
                                            <i class="fas fa-money-bill"></i>
                                            Pelunasan
                                        </a>

                                    <?php elseif ($row['status_sewa'] == 'Lunas') : ?>

                                        <button type="button"
                                                class="btn btn-secondary btn-sm"
                                                disabled>
                                            <i class="fas fa-money-bill"></i>
                                            Pembayaran
                                        </button>

                                        <br>

                                        <button type="button"
                                                class="btn btn-secondary btn-sm mt-1"
                                                disabled>
                                            <i class="fas fa-money-bill"></i>
                                            Pelunasan
                                        </button>

                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else : ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data penyewaan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
<!-- Daftar Pembayaran End -->