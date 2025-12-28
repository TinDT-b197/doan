<?php $pageTitle = t('warranty_policy'); ?>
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
                    <li class="active"><?php echo t('warranty_policy'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- SECTION -->
<div class="section policy-page">
    <div class="container">
        <div class="page-header">
            <h2><i class="fa fa-certificate"></i> <?php echo t('warranty_policy'); ?></h2>
            <p>Bảo hành chính hãng - Uy tín - Chuyên nghiệp</p>
        </div>
        
        <div class="policy-content">
            <h3 class="section-title"><i class="fa fa-check-circle"></i> 1. Điều kiện bảo hành</h3>
            <div class="policy-cards">
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-calendar"></i></div>
                    <h4>Còn thời hạn</h4>
                    <p>Sản phẩm còn trong thời hạn bảo hành</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-tag"></i></div>
                    <h4>Tem nguyên vẹn</h4>
                    <p>Tem bảo hành còn nguyên, không bị rách</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-file-text"></i></div>
                    <h4>Có hóa đơn</h4>
                    <p>Có hóa đơn mua hàng hoặc phiếu bảo hành</p>
                </div>
                <div class="policy-card">
                    <div class="icon"><i class="fa fa-wrench"></i></div>
                    <h4>Lỗi nhà sản xuất</h4>
                    <p>Lỗi phát sinh do nhà sản xuất</p>
                </div>
            </div>
            
            <h3 class="section-title"><i class="fa fa-times-circle"></i> 2. Các trường hợp KHÔNG bảo hành</h3>
            <div class="policy-box warning">
                <p><strong>⚠️ Lưu ý:</strong> Các trường hợp sau sẽ không được bảo hành miễn phí:</p>
            </div>
            <ul>
                <li>Sản phẩm đã hết thời hạn bảo hành</li>
                <li>Tem bảo hành bị rách, bong tróc hoặc mờ chữ</li>
                <li>Hư hỏng do sử dụng không đúng hướng dẫn</li>
                <li>Hư hỏng do thiên tai, điện áp không ổn định, côn trùng</li>
                <li>Sản phẩm đã được sửa chữa bởi bên thứ ba không được ủy quyền</li>
                <li>Hư hỏng do va đập, rơi vỡ, ngấm nước</li>
            </ul>
            
            <h3 class="section-title"><i class="fa fa-list-ol"></i> 3. Quy trình bảo hành</h3>
            <div class="policy-steps">
                <div class="policy-step">
                    <div class="policy-step-content">
                        <h4>Liên hệ hotline</h4>
                        <p>Gọi hotline 1900 0000 hoặc mang sản phẩm đến trung tâm bảo hành gần nhất</p>
                    </div>
                </div>
                <div class="policy-step">
                    <div class="policy-step-content">
                        <h4>Kiểm tra & xác định lỗi</h4>
                        <p>Kỹ thuật viên kiểm tra và xác định nguyên nhân lỗi sản phẩm</p>
                    </div>
                </div>
                <div class="policy-step">
                    <div class="policy-step-content">
                        <h4>Tiến hành bảo hành</h4>
                        <p>Sửa chữa hoặc thay thế linh kiện (thời gian tùy thuộc vào tình trạng)</p>
                    </div>
                </div>
                <div class="policy-step">
                    <div class="policy-step-content">
                        <h4>Nhận lại sản phẩm</h4>
                        <p>Nhận lại sản phẩm đã được sửa chữa và kiểm tra hoạt động</p>
                    </div>
                </div>
            </div>
            
            <h3 class="section-title"><i class="fa fa-clock-o"></i> 4. Thời gian bảo hành</h3>
            <table class="policy-table">
                <thead>
                    <tr>
                        <th>Loại sản phẩm</th>
                        <th>Thời gian bảo hành</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Laptop, MacBook</td>
                        <td><span class="badge badge-success">24 tháng</span></td>
                    </tr>
                    <tr>
                        <td>Điện thoại, Tablet</td>
                        <td><span class="badge badge-success">12-24 tháng</span></td>
                    </tr>
                    <tr>
                        <td>Phụ kiện điện tử</td>
                        <td><span class="badge badge-warning">6-12 tháng</span></td>
                    </tr>
                    <tr>
                        <td>Tai nghe, Loa</td>
                        <td><span class="badge badge-warning">12 tháng</span></td>
                    </tr>
                </tbody>
            </table>
            <p style="color:#666; font-style:italic;">* Chi tiết thời gian bảo hành xem trong phiếu bảo hành đi kèm sản phẩm.</p>
            
            <div class="contact-info">
                <h4><i class="fa fa-wrench"></i> Trung tâm bảo hành</h4>
                <p><i class="fa fa-map-marker"></i> Địa chỉ: 123 Nguyễn Văn Linh, Đà Nẵng</p>
                <p><i class="fa fa-phone"></i> Hotline: 1900 0000</p>
                <p><i class="fa fa-envelope"></i> Email: warranty@electro.vn</p>
                <p><i class="fa fa-clock-o"></i> Thời gian làm việc: 8:00 - 18:00 (Thứ 2 - Thứ 7)</p>
            </div>
        </div>
    </div>
</div>

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
