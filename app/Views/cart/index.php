<?php include VIEW_PATH . 'layouts/header.php'; ?>
<?php include VIEW_PATH . 'layouts/topheader.php'; ?>
<?php include VIEW_PATH . 'layouts/navigation.php'; ?>

<!-- BREADCRUMB -->
<div id="breadcrumb" class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <ul class="breadcrumb-tree">
                    <li><a href="<?php echo url(''); ?>"><?php echo t('home'); ?></a></li>
                    <li class="active"><?php echo t('shopping_cart'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /BREADCRUMB -->

<!-- SECTION -->
<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h3 class="title"><?php echo t('shopping_cart'); ?></h3>
                
                <?php if(isset($error) && $error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if(isset($success) && $success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if(empty($cartItems)): ?>
                <div class="text-center" style="padding: 50px;">
                    <i class="fa fa-shopping-cart" style="font-size: 80px; color: #ccc;"></i>
                    <h3>Giỏ hàng trống</h3>
                    <p>Hãy thêm sản phẩm vào giỏ hàng!</p>
                    <a href="<?php echo url('product'); ?>" class="primary-btn"><?php echo t('continue_shopping'); ?></a>
                </div>
                <?php else: ?>
                
                <form action="<?php echo url('cart/update'); ?>" method="POST">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th><?php echo t('stt'); ?></th>
                                <th><?php echo t('image'); ?></th>
                                <th><?php echo t('product_name'); ?></th>
                                <th><?php echo t('price'); ?></th>
                                <th><?php echo t('quantity'); ?></th>
                                <th><?php echo t('subtotal'); ?></th>
                                <th><?php echo t('delete'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $stt = 1; foreach($cartItems as $item): ?>
                            <tr>
                                <td><?php echo $stt++; ?></td>
                                <td>
                                    <img src="<?php echo url('public/img/' . $item['image_name']); ?>" alt="" style="width: 80px;">
                                </td>
                                <td>
                                    <a href="<?php echo url('product/detail/' . $item['ID']); ?>">
                                        <?php echo e($item['title']); ?>
                                    </a>
                                </td>
                                <td><?php echo currency_format($item['new_price']); ?></td>
                                <td>
                                    <input type="number" name="quantity[<?php echo $item['ID']; ?>]" 
                                           value="<?php echo $item['cart_quantity']; ?>" 
                                           min="0" max="<?php echo $item['amount']; ?>" 
                                           class="form-control" style="width: 80px;">
                                </td>
                                <td><?php echo currency_format($item['subtotal']); ?></td>
                                <td>
                                    <a href="<?php echo url('cart/remove/' . $item['ID']); ?>" class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right"><strong><?php echo t('total'); ?>:</strong></td>
                                <td colspan="2"><strong><?php echo currency_format($total); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <a href="<?php echo url('product'); ?>" class="btn btn-default">
                                <i class="fa fa-arrow-left"></i> <?php echo t('continue_shopping'); ?>
                            </a>
                        </div>
                        <div class="col-md-6 text-right">
                            <button type="submit" class="btn btn-warning">
                                <i class="fa fa-refresh"></i> <?php echo t('update'); ?>
                            </button>
                            <a href="<?php echo url('cart/checkout'); ?>" class="btn btn-primary">
                                <?php echo t('place_order'); ?> <i class="fa fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </form>
                
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<!-- /SECTION -->

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
