<?php $pageTitle = 'Chi tiết đơn hàng #' . $order['ID_order']; ?>
<?php include ADMIN_VIEW_PATH . 'layouts/header.php'; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <span>Sản phẩm trong đơn hàng</span>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ảnh</th>
                            <th>Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orderDetails as $item): ?>
                        <tr>
                            <td>
                                <img src="<?php echo url('public/img/' . $item['image_name']); ?>" 
                                     alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                            </td>
                            <td><?php echo e($item['title']); ?></td>
                            <td><?php echo currency_format($item['DonGia']); ?></td>
                            <td><?php echo $item['SoLuong']; ?></td>
                            <td><?php echo currency_format($item['DonGia'] * $item['SoLuong']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Phí vận chuyển:</strong></td>
                            <td><?php echo currency_format($order['PhiVanChuyen'] ?? 0); ?></td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Tổng cộng:</strong></td>
                            <td><strong style="color: #D10024; font-size: 18px;"><?php echo currency_format($order['Tongtien']); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <span>Thông tin đơn hàng</span>
            </div>
            <div class="card-body">
                <p><strong>Mã đơn:</strong> #<?php echo $order['ID_order']; ?></p>
                <p><strong>Ngày đặt:</strong> <?php echo format_date($order['NgayDat']); ?></p>
                <p><strong>Trạng thái:</strong> 
                    <span class="badge bg-<?php echo ($order['TrangThai'] ?? '') == 'completed' ? 'success' : 'warning'; ?>">
                        <?php echo $order['TrangThai'] ?? 'Đang xử lý'; ?>
                    </span>
                </p>
                <hr>
                <p><strong>Người nhận:</strong> <?php echo e($order['Hoten']); ?></p>
                <p><strong>Điện thoại:</strong> <?php echo e($order['SDT']); ?></p>
                <p><strong>Địa chỉ:</strong> <?php echo e($order['DiaChi']); ?></p>
                <?php if(!empty($order['GhiChu'])): ?>
                <p><strong>Ghi chú:</strong> <?php echo e($order['GhiChu']); ?></p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <span>Cập nhật trạng thái</span>
            </div>
            <div class="card-body">
                <form action="<?php echo adminUrl('order/updateStatus/' . $order['ID_order']); ?>" method="POST">
                    <div class="mb-3">
                        <select name="status" class="form-select">
                            <option value="pending" <?php echo ($order['TrangThai'] ?? '') == 'pending' ? 'selected' : ''; ?>>Đang xử lý</option>
                            <option value="confirmed" <?php echo ($order['TrangThai'] ?? '') == 'confirmed' ? 'selected' : ''; ?>>Đã xác nhận</option>
                            <option value="shipping" <?php echo ($order['TrangThai'] ?? '') == 'shipping' ? 'selected' : ''; ?>>Đang giao</option>
                            <option value="completed" <?php echo ($order['TrangThai'] ?? '') == 'completed' ? 'selected' : ''; ?>>Hoàn thành</option>
                            <option value="cancelled" <?php echo ($order['TrangThai'] ?? '') == 'cancelled' ? 'selected' : ''; ?>>Đã hủy</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Cập nhật</button>
                </form>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="<?php echo adminUrl('order'); ?>" class="btn btn-secondary w-100">
                <i class="fa fa-arrow-left"></i> Quay lại danh sách
            </a>
        </div>
    </div>
</div>

<?php include ADMIN_VIEW_PATH . 'layouts/footer.php'; ?>
