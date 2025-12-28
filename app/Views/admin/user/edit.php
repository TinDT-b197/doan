<?php $pageTitle = 'Sửa người dùng'; ?>
<?php include ADMIN_VIEW_PATH . 'layouts/header.php'; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Sửa người dùng: <?php echo e($user['username']); ?></span>
        <a href="<?php echo adminUrl('user'); ?>" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Quay lại
        </a>
    </div>
    <div class="card-body">
        <?php if(!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if(!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form action="<?php echo adminUrl('user/edit/' . $user['ID']); ?>" method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tên người dùng *</label>
                        <input type="text" name="username" class="form-control" value="<?php echo e($user['username']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="<?php echo e($user['email']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Điện thoại</label>
                        <input type="tel" name="phone" class="form-control" value="<?php echo e($user['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu mới (để trống nếu không đổi)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Cập nhật người dùng
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include ADMIN_VIEW_PATH . 'layouts/footer.php'; ?>
