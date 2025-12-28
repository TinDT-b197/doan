<?php $pageTitle = 'Quản lý người dùng'; ?>
<?php include ADMIN_VIEW_PATH . 'layouts/header.php'; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Danh sách người dùng</span>
        <a href="<?php echo adminUrl('user/add'); ?>" class="btn btn-primary btn-sm">
            <i class="fa fa-plus"></i> Thêm người dùng
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên người dùng</th>
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?php echo $user['ID']; ?></td>
                    <td><?php echo e($user['username']); ?></td>
                    <td><?php echo e($user['email']); ?></td>
                    <td><?php echo e($user['phone'] ?? 'N/A'); ?></td>
                    <td>
                        <a href="<?php echo adminUrl('user/edit/' . $user['ID']); ?>" class="btn btn-sm btn-warning">
                            <i class="fa fa-edit"></i>
                        </a>
                        <button onclick="confirmDelete('<?php echo adminUrl('user/delete/' . $user['ID']); ?>')" class="btn btn-sm btn-danger">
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
