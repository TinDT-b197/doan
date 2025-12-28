<?php
$currentCurrency = isset($_SESSION['currency']) ? $_SESSION['currency'] : 'VND';
$currentLang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'vi';
?>
<header>
    <!-- TOP HEADER -->
    <div id="top-header">
        <div class="container">
            <ul class="header-links pull-left">
                <li><a href="#"><i class="fa fa-phone"></i> +84-364-200-565</a></li>
                <li><a href="#"><i class="fa fa-envelope-o"></i> electro@gmail.com</a></li>
                <li><a href="#"><i class="fa fa-map-marker"></i> ĐÀ NẴNG</a></li>
            </ul>
            <ul class="header-links pull-right">
                <li>
                    <a href="<?php echo url('home/currency/' . ($currentCurrency == 'VND' ? 'USD' : 'VND')); ?>">
                        <i class="fa fa-dollar"></i> <?php echo $currentCurrency; ?>
                    </a>
                </li>
                <li>
                    <a href="<?php echo url('home/language/' . ($currentLang == 'vi' ? 'en' : 'vi')); ?>">
                        <i class="fa fa-globe"></i> <?php echo strtoupper($currentLang); ?>
                    </a>
                </li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="<?php echo url('user/profile'); ?>"><i class="fa fa-user-o"></i> <?php echo isset($_SESSION['name_user']) ? $_SESSION['name_user'] : ''; ?></a></li>
                    <li><a href="<?php echo url('user/logout'); ?>"><?php echo t('logout'); ?></a></li>
                <?php else: ?>
                    <li><a href="<?php echo url('user/login'); ?>"><?php echo t('login'); ?></a></li>
                    <li><a href="<?php echo url('user/register'); ?>"><?php echo t('register'); ?></a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <!-- /TOP HEADER -->

    <!-- MAIN HEADER -->
    <div id="header">
        <div class="container">
            <div class="row">
                <!-- LOGO -->
                <div class="col-md-3">
                    <div class="header-logo">
                        <a href="<?php echo url('home'); ?>" class="logo">
                            <img src="<?php echo url('public/img/logo.png'); ?>" alt="Electro">
                        </a>
                    </div>
                </div>
                <!-- /LOGO -->

                <!-- SEARCH BAR -->
                <div class="col-md-6">
                    <div class="header-search">
                        <form action="<?php echo url('product/search'); ?>" method="GET">
                            <select class="input-select" name="category_id">
                                <option value=""><?php echo t('all_categories'); ?></option>
                                <?php 
                                $db = Database::getInstance();
                                $cats = $db->fetchAll($db->query("SELECT * FROM danhmuc_info"));
                                foreach($cats as $cat): 
                                ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['tendanhmuc']; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input class="input" name="keyword" placeholder="<?php echo t('search'); ?>..." value="<?php echo isset($_GET['keyword']) ? e($_GET['keyword']) : ''; ?>">
                            <button type="submit" class="search-btn"><?php echo t('search'); ?></button>
                        </form>
                    </div>
                </div>
                <!-- /SEARCH BAR -->

                <!-- ACCOUNT -->
                <div class="col-md-3 clearfix">
                    <div class="header-ctn">
                        <!-- Wishlist -->
                        <div>
                            <a href="<?php echo url('wishlist'); ?>">
                                <i class="fa fa-heart-o"></i>
                                <span><?php echo t('wishlist'); ?></span>
                            </a>
                        </div>
                        <!-- /Wishlist -->

                        <!-- Cart -->
                        <div>
                            <a href="<?php echo url('cart'); ?>">
                                <i class="fa fa-shopping-cart"></i>
                                <span><?php echo t('shopping_cart'); ?></span>
                            </a>
                        </div>
                        <!-- /Cart -->

                        <!-- Menu Toggle -->
                        <div class="menu-toggle">
                            <a href="#">
                                <i class="fa fa-bars"></i>
                                <span>Menu</span>
                            </a>
                        </div>
                        <!-- /Menu Toggle -->
                    </div>
                </div>
                <!-- /ACCOUNT -->
            </div>
        </div>
    </div>
    <!-- /MAIN HEADER -->
</header>