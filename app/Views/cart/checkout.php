<?php include VIEW_PATH . 'layouts/header.php'; ?>
<?php include VIEW_PATH . 'layouts/topheader.php'; ?>
<?php include VIEW_PATH . 'layouts/navigation.php'; ?>

<style>
    .checkout-container { padding: 30px 0; }
    .checkout-table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
    .checkout-table th, .checkout-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
    .checkout-table th { background: #f5f5f5; }
    .checkout-table .product-img img { max-width: 80px; }
    .checkout-table .product-price { color: #D10024; font-weight: bold; }
    .checkout-table .product-quantity input { width: 60px; text-align: center; padding: 5px; }
    .checkout-table #row-total { background: #f8f9fa; }
    
    .checkout-form label { display: inline-block; width: 150px; font-weight: 600; margin: 10px 0; }
    .checkout-form input[type="text"], .checkout-form input[type="tel"], .checkout-form textarea { 
        width: 300px; padding: 10px; border: 1px solid #ddd; border-radius: 4px; 
    }
    .checkout-form select { width: 320px; height: 40px; padding: 5px; }
    
    .summary-box { background: #f8f9fa; padding: 20px; margin: 20px 0; border-radius: 8px; border: 2px solid #D10024; }
    .summary-box table { width: 100%; border: none; }
    .summary-box td { border: none; padding: 10px; }
    
    #qr-code-container { display: none; text-align: center; margin-top: 20px; padding: 20px; background: #f8f9fa; border-radius: 10px; }
    #qr-code-container.show { display: block; }
    #qr-code-container img { max-width: 300px; margin: 15px auto; border: 2px solid #ddd; border-radius: 10px; padding: 10px; background: white; }
    
    .qr-info { background: white; padding: 15px; border-radius: 8px; margin-top: 15px; text-align: left; max-width: 400px; margin: 15px auto; }
    .qr-info p { margin: 8px 0; }
    .qr-info strong { display: inline-block; width: 150px; }
    
    .copy-btn { background: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; font-size: 12px; }
    .copy-btn:hover { background: #218838; }
    
    #deposit-info, #payment-info { background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #D10024; margin-top: 15px; display: none; }
    
    .btn-checkout { background: #D10024; color: #fff; border: none; padding: 15px 30px; font-size: 16px; font-weight: bold; cursor: pointer; border-radius: 4px; margin-top: 20px; }
    .btn-checkout:hover { background: #b8001f; }
    .btn-update { background: #333; color: #fff; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; }
</style>

<!-- BREADCRUMB -->
<div id="breadcrumb" class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <ul class="breadcrumb-tree">
                    <li><a href="<?php echo url(''); ?>">Trang chủ</a></li>
                    <li class="active">Thanh toán</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /BREADCRUMB -->

<!-- SECTION -->
<div class="section checkout-container">
    <div class="container">
        <?php if(isset($error) && $error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if(empty($cartItems)): ?>
        <div style="text-align:center; padding:80px 20px; background:#f8f9fa; border-radius:10px;">
            <div style="font-size:80px; color:#ccc; margin-bottom:20px;">🛒</div>
            <h2 style="color:#666;">Giỏ hàng của bạn đang trống</h2>
            <p style="color:#999; margin-bottom:30px;">Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm</p>
            <a href="<?php echo url(''); ?>" class="primary-btn">🏠 Quay về trang chủ</a>
        </div>
        <?php else: ?>

        <h2 style="text-align:center; margin-bottom:30px;">🛒 Giỏ hàng của bạn</h2>

        <form action="<?php echo url('cart/checkout'); ?>" method="POST" class="checkout-form">
            <table class="checkout-table">
                <tr>
                    <th style="width:50px;">STT</th>
                    <th>Tên sản phẩm</th>
                    <th style="width:100px;">Hình ảnh</th>
                    <th style="width:120px;">Đơn giá</th>
                    <th style="width:80px;">Số lượng</th>
                    <th style="width:120px;">Thành tiền</th>
                </tr>
                <?php $num = 1; foreach($cartItems as $item): ?>
                <tr>
                    <td style="text-align:center;"><?php echo $num++; ?></td>
                    <td><?php echo e($item['title']); ?></td>
                    <td class="product-img"><img src="<?php echo url('public/img/' . $item['image_name']); ?>"></td>
                    <td class="product-price"><?php echo currency_format($item['new_price']); ?></td>
                    <td class="product-quantity">
                        <input type="number" name="quantity[<?php echo $item['ID']; ?>]" value="<?php echo $item['cart_quantity']; ?>" min="1">
                    </td>
                    <td class="product-price"><?php echo currency_format($item['subtotal']); ?></td>
                </tr>
                <?php endforeach; ?>
                <tr id="row-total">
                    <td colspan="5" style="text-align:right;"><strong>Tổng tiền hàng:</strong></td>
                    <td class="product-price" data-raw-total="<?php echo $total; ?>"><strong><?php echo currency_format($total); ?></strong></td>
                </tr>
            </table>

            <div style="text-align:right; margin-bottom:30px;">
                <button type="submit" name="update_cart" class="btn-update">Cập nhật giỏ hàng</button>
            </div>

            <hr>

            <!-- Thông tin giao hàng -->
            <h3 style="color:#D10024; margin-top:30px;">📦 Thông tin giao hàng</h3>
            
            <div><label>Họ tên người nhận:</label><input type="text" name="name" value="<?php echo old('name'); ?>" required></div>
            <div><label>Số điện thoại:</label><input type="tel" name="phone" value="<?php echo old('phone'); ?>" required></div>
            <div><label>Địa chỉ:</label><input type="text" name="address" id="address-input" value="<?php echo old('address'); ?>" required></div>
            
            <!-- Chọn Tỉnh/Thành phố -->
            <div style="margin-top:20px;">
                <label>🌍 Tỉnh/Thành phố:</label>
                <select name="city" id="city-select" required onchange="updateShippingFee()">
                    <option value="">-- Chọn Tỉnh/Thành phố --</option>
                    <optgroup label="Nhận tại cửa hàng">
                        <option value="0" data-fee="0" data-city="store">Nhận tại cửa hàng Đà Nẵng</option>
                    </optgroup>
                    <optgroup label="Nội thành Đà Nẵng (40.000đ - Miễn phí ≥5tr)">
                        <option value="40000" data-fee="40000" data-city="danang">Đà Nẵng</option>
                    </optgroup>
                    <optgroup label="Miền Trung (45.000đ)">
                        <option value="45000" data-fee="45000">Quảng Nam</option>
                        <option value="45000" data-fee="45000">Quảng Ngãi</option>
                        <option value="45000" data-fee="45000">Thừa Thiên Huế</option>
                        <option value="45000" data-fee="45000">Quảng Bình</option>
                        <option value="45000" data-fee="45000">Quảng Trị</option>
                    </optgroup>
                    <optgroup label="Hà Nội, TP.HCM (50.000đ)">
                        <option value="50000" data-fee="50000">Hà Nội</option>
                        <option value="50000" data-fee="50000">Hồ Chí Minh</option>
                    </optgroup>
                    <optgroup label="Các tỉnh khác (70.000đ)">
                        <option value="70000" data-fee="70000">An Giang</option>
                        <option value="70000" data-fee="70000">Bà Rịa - Vũng Tàu</option>
                        <option value="70000" data-fee="70000">Bạc Liêu</option>
                        <option value="70000" data-fee="70000">Bắc Giang</option>
                        <option value="70000" data-fee="70000">Bắc Kạn</option>
                        <option value="70000" data-fee="70000">Bắc Ninh</option>
                        <option value="70000" data-fee="70000">Bến Tre</option>
                        <option value="70000" data-fee="70000">Bình Dương</option>
                        <option value="70000" data-fee="70000">Bình Định</option>
                        <option value="70000" data-fee="70000">Bình Phước</option>
                        <option value="70000" data-fee="70000">Bình Thuận</option>
                        <option value="70000" data-fee="70000">Cà Mau</option>
                        <option value="70000" data-fee="70000">Cao Bằng</option>
                        <option value="70000" data-fee="70000">Cần Thơ</option>
                        <option value="70000" data-fee="70000">Đắk Lắk</option>
                        <option value="70000" data-fee="70000">Đắk Nông</option>
                        <option value="70000" data-fee="70000">Điện Biên</option>
                        <option value="70000" data-fee="70000">Đồng Nai</option>
                        <option value="70000" data-fee="70000">Đồng Tháp</option>
                        <option value="70000" data-fee="70000">Gia Lai</option>
                        <option value="70000" data-fee="70000">Hà Giang</option>
                        <option value="70000" data-fee="70000">Hà Nam</option>
                        <option value="70000" data-fee="70000">Hà Tĩnh</option>
                        <option value="70000" data-fee="70000">Hải Dương</option>
                        <option value="70000" data-fee="70000">Hải Phòng</option>
                        <option value="70000" data-fee="70000">Hậu Giang</option>
                        <option value="70000" data-fee="70000">Hòa Bình</option>
                        <option value="70000" data-fee="70000">Hưng Yên</option>
                        <option value="70000" data-fee="70000">Khánh Hòa</option>
                        <option value="70000" data-fee="70000">Kiên Giang</option>
                        <option value="70000" data-fee="70000">Kon Tum</option>
                        <option value="70000" data-fee="70000">Lai Châu</option>
                        <option value="70000" data-fee="70000">Lâm Đồng</option>
                        <option value="70000" data-fee="70000">Lạng Sơn</option>
                        <option value="70000" data-fee="70000">Lào Cai</option>
                        <option value="70000" data-fee="70000">Long An</option>
                        <option value="70000" data-fee="70000">Nam Định</option>
                        <option value="70000" data-fee="70000">Nghệ An</option>
                        <option value="70000" data-fee="70000">Ninh Bình</option>
                        <option value="70000" data-fee="70000">Ninh Thuận</option>
                        <option value="70000" data-fee="70000">Phú Thọ</option>
                        <option value="70000" data-fee="70000">Phú Yên</option>
                        <option value="70000" data-fee="70000">Quảng Ninh</option>
                        <option value="70000" data-fee="70000">Sóc Trăng</option>
                        <option value="70000" data-fee="70000">Sơn La</option>
                        <option value="70000" data-fee="70000">Tây Ninh</option>
                        <option value="70000" data-fee="70000">Thái Bình</option>
                        <option value="70000" data-fee="70000">Thái Nguyên</option>
                        <option value="70000" data-fee="70000">Thanh Hóa</option>
                        <option value="70000" data-fee="70000">Tiền Giang</option>
                        <option value="70000" data-fee="70000">Trà Vinh</option>
                        <option value="70000" data-fee="70000">Tuyên Quang</option>
                        <option value="70000" data-fee="70000">Vĩnh Long</option>
                        <option value="70000" data-fee="70000">Vĩnh Phúc</option>
                        <option value="70000" data-fee="70000">Yên Bái</option>
                    </optgroup>
                </select>
                <span id="shipping-fee-text" style="margin-left:10px; font-weight:bold;"></span>
                <input type="hidden" name="shipping_fee" id="shipping-fee-input" value="0">
                <div id="free-ship-status" style="margin-top:8px; margin-left:160px; color:#666;"></div>
            </div>

            <!-- Tổng cộng -->
            <div class="summary-box">
                <table>
                    <tr>
                        <td style="font-size:16px;">Tổng tiền hàng:</td>
                        <td style="text-align:right; font-size:16px;" id="product-total"><strong><?php echo currency_format($total); ?></strong></td>
                    </tr>
                    <tr>
                        <td style="font-size:16px;">Phí vận chuyển:</td>
                        <td style="text-align:right; font-size:16px;" id="shipping-total"><strong>0đ</strong></td>
                    </tr>
                    <tr style="border-top:2px solid #D10024;">
                        <td style="font-size:20px; color:#D10024; padding-top:15px;"><strong>TỔNG CỘNG:</strong></td>
                        <td style="text-align:right; font-size:22px; color:#D10024; padding-top:15px;" id="grand-total" data-raw-total="<?php echo $total; ?>">
                            <strong><?php echo currency_format($total); ?></strong>
                        </td>
                    </tr>
                </table>
            </div>

            <div><label>Ghi chú:</label><textarea name="note" cols="50" rows="4"><?php echo old('note'); ?></textarea></div>

            <div style="margin-top:20px;">
                <label>Phương thức thanh toán:</label>
                <select name="payment_method" id="payment-method">
                    <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                    <option value="bank">Chuyển khoản ngân hàng</option>
                    <option value="qr">Quét mã QR</option>
                </select>
            </div>

            <!-- Thông tin đặt cọc COD -->
            <div id="deposit-info">
                <p style="font-weight:bold; color:#D10024;">💰 Tiền đặt cọc (10%): <span id="deposit-amount"></span></p>
                <p>Vui lòng chuyển khoản tiền cọc trước khi giao hàng:</p>
                <div class="qr-info">
                    <p><strong>🏦 Ngân hàng:</strong> MBBank</p>
                    <p><strong>💳 Số tài khoản:</strong> 0364200565 
                        <button type="button" class="copy-btn" onclick="copyText('0364200565')">Copy</button>
                    </p>
                    <p><strong>👤 Chủ tài khoản:</strong> Nguyen Tran Ngoc Anh</p>
                </div>
            </div>

            <!-- Thông tin chuyển khoản -->
            <div id="payment-info">
                <p style="font-weight:bold; color:#D10024;">💰 Tổng thanh toán: <span id="total-amount"></span></p>
                <p>Vui lòng chuyển khoản theo thông tin sau:</p>
                <div class="qr-info">
                    <p><strong>🏦 Ngân hàng:</strong> MBBank</p>
                    <p><strong>💳 Số tài khoản:</strong> 0364200565
                        <button type="button" class="copy-btn" onclick="copyText('0364200565')">Copy</button>
                    </p>
                    <p><strong>👤 Chủ tài khoản:</strong> Nguyen Tran Ngoc Anh</p>
                    <p><strong>📝 Nội dung CK:</strong> <span id="transfer-content"></span>
                        <button type="button" class="copy-btn" onclick="copyText(document.getElementById('transfer-content').innerText)">Copy</button>
                    </p>
                </div>
            </div>

            <!-- Mã QR thanh toán -->
            <div id="qr-code-container">
                <h3 style="color:#D10024;">📱 Quét mã QR để thanh toán</h3>
                <img id="qr-code-image" src="" alt="QR Code">
                <div class="qr-info">
                    <p><strong>💰 Số tiền:</strong> <span id="qr-amount"></span></p>
                    <p><strong>🏦 Ngân hàng:</strong> MBBank</p>
                    <p><strong>💳 Số tài khoản:</strong> 0364200565</p>
                    <p><strong>👤 Chủ tài khoản:</strong> Nguyen Tran Ngoc Anh</p>
                    <p><strong>📝 Nội dung:</strong> <span id="qr-content"></span></p>
                </div>
                <p style="color:#666; font-size:14px; margin-top:15px;">
                    ⚠️ Mã QR sẽ tự động điền số tiền. Vui lòng kiểm tra trước khi thanh toán!
                </p>
            </div>

            <div style="text-align:center; margin-top:30px;">
                <button type="submit" name="place_order" class="btn-checkout">🛒 ĐẶT HÀNG NGAY</button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
<!-- /SECTION -->

<script>
// Copy text function
function copyText(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Đã copy: ' + text);
    });
}

// Format money
function formatMoney(amount) {
    return new Intl.NumberFormat('vi-VN').format(amount) + 'đ';
}

// Update shipping fee function
function updateShippingFee() {
    const citySelect = document.getElementById('city-select');
    const selectedOption = citySelect.options[citySelect.selectedIndex];
    const shippingFee = selectedOption ? parseInt(selectedOption.getAttribute('data-fee') || 0) : 0;
    const cityType = selectedOption ? selectedOption.getAttribute('data-city') : '';
    
    const productTotal = <?php echo $total; ?>;
    
    // Miễn phí ship cho Đà Nẵng khi đơn >= 5tr
    let finalShippingFee = shippingFee;
    if (cityType === 'danang' && productTotal >= 5000000) {
        finalShippingFee = 0;
    }
    
    document.getElementById('shipping-fee-input').value = finalShippingFee;
    
    const grandTotal = productTotal + finalShippingFee;
    
    // Hiển thị phí ship
    if (selectedOption && selectedOption.value !== '') {
        if (finalShippingFee === 0 && cityType === 'danang' && productTotal >= 5000000) {
            document.getElementById('shipping-fee-text').innerHTML = '✅ Miễn phí vận chuyển!';
            document.getElementById('shipping-fee-text').style.color = '#28a745';
            document.getElementById('free-ship-status').innerHTML = '';
        } else if (cityType === 'store') {
            document.getElementById('shipping-fee-text').innerHTML = '✅ Nhận tại cửa hàng';
            document.getElementById('shipping-fee-text').style.color = '#28a745';
            document.getElementById('free-ship-status').innerHTML = '';
        } else {
            document.getElementById('shipping-fee-text').innerHTML = '(' + formatMoney(finalShippingFee) + ')';
            document.getElementById('shipping-fee-text').style.color = '#D10024';
            
            if (cityType === 'danang' && productTotal < 5000000) {
                const remaining = 5000000 - productTotal;
                document.getElementById('free-ship-status').innerHTML = '⚡ Mua thêm ' + formatMoney(remaining) + ' để được miễn phí ship tại Đà Nẵng';
            } else {
                document.getElementById('free-ship-status').innerHTML = '';
            }
        }
    } else {
        document.getElementById('shipping-fee-text').innerHTML = '';
        document.getElementById('free-ship-status').innerHTML = '';
    }
    
    document.getElementById('shipping-total').innerHTML = '<strong>' + formatMoney(finalShippingFee) + '</strong>';
    document.getElementById('grand-total').innerHTML = '<strong>' + formatMoney(grandTotal) + '</strong>';
    document.getElementById('grand-total').setAttribute('data-raw-total', grandTotal);
    
    // Update payment info if needed
    updatePaymentInfo();
}

function generateOrderId() {
    return 'DH' + Date.now().toString().slice(-8);
}

const orderId = generateOrderId();

function updatePaymentInfo() {
    const paymentMethod = document.getElementById('payment-method').value;
    const grandTotalCell = document.getElementById('grand-total');
    const totalValueVND = grandTotalCell ? parseInt(grandTotalCell.getAttribute('data-raw-total')) : <?php echo $total; ?>;
    
    if (paymentMethod === 'bank') {
        document.getElementById('total-amount').innerText = formatMoney(totalValueVND);
        document.getElementById('transfer-content').innerText = 'Thanh toan ' + orderId;
    } else if (paymentMethod === 'cod') {
        const depositVND = Math.round(totalValueVND * 0.1);
        document.getElementById('deposit-amount').innerText = formatMoney(depositVND);
    } else if (paymentMethod === 'qr') {
        document.getElementById('qr-amount').innerText = formatMoney(totalValueVND);
        const content = 'Thanh toan ' + orderId;
        document.getElementById('qr-content').innerText = content;
        
        const accountNo = '0364200565';
        const accountName = 'NGUYEN TRAN NGOC ANH';
        const bankCode = 'MB';
        const template = 'compact2';
        
        const qrUrl = 'https://img.vietqr.io/image/' + bankCode + '-' + accountNo + '-' + template + '.jpg?amount=' + totalValueVND + '&addInfo=' + encodeURIComponent(content) + '&accountName=' + encodeURIComponent(accountName);
        
        document.getElementById('qr-code-image').src = qrUrl;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const paymentSelect = document.getElementById('payment-method');
    const paymentInfo = document.getElementById('payment-info');
    const depositInfo = document.getElementById('deposit-info');
    const qrContainer = document.getElementById('qr-code-container');
    
    paymentSelect.addEventListener('change', function() {
        paymentInfo.style.display = 'none';
        depositInfo.style.display = 'none';
        qrContainer.classList.remove('show');
        
        if (this.value === 'bank') {
            paymentInfo.style.display = 'block';
        } else if (this.value === 'cod') {
            depositInfo.style.display = 'block';
        } else if (this.value === 'qr') {
            qrContainer.classList.add('show');
        }
        
        updatePaymentInfo();
    });
    
    // Initial update
    updatePaymentInfo();
});
</script>

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
