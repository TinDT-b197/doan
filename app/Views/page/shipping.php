<?php $pageTitle = t('shipping_policy'); ?>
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
                    <li class="active"><?php echo t('shipping_policy'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- SECTION -->
<div class="section policy-page">
    <div class="container">
        <div class="page-header">
            <h2><i class="fa fa-truck"></i> <?php echo t('shipping_policy'); ?></h2>
            <p>Giao hàng nhanh chóng - An toàn - Tiết kiệm</p>
        </div>
        
        <div class="policy-content">
            <h3 class="section-title"><i class="fa fa-map-marker"></i> 1. Phạm vi giao hàng</h3>
            <div class="policy-box success">
                <p><strong>🚚 ELECTRO giao hàng toàn quốc!</strong> Bao gồm cả 63 tỉnh thành và các vùng xa, hải đảo.</p>
            </div>
            
            <h3 class="section-title"><i class="fa fa-clock-o"></i> 2. Thời gian giao hàng</h3>
            <div class="shipping-zones">
                <div class="shipping-zone">
                    <div class="shipping-zone-header">
                        <h5><i class="fa fa-building"></i> Nội thành Hà Nội, TP.HCM, Đà Nẵng</h5>
                        <span class="badge badge-success">1-2 ngày</span>
                    </div>
                    <div class="shipping-zone-body">
                        <p>Giao hàng siêu tốc với đối tác vận chuyển uy tín</p>
                    </div>
                </div>
                <div class="shipping-zone">
                    <div class="shipping-zone-header">
                        <h5><i class="fa fa-map"></i> Các thành phố lớn khác</h5>
                        <span class="badge badge-warning">2-3 ngày</span>
                    </div>
                    <div class="shipping-zone-body">
                        <p>Hải Phòng, Cần Thơ, Biên Hòa, Nha Trang, Huế...</p>
                    </div>
                </div>
                <div class="shipping-zone">
                    <div class="shipping-zone-header">
                        <h5><i class="fa fa-map-signs"></i> Các tỉnh thành khác</h5>
                        <span class="badge badge-warning">3-5 ngày</span>
                    </div>
                    <div class="shipping-zone-body">
                        <p>Tất cả các tỉnh thành trên toàn quốc</p>
                    </div>
                </div>
                <div class="shipping-zone">
                    <div class="shipping-zone-header">
                        <h5><i class="fa fa-globe"></i> Vùng sâu, vùng xa, hải đảo</h5>
                        <span class="badge badge-danger">5-7 ngày</span>
                    </div>
                    <div class="shipping-zone-body">
                        <p>Các huyện đảo, vùng núi cao, biên giới...</p>
                    </div>
                </div>
            </div>
            
            <h3 class="section-title"><i class="fa fa-money"></i> 3. Phí vận chuyển</h3>
            <table class="policy-table">
                <thead>
                    <tr>
                        <th>Khu vực</th>
                        <th>Phí ship</th>
                        <th>Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Nhận tại cửa hàng Đà Nẵng</td>
                        <td><strong style="color:#28a745;">MIỄN PHÍ</strong></td>
                        <td>Tất cả đơn hàng</td>
                    </tr>
                    <tr>
                        <td>Nội thành Đà Nẵng</td>
                        <td>40.000đ</td>
                        <td><span class="badge badge-success">Miễn phí khi đơn ≥ 5 triệu</span></td>
                    </tr>
                    <tr>
                        <td>Miền Trung (Quảng Nam, Huế...)</td>
                        <td>45.000đ</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>Hà Nội, TP.HCM</td>
                        <td>50.000đ</td>
                        <td>-</td>
                    </tr>
                    <tr>
                        <td>Các tỉnh thành khác</td>
                        <td>70.000đ</td>
                        <td>Toàn quốc</td>
                    </tr>
                </tbody>
            </table>
            
            <h3 class="section-title"><i class="fa fa-search"></i> 4. Kiểm tra hàng khi nhận</h3>
            <div class="policy-box warning">
                <p><strong>⚠️ Quan trọng:</strong> Quý khách có quyền kiểm tra sản phẩm TRƯỚC khi thanh toán. Nếu phát hiện hàng bị hư hỏng, thiếu phụ kiện hoặc không đúng sản phẩm, vui lòng TỪ CHỐI nhận hàng và liên hệ hotline ngay!</p>
            </div>
            
            <h3 class="section-title"><i class="fa fa-refresh"></i> 5. Đổi/Trả hàng</h3>
            <ul>
                <li>Đổi/trả trong vòng <strong>7 ngày</strong> nếu lỗi do nhà sản xuất</li>
                <li>Sản phẩm còn nguyên seal, đầy đủ phụ kiện và hóa đơn</li>
                <li>Phí ship đổi/trả do <strong>ELECTRO chi trả hoàn toàn</strong> (nếu lỗi từ chúng tôi)</li>
            </ul>
            
            <div class="contact-info">
                <h4><i class="fa fa-phone"></i> Hỗ trợ vận chuyển</h4>
                <p><i class="fa fa-phone"></i> Hotline: 1900 0000</p>
                <p><i class="fa fa-envelope"></i> Email: shipping@electro.vn</p>
                <p><i class="fa fa-clock-o"></i> Thời gian hỗ trợ: 8:00 - 22:00 (Thứ 2 - CN)</p>
            </div>
        </div>
    </div>
</div>

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
