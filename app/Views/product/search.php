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
                    <li class="active"><?php echo t('search_result'); ?></li>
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
            <!-- SIDEBAR -->
            <div id="aside" class="col-md-3">
                <div class="aside">
                    <h3 class="aside-title"><?php echo t('categories'); ?></h3>
                    <div class="checkbox-filter">
                        <?php foreach($categories as $cat): ?>
                        <div class="input-checkbox">
                            <a href="<?php echo url('product?category_id=' . $cat['id']); ?>">
                                <?php echo e($cat['tendanhmuc']); ?>
                                <small>(<?php echo $cat['product_count']; ?>)</small>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <!-- /SIDEBAR -->

            <!-- STORE -->
            <div id="store" class="col-md-9">
                <div class="store-filter clearfix">
                    <h3><?php echo t('search_for'); ?>: "<?php echo e($keyword); ?>"</h3>
                    <span class="store-qty"><?php echo $totalProducts; ?> <?php echo t('products'); ?></span>
                </div>

                <div class="row">
                    <?php if(empty($products)): ?>
                    <div class="col-md-12">
                        <p class="text-center"><?php echo t('no_products_found'); ?></p>
                    </div>
                    <?php else: ?>
                    <?php foreach($products as $product): ?>
                    <div class="col-md-4 col-xs-6">
                        <div class="product">
                            <div class="product-img">
                                <img src="<?php echo url('public/img/' . $product['image_name']); ?>" alt="">
                            </div>
                            <div class="product-body">
                                <h3 class="product-name"><a href="<?php echo url('product/detail/' . $product['ID']); ?>"><?php echo e($product['title']); ?></a></h3>
                                <h4 class="product-price"><?php echo currency_format($product['new_price']); ?></h4>
                            </div>
                            <div class="add-to-cart">
                                <button class="add-to-cart-btn" onclick="window.location.href='<?php echo url('cart/add?id=' . $product['ID']); ?>'">
                                    <i class="fa fa-shopping-cart"></i> <?php echo t('add_to_cart'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if($totalPages > 1): ?>
                <div class="store-filter clearfix">
                    <ul class="store-pagination">
                        <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="<?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                            <a href="<?php echo url('product/search?keyword=' . urlencode($keyword) . '&page=' . $i); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                        <?php endfor; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
            <!-- /STORE -->
        </div>
    </div>
</div>
<!-- /SECTION -->

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
