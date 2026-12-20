<!-- Slider Start -->
<div id="header-carousel" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner">

        <?php if (!empty($dtslider)) : ?>

            <div class="carousel-item active" style="height: 410px;">
                <img class="img-fluid" src="<?= base_url('img/' . $dtslider[0]['ft_depan']) ?>" alt="Image">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width: 700px;">
                        <h4 class="text-light text-uppercase font-weight-medium mb-3"><?= $dtslider[0]['jns_mobil'] ?></h4>
                        <h3 class="display-4 text-white font-weight-semi-bold mb-4"><?= $dtslider[0]['nm_mobil'] ?></h3>
                        <a href="#daftarmobil" class="btn btn-light py-2 px-3">Shop Now</a>
                    </div>
                </div>
            </div>

            <?php foreach ($dtslider as $i => $m) : ?>

                <?php if ($i > 0) : ?>

                    <div class="carousel-item" style="height: 410px;">
                        <img class="img-fluid" src="<?= base_url('img/' . $m['ft_depan']) ?>" alt="Image">
                        <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                            <div class="p-3" style="max-width: 700px;">
                                <h4 class="text-light text-uppercase font-weight-medium mb-3"><?= $m['jns_mobil'] ?></h4>
                                <h3 class="display-4 text-white font-weight-semi-bold mb-4"><?= $m['nm_mobil'] ?></h3>
                                <a href="#daftarmobil" class="btn btn-light py-2 px-3">Shop Now</a>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

        <?php else : ?>

            <div class="carousel-item active" style="height: 410px;">
                <div class="d-flex align-items-center justify-content-center h-100 bg-secondary">
                    <div class="text-center text-white">
                        <h3 class="display-4 font-weight-semi-bold">
                            Selamat Datang
                        </h3>
                        <p>Rental Mobil</p>
                    </div>
                </div>
            </div>

        <?php endif; ?>

    </div>

    <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
        <div class="btn btn-dark" style="width: 45px; height: 45px;">
            <span class="carousel-control-prev-icon mb-n2"></span>
        </div>
    </a>

    <a class="carousel-control-next" href="#header-carousel" data-slide="next">
        <div class="btn btn-dark" style="width: 45px; height: 45px;">
            <span class="carousel-control-next-icon mb-n2"></span>
        </div>
    </a>
</div>

<!-- Slider End -->
