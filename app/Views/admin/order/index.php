<?php $pageTitle = 'Quản lý đơn hàng'; ?>
<?php include ADMIN_VIEW_PATH . 'layouts/header.php'; ?>

<div class="card">
    <div class="card-header">
        <span>Danh sách đơn hàng</span>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Mã ĐH</th>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Địa chỉ</th>
                    <th>Tổng tiền</th>
                    <th>Ngày đặt</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['ID_order']; ?></td>
                    <td><?php echo e($order['Hoten']); ?></td>
                    <td><?php echo e($order['SDT']); ?></td>
                    <td><?php echo e(truncate($order['DiaChi'], 30)); ?></td>
                    <td><?php echo currency_format($order['Tongtien']); ?></td>
                    <td><?php echo format_date($order['NgayDat']); ?></td>
                    <td>
                        <span class="badge bg-<?php echo ($order['TrangThai'] ?? '') == 'completed' ? 'success' : (($order['TrangThai'] ?? '') == 'cancelled' ? 'danger' : 'warning'); ?>">
                            <?php echo $order['TrangThai'] ?? 'Đang xử lý'; ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?php echo adminUrl('order/detail/' . $order['ID_order']); ?>" class="btn btn-sm btn-info">
                            <i class="fa fa-eye"></i>
                        </a>
                        <button onclick="confirmDelete('<?php echo adminUrl('order/delete/' . $order['ID_order']); ?>')" class="btn btn-sm btn-danger">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include ADMIN_VIEW_PATH . 'layouts/footer.php'; ?>
