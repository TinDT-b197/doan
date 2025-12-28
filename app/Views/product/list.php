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
                    <?php if(isset($currentCategory)): ?>
                    <li class="active"><?php echo e($currentCategory['tendanhmuc']); ?></li>
                    <?php else: ?>
                    <li class="active"><?php echo t('products'); ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- /BREADCRUMB -->

<?php 
// Build query string helper - declare as global so function can access
global $currentCategoryId, $currentSort, $currentMinPrice, $currentMaxPrice;
$currentMinPrice = isset($minPrice) ? $minPrice : '';
$currentMaxPrice = isset($maxPrice) ? $maxPrice : '';
$currentSort = isset($sortOrder) ? $sortOrder : 'default';
$currentCategoryId = isset($currentCategoryId) ? $currentCategoryId : '';

function buildFilterUrl($params = []) {
    global $currentCategoryId, $currentSort, $currentMinPrice, $currentMaxPrice;
    $query = [];
    
    // Category
    $catId = isset($params['category_id']) ? $params['category_id'] : $currentCategoryId;
    if ($catId) $query['category_id'] = $catId;
    
    // Price
    $minP = isset($params['min_price']) ? $params['min_price'] : $currentMinPrice;
    $maxP = isset($params['max_price']) ? $params['max_price'] : $currentMaxPrice;
    if ($minP) $query['min_price'] = $minP;
    if ($maxP) $query['max_price'] = $maxP;
    
    // Sort - always use the passed sort or current sort
    $sort = isset($params['sort']) ? $params['sort'] : $currentSort;
    if ($sort && $sort != 'default') $query['sort'] = $sort;
    
    // Page
    if (isset($params['page']) && $params['page'] > 1) $query['page'] = $params['page'];
    
    return url('product' . (count($query) > 0 ? '?' . http_build_query($query) : ''));
}
?>

