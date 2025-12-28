<?php $pageTitle = '404 - ' . t('page_not_found'); ?>
<?php include VIEW_PATH . 'layouts/header.php'; ?>

<!-- 404 SECTION -->
<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h1 style="font-size: 120px; color: #D10024;">404</h1>
                <h2><?php echo t('page_not_found'); ?></h2>
                <p>Trang bạn tìm kiếm không tồn tại hoặc đã bị xóa.</p>
                <a href="<?php echo url(); ?>" class="primary-btn" style="margin-top: 30px;">
                    <i class="fa fa-home"></i> <?php echo t('home'); ?>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
