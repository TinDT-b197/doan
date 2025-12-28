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
                    <li class="active"><?php echo t('wishlist'); ?></li>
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
                <h3 class="title"><?php echo t('my_wishlist'); ?></h3>
                
                <?php if(empty($wishlistItems)): ?>
                <div class="text-center" style="padding: 50px;">
                    <i class="fa fa-heart-o" style="font-size: 80px; color: #ccc;"></i>
                    <h3><?php echo t('empty_wishlist'); ?></h3>
                    <p><?php echo t('add_products_wishlist'); ?></p>
                    <a href="<?php echo url('product'); ?>" class="primary-btn"><?php echo t('continue_shopping'); ?></a>
                </div>
                <?php else: ?>
                
                <div class="row">
                    <?php foreach($wishlistItems as $item): ?>
                    <div class="col-md-3 col-xs-6">
                        <div class="product">
                            <div class="product-img">
                                <img src="<?php echo url('public/img/' . $item['image_name']); ?>" alt="">
                                <div class="product-label">
                                    <span class="wishlist-remove" onclick="window.location.href='<?php echo url('wishlist/remove/' . $item['ID']); ?>'">
                                        <i class="fa fa-times"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="product-body">
                                <h3 class="product-name">
                                    <a href="<?php echo url('product/detail/' . $item['ID']); ?>">
                                        <?php echo e($item['title']); ?>
                                    </a>
                                </h3>
                                <h4 class="product-price">
                                    <?php echo currency_format($item['new_price']); ?>
                                    <?php if(isset($item['old_price']) && $item['old_price'] > 0): ?>
                                    <del class="product-old-price"><?php echo currency_format($item['old_price']); ?></del>
                                    <?php endif; ?>
                                </h4>
                            </div>
                            <div class="add-to-cart">
                                <button class="add-to-cart-btn" onclick="window.location.href='<?php echo url('cart/add?id=' . $item['ID']); ?>'">
                                    <i class="fa fa-shopping-cart"></i> <?php echo t('add_to_cart'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<!-- /SECTION -->

<style>
.wishlist-remove {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 30px;
    height: 30px;
    background: #D10024;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
}
.wishlist-remove:hover {
    background: #a3001c;
}
</style>

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
