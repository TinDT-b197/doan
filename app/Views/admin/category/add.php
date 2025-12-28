<?php $pageTitle = 'Thêm danh mục'; ?>
<?php include ADMIN_VIEW_PATH . 'layouts/header.php'; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Thêm danh mục mới</span>
        <a href="<?php echo adminUrl('category'); ?>" class="btn btn-secondary btn-sm">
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
        
        <form action="<?php echo adminUrl('category/add'); ?>" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tên danh mục *</label>
                        <input type="text" name="tendanhmuc" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Hình ảnh</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> Lưu danh mục
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include ADMIN_VIEW_PATH . 'layouts/footer.php'; ?>
