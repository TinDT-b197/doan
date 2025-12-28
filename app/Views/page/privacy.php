<?php $pageTitle = t('privacy_policy'); ?>
<?php include VIEW_PATH . 'layouts/header.php'; ?>
<?php include VIEW_PATH . 'layouts/topheader.php'; ?>
<?php include VIEW_PATH . 'layouts/navigation.php'; ?>
<link rel="stylesheet" href="<?php echo url('public/css/policy.css'); ?>">

<!-- BREADCRUMB -->
<div id="breadcrumb" class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <ul class="breadcrumb-tree">
                    <li><a href="<?php echo url(); ?>"><?php echo t('home'); ?></a></li>
                    <li class="active"><?php echo t('privacy_policy'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- SECTION -->
<div class="section policy-page">
    <div class="container">
        <div class="page-header">
            <h2><i class="fa fa-shield"></i> <?php echo t('privacy_policy'); ?></h2>
            <p>Cam kết bảo vệ thông tin khách hàng của ELECTRO</p>
        </div>
        
        <div class="policy-content">
            <h3 class="section-title"><i class="fa fa-database"></i> 1. Thu thập thông tin</h3>
            <p>Chúng tôi thu thập thông tin khi bạn đăng ký tài khoản, đặt hàng, hoặc liên hệ với chúng tôi. Thông tin bao gồm:</p>
            <ul>
                <li>Họ tên, địa chỉ email</li>
                <li>Số điện thoại, địa chỉ giao hàng</li>
                <li>Thông tin thanh toán (được bảo mật tuyệt đối)</li>
            </ul>
            
            <h3 class="section-title"><i class="fa fa-cogs"></i> 2. Sử dụng thông tin</h3>
            <p>Thông tin của bạn được sử dụng để:</p>
            <div class="policy-cards">
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                    <h4>Xử lý đơn hàng</h4>
                    <p>Xử lý và giao hàng nhanh chóng</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-bell"></i></div>
                    <h4>Cập nhật trạng thái</h4>
                    <p>Thông báo tiến độ đơn hàng</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-headphones"></i></div>
                    <h4>Hỗ trợ khách hàng</h4>
                    <p>Giải đáp thắc mắc 24/7</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-gift"></i></div>
                    <h4>Khuyến mãi</h4>
                    <p>Gửi ưu đãi độc quyền</p>
                </div>
            </div>
            
            <h3 class="section-title"><i class="fa fa-lock"></i> 3. Bảo mật thông tin</h3>
            <div class="policy-box success">
                <p><strong>🔒 Cam kết của ELECTRO:</strong></p>
            </div>
            <ul>
                <li>Bảo mật tuyệt đối thông tin cá nhân của khách hàng</li>
                <li>Không chia sẻ, bán hoặc trao đổi thông tin với bên thứ ba</li>
                <li>Sử dụng công nghệ mã hóa SSL 256-bit hiện đại nhất</li>
                <li>Hệ thống bảo mật được kiểm tra và cập nhật thường xuyên</li>
            </ul>
            
            <h3 class="section-title"><i class="fa fa-globe"></i> 4. Cookies</h3>
            <div class="policy-box info">
                <p>Website sử dụng cookies để cải thiện trải nghiệm người dùng. Cookies giúp chúng tôi ghi nhớ tùy chọn của bạn và cung cấp nội dung phù hợp hơn. Bạn có thể tắt cookies trong cài đặt trình duyệt.</p>
            </div>
            
            <div class="contact-info">
                <h4><i class="fa fa-envelope"></i> Liên hệ về chính sách bảo mật</h4>
                <p><i class="fa fa-envelope"></i> Email: privacy@electro.vn</p>
                <p><i class="fa fa-phone"></i> Hotline: 1900 0000</p>
                <p><i class="fa fa-clock-o"></i> Thời gian hỗ trợ: 8:00 - 22:00 (Thứ 2 - CN)</p>
            </div>
        </div>
    </div>
</div>

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
