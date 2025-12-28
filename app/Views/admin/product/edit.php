<?php $pageTitle = 'Sửa sản phẩm'; ?>
<?php include ADMIN_VIEW_PATH . 'layouts/header.php'; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Sửa sản phẩm: <?php echo e($product['title']); ?></span>
        <a href="<?php echo adminUrl('product'); ?>" class="btn btn-secondary btn-sm">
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
        
        <form action="<?php echo adminUrl('product/edit/' . $product['ID']); ?>" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Tên sản phẩm *</label>
                        <input type="text" name="title" class="form-control" value="<?php echo e($product['title']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mô tả</label>
                        <textarea name="description" class="form-control" rows="5"><?php echo e($product['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Giá cũ</label>
                                <input type="number" name="old_price" class="form-control" value="<?php echo $product['old_price']; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Giá mới *</label>
                                <input type="number" name="new_price" class="form-control" value="<?php echo $product['new_price']; ?>" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">Ảnh hiện tại</label>
                        <div>
                            <img src="<?php echo url('public/img/' . $product['image_name']); ?>" 
                                 alt="" style="max-width: 100%; border-radius: 5px;">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Danh mục *</label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo e($cat['tendanhmuc']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Số lượng</label>
                        <input type="number" name="amount" class="form-control" value="<?php echo $product['amount']; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Đổi hình ảnh</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="featured" value="1" class="form-check-input" id="featured" 
                                   <?php echo ($product['featured'] ?? 0) == 1 ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="featured">Sản phẩm nổi bật</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-save"></i> Cập nhật sản phẩm
            </button>
        </form>
    </div>
</div>

<?php include ADMIN_VIEW_PATH . 'layouts/footer.php'; ?>
