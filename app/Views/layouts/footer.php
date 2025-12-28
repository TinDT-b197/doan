<?php
$db = Database::getInstance();
$footerCategories = $db->fetchAll($db->query("SELECT * FROM danhmuc_info ORDER BY id ASC"));
?>
<footer id="footer">
    <!-- top footer -->
    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-xs-6">
                    <div class="footer">
                        <h3 class="footer-title"><?php echo t('about_us'); ?></h3>
                        <p>UY TÍN TẠO NIỀM TIN</p>
                        <ul class="footer-links">
                            <li><a href="#"><i class="fa fa-map-marker"></i> ĐÀ NẴNG</a></li>
                            <li><a href="#"><i class="fa fa-phone"></i> 0364200565</a></li>
                            <li><a href="#"><i class="fa fa-envelope-o"></i> electro@gmail.com</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-3 col-xs-6">
                    <div class="footer">
                        <h3 class="footer-title"><?php echo t('categories'); ?></h3>
                        <ul class="footer-links">
                            <?php foreach($footerCategories as $cat): ?>
                            <li>
                                <a href="<?php echo url('product?category_id=' . $cat['id']); ?>">
                                    <?php
                                        $lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'vi';
                                        echo ($lang == 'en' && !empty($cat['tendanhmuc_en'])) ? $cat['tendanhmuc_en'] : $cat['tendanhmuc'];
                                    ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="clearfix visible-xs"></div>

                <div class="col-md-3 col-xs-6">
                    <div class="footer">
                        <h3 class="footer-title"><?php echo t('information'); ?></h3>
                        <ul class="footer-links">
                            <li><a href="<?php echo url('page/about'); ?>"><?php echo t('about_us'); ?></a></li>
                            <li><a href="<?php echo url('page/privacy'); ?>"><?php echo t('privacy_policy'); ?></a></li>
                            <li><a href="<?php echo url('page/warranty'); ?>"><?php echo t('warranty_policy'); ?></a></li>
                            <li><a href="<?php echo url('page/shipping'); ?>"><?php echo t('shipping_policy'); ?></a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-3 col-xs-6">
                    <div class="footer">
                        <h3 class="footer-title"><?php echo t('services'); ?></h3>
                        <ul class="footer-links">
                            <li><a href="<?php echo url('user/profile'); ?>"><?php echo t('account'); ?></a></li>
                            <li><a href="<?php echo url('cart'); ?>"><?php echo t('view_cart'); ?></a></li>
                            <li><a href="<?php echo url('wishlist'); ?>"><?php echo t('wishlist'); ?></a></li>
                            <li><a href="https://zalo.me/0364200565"><?php echo t('help'); ?></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /top footer -->

    <!-- bottom footer -->
    <div id="bottom-footer" class="section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <span class="copyright">
                        Copyright &copy; <?php echo date('Y'); ?> All rights reserved | Electro
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- /bottom footer -->
</footer>

<!-- jQuery Plugins -->
<script src="<?php echo url('public/js/jquery.min.js'); ?>"></script>
<script src="<?php echo url('public/js/bootstrap.min.js'); ?>"></script>
<script src="<?php echo url('public/js/slick.min.js'); ?>"></script>
<script src="<?php echo url('public/js/nouislider.min.js'); ?>"></script>
<script src="<?php echo url('public/js/jquery.zoom.min.js'); ?>"></script>
<script src="<?php echo url('public/js/main.js'); ?>"></script>


<!-- Zalo Fixed Button -->
<style>
.zalo-float-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
}
.zalo-float-btn a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    background: #0068ff;
    border-radius: 50%;
    box-shadow: 0 4px 15px rgba(0, 104, 255, 0.4);
    transition: all 0.3s ease;
}
.zalo-float-btn a:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(0, 104, 255, 0.6);
}
.zalo-float-btn img {
    width: 35px;
    height: 35px;
}
.zalo-float-btn .tooltip-text {
    position: absolute;
    right: 70px;
    top: 50%;
    transform: translateY(-50%);
    background: #fff;
    padding: 8px 15px;
    border-radius: 5px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    white-space: nowrap;
    font-size: 14px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}
.zalo-float-btn:hover .tooltip-text {
    opacity: 1;
    visibility: visible;
}
</style>
<div class="zalo-float-btn">
    <span class="tooltip-text">Chat với chúng tôi</span>
    <a href="https://zalo.me/0364200565" target="_blank" title="Chat Zalo">
        <img src="https://page.widget.zalo.me/static/images/2.0/Logo.svg" alt="Zalo">
    </a>
</div>

</body>
</html>
