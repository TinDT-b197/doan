<?php include VIEW_PATH . 'layouts/header.php'; ?>
<?php include VIEW_PATH . 'layouts/topheader.php'; ?>
<?php include VIEW_PATH . 'layouts/navigation.php'; ?>

<!-- SECTION - Categories -->
<div class="section">
    <div class="container">
        <div class="row">
            <?php foreach($categories as $category): ?>
            <div class="col-md-4 col-xs-6">
                <div class="shop">
                    <div class="shop-img">
                        <img src="<?php echo url('public/img/' . $category['image_name']); ?>" alt="<?php echo e($category['tendanhmuc']); ?>">
                    </div>
                    <div class="shop-body">
                        <h3><?php echo e($category['tendanhmuc']); ?><br><?php echo t('collection'); ?></h3>
                        <a href="<?php echo url('product?category_id=' . $category['id']); ?>" class="cta-btn">
                            <?php echo t('shop_now'); ?> <i class="fa fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- /SECTION -->

<!-- SECTION - New Products -->
<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title"><?php echo t('new_products'); ?></h3>
                    <div class="section-nav">
                        <ul class="section-tab-nav tab-nav">
                            <?php foreach($allCategories as $cat): ?>
                            <li class="<?php echo ($currentCategoryId == $cat['id']) ? 'active' : ''; ?>">
                                <a href="<?php echo url('public/?category_id=' . $cat['id']); ?>">
                                    <?php echo e($cat['tendanhmuc']); ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="row">
                    <div class="products-tabs">
                        <div id="tab1" class="tab-pane active">
                            <div class="products-slick" data-nav="#slick-nav-1">
                                <?php foreach($products as $product): ?>
                                <div class="product">
                                    <div class="product-img">
                                        <img src="<?php echo url('public/img/' . $product['image_name']); ?>" alt="<?php echo e($product['title']); ?>">
                                        <div class="product-label">
                                            <?php if(isset($product['old_price']) && $product['old_price'] > $product['new_price']): ?>
                                            <span class="sale">-<?php echo round((($product['old_price'] - $product['new_price']) / $product['old_price']) * 100); ?>%</span>
                                            <?php endif; ?>
                                            <span class="new">NEW</span>
                                        </div>
                                    </div>
                                    <div class="product-body">
                                        <p class="product-category"><?php echo isset($product['category_name']) ? e($product['category_name']) : ''; ?></p>
                                        <h3 class="product-name"><a href="<?php echo url('product/detail/' . $product['ID']); ?>"><?php echo e($product['title']); ?></a></h3>
                                        <h4 class="product-price">
                                            <?php echo currency_format($product['new_price']); ?>
                                            <?php if(isset($product['old_price']) && $product['old_price'] > 0): ?>
                                            <del class="product-old-price"><?php echo currency_format($product['old_price']); ?></del>
                                            <?php endif; ?>
                                        </h4>
                                        <div class="product-rating">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-o"></i>
                                        </div>
                                        <div class="product-btns">
                                            <button class="add-to-wishlist" onclick="window.location.href='<?php echo url('wishlist/add/' . $product['ID']); ?>'">
                                                <i class="fa fa-heart-o"></i><span class="tooltipp"><?php echo t('add_to_wishlist'); ?></span>
                                            </button>
                                            <button class="add-to-compare">
                                                <i class="fa fa-exchange"></i><span class="tooltipp"><?php echo t('add_to_compare'); ?></span>
                                            </button>
                                            <button class="quick-view" onclick="window.location.href='<?php echo url('product/detail/' . $product['ID']); ?>'">
                                                <i class="fa fa-eye"></i><span class="tooltipp"><?php echo t('quick_view'); ?></span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="add-to-cart">
                                        <button class="add-to-cart-btn" onclick="window.location.href='<?php echo url('cart/add?id=' . $product['ID']); ?>'">
                                            <i class="fa fa-shopping-cart"></i> <?php echo t('add_to_cart'); ?>
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <div id="slick-nav-1" class="products-slick-nav"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /SECTION -->

<!-- SECTION - Featured Products -->
<?php if(!empty($featuredProducts)): ?>
<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title"><?php echo t('featured_products'); ?></h3>
                </div>
            </div>
            
            <?php foreach($featuredProducts as $product): ?>
            <div class="col-md-3 col-xs-6">
                <div class="product">
                    <div class="product-img">
                        <img src="<?php echo url('public/img/' . $product['image_name']); ?>" alt="<?php echo e($product['title']); ?>">
                    </div>
                    <div class="product-body">
                        <h3 class="product-name"><a href="<?php echo url('product/detail/' . $product['ID']); ?>"><?php echo e($product['title']); ?></a></h3>
                        <h4 class="product-price">
                            <?php echo currency_format($product['new_price']); ?>
                            <?php if(isset($product['old_price']) && $product['old_price'] > 0): ?>
                            <del class="product-old-price"><?php echo currency_format($product['old_price']); ?></del>
                            <?php endif; ?>
                        </h4>
                        <div class="product-rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-o"></i>
                        </div>
                    </div>
                    <div class="add-to-cart">
                        <button class="add-to-cart-btn" onclick="window.location.href='<?php echo url('cart/add?id=' . $product['ID']); ?>'">
                            <i class="fa fa-shopping-cart"></i> <?php echo t('add_to_cart'); ?>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>
<!-- /SECTION -->

<!-- SECTION - Top Selling -->
<?php if(!empty($topSelling)): ?>
<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title"><?php echo t('top_selling'); ?></h3>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="row">
                    <div class="products-slick" data-nav="#slick-nav-2">
                        <?php foreach($topSelling as $product): ?>
                        <div class="product">
                            <div class="product-img">
                                <img src="<?php echo url('public/img/' . $product['image_name']); ?>" alt="<?php echo e($product['title']); ?>">
                            </div>
                            <div class="product-body">
                                <h3 class="product-name"><a href="<?php echo url('product/detail/' . $product['ID']); ?>"><?php echo e($product['title']); ?></a></h3>
                                <h4 class="product-price"><?php echo currency_format($product['new_price']); ?></h4>
                                <p class="product-sold"><?php echo t('sold'); ?>: <?php echo $product['sold']; ?></p>
                            </div>
                            <div class="add-to-cart">
                                <button class="add-to-cart-btn" onclick="window.location.href='<?php echo url('cart/add?id=' . $product['ID']); ?>'">
                                    <i class="fa fa-shopping-cart"></i> <?php echo t('add_to_cart'); ?>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div id="slick-nav-2" class="products-slick-nav"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<!-- /SECTION -->

<!-- NEWSLETTER -->
<div id="newsletter" class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="newsletter">
                    <p><?php echo t('newsletter_text'); ?></p>
                    <form>
                        <input class="input" type="email" placeholder="<?php echo t('enter_your_email'); ?>">
                        <button class="newsletter-btn"><i class="fa fa-envelope"></i> <?php echo t('subscribe'); ?></button>
                    </form>
                    <ul class="newsletter-follow">
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                        <li><a href="#"><i class="fa fa-pinterest"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /NEWSLETTER -->

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
