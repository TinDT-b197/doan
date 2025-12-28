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
                    <li class="active"><?php echo e($product['title']); ?></li>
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
            <!-- Product Main Image -->
            <div class="col-md-5 col-md-push-2">
                <div id="product-main-img">
                    <div class="product-preview">
                        <img src="<?php echo url('public/img/' . $product['image_name']); ?>" alt="<?php echo e($product['title']); ?>">
                    </div>
                </div>
            </div>
            <!-- /Product Main Image -->

            <!-- Product Thumb Images -->
            <div class="col-md-2 col-md-pull-5">
                <div id="product-imgs">
                    <div class="product-preview">
                        <img src="<?php echo url('public/img/' . $product['image_name']); ?>" alt="">
                    </div>
                </div>
            </div>
            <!-- /Product Thumb Images -->

            <!-- Product Details -->
            <div class="col-md-5">
                <div class="product-details">
                    <h2 class="product-name"><?php echo e($product['title']); ?></h2>
                    <div>
                        <div class="product-rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-o"></i>
                        </div>
                        <a class="review-link" href="#reviews"><?php echo count($comments); ?> Review(s)</a>
                    </div>
                    <div>
                        <h3 class="product-price">
                            <?php echo currency_format($product['new_price']); ?>
                            <?php if(isset($product['old_price']) && $product['old_price'] > 0): ?>
                            <del class="product-old-price"><?php echo currency_format($product['old_price']); ?></del>
                            <?php endif; ?>
                        </h3>
                        <span class="product-available">
                            <?php echo ($product['amount'] > 0) ? t('in_stock') : t('out_of_stock'); ?>
                        </span>
                    </div>
                    <p><?php echo nl2br(e($product['description'] ?? '')); ?></p>

                    <div class="add-to-cart">
                        <form action="<?php echo url('cart/add'); ?>" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['ID']; ?>">
                            <div class="qty-label">
                                <?php echo t('quantity'); ?>:
                                <div class="input-number">
                                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['amount']; ?>">
                                    <span class="qty-up">+</span>
                                    <span class="qty-down">-</span>
                                </div>
                            </div>
                            <button type="submit" class="add-to-cart-btn">
                                <i class="fa fa-shopping-cart"></i> <?php echo t('add_to_cart'); ?>
                            </button>
                        </form>
                    </div>

                    <ul class="product-btns">
                        <li>
                            <a href="<?php echo url('wishlist/add/' . $product['ID']); ?>">
                                <i class="fa fa-heart-o"></i> <?php echo t('add_to_wishlist'); ?>
                            </a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-exchange"></i> <?php echo t('add_to_compare'); ?></a>
                        </li>
                    </ul>

                    <ul class="product-links">
                        <li><?php echo t('category'); ?>:</li>
                        <li><a href="<?php echo url('product?category_id=' . $product['category_id']); ?>">Category</a></li>
                    </ul>

                    <ul class="product-links">
                        <li>Share:</li>
                        <li>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(url('product/detail/' . $product['ID'])); ?>" target="_blank" title="Share on Facebook">
                                <i class="fa fa-facebook"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(url('product/detail/' . $product['ID'])); ?>&text=<?php echo urlencode($product['title']); ?>" target="_blank" title="Share on Twitter">
                                <i class="fa fa-twitter"></i>
                            </a>
                        </li>
                        <li>
                            <a href="https://plus.google.com/share?url=<?php echo urlencode(url('product/detail/' . $product['ID'])); ?>" target="_blank" title="Share on Google Plus">
                                <i class="fa fa-google-plus"></i>
                            </a>
                        </li>
                        <li>
                            <a href="mailto:?subject=<?php echo urlencode($product['title']); ?>&body=<?php echo urlencode(url('product/detail/' . $product['ID'])); ?>" title="Share via Email">
                                <i class="fa fa-envelope"></i>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- /Product Details -->

            <!-- Product Tab -->
            <div class="col-md-12">
                <div id="product-tab">
                    <ul class="tab-nav">
                        <li class="active"><a data-toggle="tab" href="#tab1">Description</a></li>
                        <li><a data-toggle="tab" href="#tab3">Reviews (<?php echo count($comments); ?>)</a></li>
                    </ul>
                    <div class="tab-content">
                        <div id="tab1" class="tab-pane fade in active">
                            <div class="row">
                                <div class="col-md-12">
                                    <p><?php echo nl2br(e($product['description'] ?? 'No description available.')); ?></p>
                                </div>
                            </div>
                        </div>
                        <div id="tab3" class="tab-pane fade in" id="reviews">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div id="reviews">
                                                <ul class="reviews">
                                                    <?php foreach($comments as $comment): ?>
                                                    <li>
                                                        <div class="review-heading">
                                                            <h5 class="name"><?php echo e($comment['username'] ?? 'Anonymous'); ?></h5>
                                                            <p class="date"><?php echo format_date($comment['created_at'] ?? date('Y-m-d')); ?></p>
                                                            <div class="review-rating">
                                                                <?php for($i = 1; $i <= 5; $i++): ?>
                                                                <i class="fa fa-star<?php echo ($i <= ($comment['rating'] ?? 5)) ? '' : '-o'; ?>"></i>
                                                                <?php endfor; ?>
                                                            </div>
                                                        </div>
                                                        <div class="review-body">
                                                            <p><?php echo e($comment['content']); ?></p>
                                                        </div>
                                                    </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div id="review-form">
                                        <form class="review-form" action="<?php echo url('product/addComment'); ?>" method="POST">
                                            <input type="hidden" name="product_id" value="<?php echo $product['ID']; ?>">
                                            <textarea class="input" name="content" placeholder="Your Review" required></textarea>
                                            <div class="input-rating">
                                                <span>Your Rating: </span>
                                                <div class="stars">
                                                    <input id="star5" name="rating" value="5" type="radio" checked><label for="star5"></label>
                                                    <input id="star4" name="rating" value="4" type="radio"><label for="star4"></label>
                                                    <input id="star3" name="rating" value="3" type="radio"><label for="star3"></label>
                                                    <input id="star2" name="rating" value="2" type="radio"><label for="star2"></label>
                                                    <input id="star1" name="rating" value="1" type="radio"><label for="star1"></label>
                                                </div>
                                            </div>
                                            <button class="primary-btn" type="submit">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Product Tab -->
        </div>
    </div>
</div>
<!-- /SECTION -->

<!-- SECTION - Related Products -->
<?php if(!empty($relatedProducts)): ?>
<div class="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="section-title text-center">
                    <h3 class="title">Related Products</h3>
                </div>
            </div>
            <?php foreach($relatedProducts as $related): ?>
            <div class="col-md-3 col-xs-6">
                <div class="product">
                    <div class="product-img">
                        <img src="<?php echo url('public/img/' . $related['image_name']); ?>" alt="">
                    </div>
                    <div class="product-body">
                        <h3 class="product-name"><a href="<?php echo url('product/detail/' . $related['ID']); ?>"><?php echo e($related['title']); ?></a></h3>
                        <h4 class="product-price"><?php echo currency_format($related['new_price']); ?></h4>
                    </div>
                    <div class="add-to-cart">
                        <button class="add-to-cart-btn" onclick="window.location.href='<?php echo url('cart/add?id=' . $related['ID']); ?>'">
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

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
