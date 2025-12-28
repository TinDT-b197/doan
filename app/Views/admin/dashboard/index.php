<?php $pageTitle = 'Dashboard'; ?>
<?php include ADMIN_VIEW_PATH . 'layouts/header.php'; ?>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon bg-primary text-white">
                    <i class="fa fa-users"></i>
                </div>
                <div class="ms-3">
                    <h3><?php echo number_format($totalUsers); ?></h3>
                    <p>Người dùng</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon bg-success text-white">
                    <i class="fa fa-box"></i>
                </div>
                <div class="ms-3">
                    <h3><?php echo number_format($totalProducts); ?></h3>
                    <p>Sản phẩm</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon bg-warning text-white">
                    <i class="fa fa-shopping-bag"></i>
                </div>
                <div class="ms-3">
                    <h3><?php echo number_format($totalOrders); ?></h3>
                    <p>Đơn hàng</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="icon bg-danger text-white">
                    <i class="fa fa-dollar-sign"></i>
                </div>
                <div class="ms-3">
                    <h3><?php echo currency_format($totalRevenue); ?></h3>
                    <p>Doanh thu</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Đơn hàng gần đây</span>
        <a href="<?php echo adminUrl('order'); ?>" class="btn btn-sm btn-primary">Xem tất cả</a>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Mã ĐH</th>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Tổng tiền</th>
                    <th>Ngày đặt</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recentOrders as $order): ?>
                <tr>
                    <td>#<?php echo $order['ID_order']; ?></td>
                    <td><?php echo e($order['Hoten']); ?></td>
                    <td><?php echo e($order['SDT']); ?></td>
                    <td><?php echo currency_format($order['Tongtien']); ?></td>
                    <td><?php echo format_date($order['NgayDat']); ?></td>
                    <td>
                        <span class="badge bg-<?php echo ($order['TrangThai'] ?? '') == 'completed' ? 'success' : 'warning'; ?>">
                            <?php echo $order['TrangThai'] ?? 'Đang xử lý'; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include ADMIN_VIEW_PATH . 'layouts/footer.php'; ?>
