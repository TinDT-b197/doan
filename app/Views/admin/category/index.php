<?php $pageTitle = 'Quản lý danh mục'; ?>
<?php include ADMIN_VIEW_PATH . 'layouts/header.php'; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Danh sách danh mục</span>
        <a href="<?php echo adminUrl('category/add'); ?>" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Thêm danh mục
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên danh mục</th>
                    <th>Số sản phẩm</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categories as $category): ?>
                <tr>
                    <td><?php echo $category['id']; ?></td>
                    <td>
                        <?php if(!empty($category['image_name'])): ?>
                        <img src="<?php echo url('public/img/' . $category['image_name']); ?>" 
                             alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                        <?php else: ?>
                        <span class="text-muted">No image</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($category['tendanhmuc']); ?></td>
                    <td><?php echo $category['product_count']; ?></td>
                    <td>
                        <a href="<?php echo adminUrl('category/edit/' . $category['id']); ?>" class="btn btn-sm btn-warning">
                            <i class="fa fa-edit"></i>
                        </a>
                        <button onclick="confirmDelete('<?php echo adminUrl('category/delete/' . $category['id']); ?>')" class="btn btn-sm btn-danger">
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
