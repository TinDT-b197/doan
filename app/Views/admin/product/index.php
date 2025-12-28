<?php $pageTitle = 'Quản lý sản phẩm'; ?>
<?php include ADMIN_VIEW_PATH . 'layouts/header.php'; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Danh sách sản phẩm</span>
        <a href="<?php echo adminUrl('product/add'); ?>" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Thêm sản phẩm
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Đã bán</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($products as $product): ?>
                <tr>
                    <td><?php echo $product['ID']; ?></td>
                    <td>
                        <img src="<?php echo url('public/img/' . $product['image_name']); ?>" 
                             alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                    </td>
                    <td><?php echo e($product['title']); ?></td>
                    <td>
                        <?php echo currency_format($product['new_price']); ?>
                        <?php if($product['old_price'] > 0): ?>
                        <br><small class="text-muted"><del><?php echo currency_format($product['old_price']); ?></del></small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $product['amount']; ?></td>
                    <td><?php echo $product['sold']; ?></td>
                    <td>
                        <a href="<?php echo adminUrl('product/edit/' . $product['ID']); ?>" class="btn btn-sm btn-warning">
                            <i class="fa fa-edit"></i>
                        </a>
                        <button onclick="confirmDelete('<?php echo adminUrl('product/delete/' . $product['ID']); ?>')" class="btn btn-sm btn-danger">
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
