<?php

/**
 * Modals for Image Popups (Tab 7 & Others)
 * Included in page-tabs.php
 */
?>
<?php $upload_dir = wp_get_upload_dir(); ?>
<!-- Modal 4.1: Copa Benvinguda Decoració -->
<div class="modal fade photoRes" id="modal-4-1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto: Copa Benvinguda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="<?php echo esc_url($upload_dir['baseurl'] . '/2025/12/FOTO-4.1.png'); ?>" class="img-fluid rounded" alt="Foto 4.1">
            </div>
        </div>
    </div>
</div>

<!-- Modal 4.2: Cerimònia Decoració -->
<div class="modal fade photoRes" id="modal-4-2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto: Cerimònia</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="<?php echo esc_url($upload_dir['baseurl'] . '/2025/12/foto_4.2-scaled.jpg'); ?>" class="img-fluid rounded" alt="Foto 4.2">
            </div>
        </div>
    </div>
</div>

<!-- Modal 7.5:  -->
<div class="modal fade photoRes" id="modal-7-5" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto: Toppers Pastís</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="<?php echo esc_url($upload_dir['baseurl'] . '/2026/02/FOTO-7.5.png'); ?>" class="img-fluid rounded" alt="Foto 7.5">
            </div>
        </div>
    </div>
</div>

<!-- Modal 7.6: Toppers Pastis -->
<div class="modal fade photoRes" id="modal-7-6" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto: Minuta Torre Sever</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-0">
                <div id="carouselModal76" class="carousel slide carousel-dark" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselModal76" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselModal76" data-bs-slide-to="1" aria-label="Slide 2"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="<?php echo esc_url($upload_dir['baseurl'] . '/2026/02/FOTO-7.6.png'); ?>" class="d-block w-100" style="max-height: 85vh; object-fit: contain;" alt="Minuta Torre Sever 1">
                        </div>
                        <div class="carousel-item">
                            <img src="<?php echo esc_url($upload_dir['baseurl'] . '/2026/02/FOTO-7.6.1.png'); ?>" class="d-block w-100" style="max-height: 85vh; object-fit: contain;" alt="Minuta Torre Sever 2">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselModal76" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselModal76" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Següent</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 7.7: Indicadors Daurats -->
<div class="modal fade photoRes" id="modal-7-7" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto: Indicadors Daurats</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="<?php echo esc_url($upload_dir['baseurl'] . '/2026/02/FOTO-7.7.png'); ?>" class="img-fluid rounded" alt="Foto 7.7 Indicadors">
            </div>
        </div>
    </div>
</div>

<!-- Modal 7.8: Toppers Pastis -->
<div class="modal fade photoRes" id="modal-7-8" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto 7.8: Toppers Pastís</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="<?php echo esc_url($upload_dir['baseurl'] . '/2026/02/FOTO-7.8.png'); ?>" class="img-fluid rounded" alt="Foto 7.8 Toppers">
            </div>
        </div>
    </div>
</div>
