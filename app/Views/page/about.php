<?php $pageTitle = t('about_us'); ?>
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
                    <li class="active"><?php echo t('about_us'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- SECTION -->
<div class="section policy-page">
    <div class="container">
        <div class="page-header">
            <h2><i class="fa fa-building"></i> <?php echo t('about_us'); ?></h2>
            <p>Hệ thống bán lẻ điện tử tiêu dùng hàng đầu Việt Nam</p>
        </div>
        
        <div class="policy-content">
            <h3 class="section-title"><i class="fa fa-info-circle"></i> Giới thiệu về ELECTRO</h3>
            <p>ELECTRO là hệ thống bán lẻ điện tử tiêu dùng hàng đầu Việt Nam với hơn 10 năm kinh nghiệm. Chúng tôi cam kết mang đến cho khách hàng những sản phẩm công nghệ chất lượng cao với giá cả cạnh tranh nhất thị trường.</p>
            
            <div class="policy-cards">
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-rocket"></i></div>
                    <h4>Sứ mệnh</h4>
                    <p>Mang đến trải nghiệm mua sắm tốt nhất với sản phẩm chất lượng và dịch vụ hoàn hảo</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-eye"></i></div>
                    <h4>Tầm nhìn</h4>
                    <p>Trở thành nhà bán lẻ điện tử số 1 Việt Nam được khách hàng tin tưởng</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-heart"></i></div>
                    <h4>Giá trị</h4>
                    <p>Uy tín - Chất lượng - Chuyên nghiệp - Tận tâm</p>
                </div>
            </div>
            
            <h3 class="section-title"><i class="fa fa-star"></i> Giá trị cốt lõi</h3>
            <ul>
                <li><strong>Khách hàng là trung tâm</strong> - Luôn lắng nghe và đặt lợi ích khách hàng lên hàng đầu</li>
                <li><strong>Chất lượng sản phẩm hàng đầu</strong> - Chỉ bán sản phẩm chính hãng 100%</li>
                <li><strong>Dịch vụ chuyên nghiệp</strong> - Đội ngũ tư vấn viên được đào tạo bài bản</li>
                <li><strong>Giá cả cạnh tranh</strong> - Cam kết giá tốt nhất thị trường</li>
                <li><strong>Giao hàng nhanh chóng</strong> - Giao hàng toàn quốc trong 1-5 ngày</li>
            </ul>
            
            <h3 class="section-title"><i class="fa fa-trophy"></i> Thành tựu</h3>
            <div class="policy-box success">
                <p><strong>🏆 ELECTRO tự hào với những con số ấn tượng:</strong></p>
            </div>
            <div class="policy-cards">
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-users"></i></div>
                    <h4>100,000+</h4>
                    <p>Khách hàng tin tưởng</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-shopping-bag"></i></div>
                    <h4>500,000+</h4>
                    <p>Đơn hàng đã giao</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-cube"></i></div>
                    <h4>10,000+</h4>
                    <p>Sản phẩm chính hãng</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-map-marker"></i></div>
                    <h4>63</h4>
                    <p>Tỉnh thành phục vụ</p>
                </div>
            </div>
            
            <div class="contact-info">
                <h4><i class="fa fa-phone"></i> Liên hệ với chúng tôi</h4>
                <p><i class="fa fa-map-marker"></i> Địa chỉ: 123 Nguyễn Văn Linh, Quận Hải Châu, Đà Nẵng</p>
                <p><i class="fa fa-phone"></i> Hotline: 1900 0000</p>
                <p><i class="fa fa-envelope"></i> Email: info@electro.vn</p>
                <p><i class="fa fa-clock-o"></i> Thời gian làm việc: 8:00 - 22:00 (Thứ 2 - CN)</p>
            </div>
        </div>
    </div>
</div>

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