<!-- SECTION -->
<div class="section">
    <div class="container">
        <div class="row">
            <!-- SIDEBAR -->
            <div id="aside" class="col-md-3">
                <!-- Categories -->
                <div class="aside">
                    <h3 class="aside-title"><?php echo t('categories'); ?></h3>
                    <div class="checkbox-filter">
                        <div class="input-checkbox">
                            <a href="<?php echo url('product'); ?>" 
                               style="color: <?php echo empty($currentCategoryId) ? '#D10024' : '#333'; ?>">
                                <?php echo t('all_categories'); ?>
                            </a>
                        </div>
                        <?php foreach($categories as $cat): ?>
                        <div class="input-checkbox">
                            <a href="<?php echo buildFilterUrl(['category_id' => $cat['id'], 'min_price' => '', 'max_price' => '']); ?>" 
                               class="<?php echo ($currentCategoryId == $cat['id']) ? 'active' : ''; ?>"
                               style="color: <?php echo ($currentCategoryId == $cat['id']) ? '#D10024' : '#333'; ?>">
                                <?php echo e($cat['tendanhmuc']); ?>
                                <small>(<?php echo $cat['product_count'] ?? 0; ?>)</small>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <!-- /Categories -->
                <!-- /Price Filter -->

                <!-- Quick Price Filter -->
                <div class="aside">
                    <h3 class="aside-title"><?php echo t('quick_price_filter'); ?></h3>
                    <div class="checkbox-filter">
                        <div class="input-checkbox">
                            <a href="<?php echo buildFilterUrl(['min_price' => '', 'max_price' => 5000000]); ?>"
                               style="color: <?php echo ($currentMaxPrice == 5000000 && empty($currentMinPrice)) ? '#D10024' : '#333'; ?>">
                                Dưới 5 triệu
                            </a>
                        </div>
                        <div class="input-checkbox">
                            <a href="<?php echo buildFilterUrl(['min_price' => 5000000, 'max_price' => 10000000]); ?>"
                               style="color: <?php echo ($currentMinPrice == 5000000 && $currentMaxPrice == 10000000) ? '#D10024' : '#333'; ?>">
                                5 - 10 triệu
                            </a>
                        </div>
                        <div class="input-checkbox">
                            <a href="<?php echo buildFilterUrl(['min_price' => 10000000, 'max_price' => 20000000]); ?>"
                               style="color: <?php echo ($currentMinPrice == 10000000 && $currentMaxPrice == 20000000) ? '#D10024' : '#333'; ?>">
                                10 - 20 triệu
                            </a>
                        </div>
                        <div class="input-checkbox">
                            <a href="<?php echo buildFilterUrl(['min_price' => 20000000, 'max_price' => '']); ?>"
                               style="color: <?php echo ($currentMinPrice == 20000000 && empty($currentMaxPrice)) ? '#D10024' : '#333'; ?>">
                                Trên 20 triệu
                            </a>
                        </div>
                        <?php if($currentMinPrice || $currentMaxPrice): ?>
                        <div class="input-checkbox" style="margin-top: 10px;">
                            <a href="<?php echo buildFilterUrl(['min_price' => '', 'max_price' => '']); ?>" style="color: #D10024;">
                                <i class="fa fa-times"></i> Xóa bộ lọc giá
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- /Quick Price Filter -->
            </div>
            <!-- /SIDEBAR -->

            <!-- STORE -->
            <div id="store" class="col-md-9">
                <!-- Store top -->
                <div class="store-filter clearfix">
                    <div class="store-sort">
                        <label><?php echo t('sort_by'); ?>:</label>
                        <select class="input-select" onchange="window.location.href=this.value">
                            <option value="<?php echo buildFilterUrl(['sort' => 'default', 'page' => 1]); ?>" <?php echo ($currentSort == 'default' || empty($currentSort)) ? 'selected' : ''; ?>>
                                <?php echo t('default'); ?>
                            </option>
                            <option value="<?php echo buildFilterUrl(['sort' => 'price_asc', 'page' => 1]); ?>" <?php echo ($currentSort == 'price_asc') ? 'selected' : ''; ?>>
                                <?php echo t('price_low_high'); ?>
                            </option>
                            <option value="<?php echo buildFilterUrl(['sort' => 'price_desc', 'page' => 1]); ?>" <?php echo ($currentSort == 'price_desc') ? 'selected' : ''; ?>>
                                <?php echo t('price_high_low'); ?>
                            </option>
                            <option value="<?php echo buildFilterUrl(['sort' => 'name_asc', 'page' => 1]); ?>" <?php echo ($currentSort == 'name_asc') ? 'selected' : ''; ?>>
                                <?php echo t('name_asc'); ?>
                            </option>
                            <option value="<?php echo buildFilterUrl(['sort' => 'name_desc', 'page' => 1]); ?>" <?php echo ($currentSort == 'name_desc') ? 'selected' : ''; ?>>
                                <?php echo t('name_desc'); ?>
                            </option>
                        </select>
                    </div>
                    <span class="store-qty"><?php echo t('showing'); ?> <?php echo count($products); ?>/<?php echo $totalProducts; ?> <?php echo t('products'); ?></span>
                </div>
                <!-- /Store top -->

                <!-- Products -->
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
                                <img src="<?php echo url('public/img/' . $product['image_name']); ?>" alt="<?php echo e($product['title']); ?>">
                                <div class="product-label">
                                    <?php if(isset($product['old_price']) && $product['old_price'] > $product['new_price']): ?>
                                    <span class="sale">-<?php echo round((($product['old_price'] - $product['new_price']) / $product['old_price']) * 100); ?>%</span>
                                    <?php endif; ?>
                                </div>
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
                                <div class="product-btns">
                                    <button class="add-to-wishlist" onclick="window.location.href='<?php echo url('wishlist/add/' . $product['ID']); ?>'">
                                        <i class="fa fa-heart-o"></i><span class="tooltipp"><?php echo t('add_to_wishlist'); ?></span>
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
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <!-- /Products -->

                <!-- Pagination -->
                <?php if($totalPages > 1): ?>
                <div class="store-filter clearfix">
                    <ul class="store-pagination">
                        <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="<?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                            <a href="<?php echo buildFilterUrl(['page' => $i]); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                        <?php endfor; ?>
                        <?php if($currentPage < $totalPages): ?>
                        <li>
                            <a href="<?php echo buildFilterUrl(['page' => ($currentPage + 1)]); ?>">
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <?php endif; ?>
                <!-- /Pagination -->
            </div>
            <!-- /STORE -->
        </div>
    </div>
</div>
<!-- /SECTION -->

<script>
function filterByPrice() {
    var minPrice = document.getElementById('price-min').value;
    var maxPrice = document.getElementById('price-max').value;
    var categoryId = '<?php echo $currentCategoryId; ?>';
    var sort = '<?php echo $currentSort; ?>';
    
    var url = '<?php echo url('product'); ?>?';
    if (categoryId) url += 'category_id=' + categoryId + '&';
    if (minPrice) url += 'min_price=' + minPrice + '&';
    if (maxPrice) url += 'max_price=' + maxPrice + '&';
    if (sort && sort != 'default') url += 'sort=' + sort;
    
    window.location.href = url;
}
</script>

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
