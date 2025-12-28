<?php include VIEW_PATH . 'layouts/header.php'; ?>
<?php include VIEW_PATH . 'layouts/topheader.php'; ?>
<?php include VIEW_PATH . 'layouts/navigation.php'; ?>

<style>
.success-section { padding: 80px 0; text-align: center; }
.success-icon { font-size: 100px; color: #28a745; margin-bottom: 30px; }
.success-section h2 { color: #28a745; margin-bottom: 20px; }
.order-info { background: #f5f5f5; padding: 30px; border-radius: 10px; max-width: 500px; margin: 30px auto; }
</style>

<!-- SECTION -->
<div class="section success-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <i class="fa fa-check-circle success-icon"></i>
                <h2><?php echo t('order_success'); ?>!</h2>
                <p>Cảm ơn bạn đã đặt hàng. Đơn hàng của bạn đang được xử lý.</p>
                
                <?php if(isset($order)): ?>
                <div class="order-info">
                    <h4>Thông tin đơn hàng</h4>
                    <p><strong>Mã đơn hàng:</strong> #<?php echo $order['id']; ?></p>
                    <p><strong>Tổng tiền:</strong> <?php echo currency_format($order['total']); ?></p>
                    <p><strong>Phương thức thanh toán:</strong> 
                        <?php echo ($order['payment_method'] == 'cod') ? t('pay_on_delivery') : t('bank_transfer'); ?>
                    </p>
                </div>
                <?php endif; ?>
                
                <a href="<?php echo url(''); ?>" class="primary-btn">
                    <i class="fa fa-home"></i> <?php echo t('back_to_home'); ?>
                </a>
                <a href="<?php echo url('product'); ?>" class="primary-btn" style="margin-left: 10px;">
                    <?php echo t('continue_shopping'); ?>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- /SECTION -->

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
