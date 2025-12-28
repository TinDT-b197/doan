<?php
$db = Database::getInstance();
$menuCategories = $db->fetchAll($db->query("SELECT * FROM danhmuc_info ORDER BY id ASC"));
?>
<nav id="navigation">
    <div class="container">
        <div id="responsive-nav">
            <ul class="main-nav nav navbar-nav">
                <li class="<?php echo (!isset($currentCategoryId) || empty($currentCategoryId)) ? 'active' : ''; ?>">
                    <a href="<?php echo url('home'); ?>"><?php echo t('home'); ?></a>
                </li>
                <?php foreach($menuCategories as $cat): ?>
                <li class="<?php echo (isset($currentCategoryId) && $currentCategoryId == $cat['id']) ? 'active' : ''; ?>">
                    <a href="<?php echo url('product?category_id=' . $cat['id']); ?>">
                        <?php
                            $lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'vi';
                            echo ($lang == 'en' && !empty($cat['tendanhmuc_en'])) ? $cat['tendanhmuc_en'] : $cat['tendanhmuc'];
                        ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>
