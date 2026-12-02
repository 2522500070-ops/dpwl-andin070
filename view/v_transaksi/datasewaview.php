<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">DATA SEWA</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Data Sewa</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">

                    <h5 class="mb-3">Daftar Transaksi Sewa</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Kode Sewa</th>
                                    <th>Tanggal Sewa</th>
                                    <th>Waktu Pengambilan</th>
                                    <th>Data Penyewa</th>
                                    <th>Mobil yang Disewa</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                            <?php if (!empty($dtsewa)) : ?>
                                <?php $no = 1; ?>
                                <?php foreach ($dtsewa as $s) : ?>
                                    <tr>
                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= htmlspecialchars($s['kode_sewa']) ?>
                                        </td>

                                        <td style="min-width:150px;">
                                            <b>Mulai:</b>
                                            <br>
                                            <?= date('d M Y', strtotime($s['tgl_mulai'])) ?>

                                            <br><br>

                                            <b>Selesai:</b>
                                            <br>
                                            <?= date('d M Y', strtotime($s['tgl_selesai'])) ?>
                                        </td>

                                        <td>
                                            <?= date('d M Y H:i', strtotime($s['wkt_ambil'])) ?>
                                        </td>

                                        <td style="min-width:150px;">
                                            <?= htmlspecialchars($s['nm_lngkp070']) ?>
                                            <br>
                                            <?= htmlspecialchars($s['no_hp070'] ?? '-') ?>
                                        </td>

                                        <td style="min-width:180px;">
                                            <?= htmlspecialchars($s['mobil_disewa']) ?>
                                        </td>

                                        <td>
                                            <?php if ($s['status_sewa'] == 'Diajukan') : ?>
                                                <span class="badge badge-warning">
                                                    Diajukan
                                                </span>
                                            <?php elseif ($s['status_sewa'] == 'Verifikasi') : ?>
                                                <span class="badge badge-success">
                                                    Verifikasi
                                                </span>
                                            <?php else : ?>
                                                <span class="badge badge-secondary">
                                                    <?= htmlspecialchars($s['status_sewa']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td style="min-width:130px;">

                                            <?php if ($s['status_sewa'] == 'Diajukan') : ?>

                                                <form
                                                    action="<?= base_url('?url=Transaksi_C/verifikasi') ?>"
                                                    method="post"
                                                    style="display:inline;"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin memverifikasi transaksi ini?');">

                                                    <input
                                                        type="hidden"
                                                        name="kode_sewa"
                                                        value="<?= htmlspecialchars($s['kode_sewa'], ENT_QUOTES) ?>">

                                                    <button
                                                        type="submit"
                                                        class="btn btn-success btn-sm mb-1">
                                                        <i class="fas fa-check"></i> Verifikasi
                                                    </button>
                                                </form>

                                            <?php elseif ($s['status_sewa'] == 'Verifikasi') : ?>

                                                <form
                                                    action="<?= base_url('?url=Transaksi_C/batalverifikasi') ?>"
                                                    method="post"
                                                    style="display:inline;"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin membatalkan verifikasi transaksi ini?');">

                                                    <input
                                                        type="hidden"
                                                        name="kode_sewa"
                                                        value="<?= htmlspecialchars($s['kode_sewa'], ENT_QUOTES) ?>">

                                                    <button
                                                        type="submit"
                                                        class="btn btn-danger btn-sm mb-1">
                                                        <i class="fas fa-times"></i> Batal Verifikasi
                                                    </button>
                                                </form>

                                            <?php else : ?>

                                                <span class="text-muted">-</span>

                                            <?php endif; ?>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else : ?>
                                <tr>
                                    <td colspan="8" class="text-center">
                                        Data sewa belum tersedia.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<aside class="control-sidebar control-sidebar-dark">
    <div class="p-3">
        <h5>Title</h5>
        <p>Sidebar content</p>
    </div>
</aside>
