<?php $pageTitle = t('contact'); ?>
<?php include VIEW_PATH . 'layouts/header.php'; ?>
<?php include VIEW_PATH . 'layouts/topheader.php'; ?>
<?php include VIEW_PATH . 'layouts/navigation.php'; ?>
<link rel="stylesheet" href="<?php echo url('public/css/policy.css'); ?>">

<style>
.contact-form .form-group { margin-bottom: 20px; }
.contact-form label { font-weight: 600; margin-bottom: 8px; display: block; color: #333; }
.contact-form input, .contact-form textarea { 
    width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; 
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.contact-form input:focus, .contact-form textarea:focus { 
    border-color: #D10024; outline: none;
    box-shadow: 0 0 0 3px rgba(209, 0, 36, 0.1);
}
.contact-form .btn-submit {
    background: linear-gradient(135deg, #D10024 0%, #ff4757 100%);
    color: #fff; border: none; padding: 15px 40px; font-size: 16px;
    font-weight: 600; border-radius: 8px; cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.contact-form .btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(209, 0, 36, 0.4);
}
.contact-info-box { background: #f8f9fa; padding: 25px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #D10024; }
.contact-info-box h4 { color: #D10024; margin-bottom: 10px; font-size: 18px; }
.contact-info-box h4 i { margin-right: 10px; }
.contact-info-box p { margin: 0; color: #555; }
.map-container { border-radius: 10px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-top: 30px; }
</style>

<!-- BREADCRUMB -->
<div id="breadcrumb" class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <ul class="breadcrumb-tree">
                    <li><a href="<?php echo url(); ?>"><?php echo t('home'); ?></a></li>
                    <li class="active"><?php echo t('contact'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- SECTION -->
<div class="section policy-page">
    <div class="container">
        <div class="page-header">
            <h2><i class="fa fa-envelope"></i> <?php echo t('contact'); ?></h2>
            <p>Liên hệ với chúng tôi để được hỗ trợ tốt nhất</p>
        </div>
        
        <div class="row">
            <div class="col-md-5">
                <div class="policy-content" style="padding: 30px;">
                    <h3 style="color: #D10024; margin-bottom: 25px;">📍 Thông tin liên hệ</h3>
                    
                    <div class="contact-info-box">
                        <h4><i class="fa fa-map-marker"></i> Địa chỉ</h4>
                        <p>123 Nguyễn Văn Linh, Quận Hải Châu<br>TP. Đà Nẵng, Việt Nam</p>
                    </div>
                    
                    <div class="contact-info-box">
                        <h4><i class="fa fa-phone"></i> Hotline</h4>
                        <p>
                            <strong>Mua hàng:</strong> 1900 0000<br>
                            <strong>Bảo hành:</strong> 1900 1111
                        </p>
                    </div>
                    
                    <div class="contact-info-box">
                        <h4><i class="fa fa-envelope"></i> Email</h4>
                        <p>
                            <strong>Mua hàng:</strong> sales@electro.vn<br>
                            <strong>Hỗ trợ:</strong> support@electro.vn
                        </p>
                    </div>
                    
                    <div class="contact-info-box">
                        <h4><i class="fa fa-clock-o"></i> Giờ làm việc</h4>
                        <p>
                            <strong>Thứ 2 - Thứ 6:</strong> 8:00 - 22:00<br>
                            <strong>Thứ 7 - Chủ nhật:</strong> 9:00 - 21:00
                        </p>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <h4 style="color: #333; margin-bottom: 15px;">Theo dõi chúng tôi</h4>
                        <a href="#" style="display:inline-block; width:40px; height:40px; background:#3b5998; color:#fff; text-align:center; line-height:40px; border-radius:50%; margin-right:10px;"><i class="fa fa-facebook"></i></a>
                        <a href="#" style="display:inline-block; width:40px; height:40px; background:#1da1f2; color:#fff; text-align:center; line-height:40px; border-radius:50%; margin-right:10px;"><i class="fa fa-twitter"></i></a>
                        <a href="#" style="display:inline-block; width:40px; height:40px; background:#e4405f; color:#fff; text-align:center; line-height:40px; border-radius:50%; margin-right:10px;"><i class="fa fa-instagram"></i></a>
                        <a href="#" style="display:inline-block; width:40px; height:40px; background:#ff0000; color:#fff; text-align:center; line-height:40px; border-radius:50%;"><i class="fa fa-youtube-play"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-7">
                <div class="policy-content contact-form" style="padding: 30px;">
                    <h3 style="color: #D10024; margin-bottom: 25px;">✉️ Gửi tin nhắn cho chúng tôi</h3>
                    
                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Họ tên *</label>
                                    <input type="text" name="name" placeholder="Nhập họ tên của bạn" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email *</label>
                                    <input type="email" name="email" placeholder="Nhập email của bạn" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Số điện thoại</label>
                                    <input type="tel" name="phone" placeholder="Nhập số điện thoại">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Chủ đề</label>
                                    <input type="text" name="subject" placeholder="Chủ đề tin nhắn">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nội dung tin nhắn *</label>
                            <textarea name="message" rows="5" placeholder="Nhập nội dung bạn muốn gửi..." required></textarea>
                        </div>
                        <button type="submit" class="btn-submit">
                            <i class="fa fa-paper-plane"></i> Gửi tin nhắn
                        </button>
                    </form>
                </div>
                
                <!-- Map -->
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3834.1173437692584!2d108.21416401533085!3d16.059870988885!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x314219c9b4f57d45%3A0x3a0e8e6d0d5f2b1a!2zMTIzIE5ndXnhu4VuIFbEg24gTGluaCwgTmFpIEhpw6p1IFPGoW4sIFPGoW4gVHLDoCwgxJDDoCBO4bq1bmcgNTUwMDAw!5e0!3m2!1svi!2s!4v1234567890123"
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
