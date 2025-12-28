<?php include VIEW_PATH . 'layouts/header.php'; ?>
<?php include VIEW_PATH . 'layouts/topheader.php'; ?>
<?php include VIEW_PATH . 'layouts/navigation.php'; ?>

<style>
.profile-section { padding: 50px 0; }
.profile-sidebar { background: #f5f5f5; padding: 20px; border-radius: 5px; }
.profile-sidebar .user-info { text-align: center; margin-bottom: 20px; }
.profile-sidebar .user-info i { font-size: 60px; color: #D10024; }
.profile-sidebar .user-info h4 { margin-top: 10px; }
.profile-sidebar .nav-tabs { border: none; }
.profile-sidebar .nav-tabs li { display: block; margin-bottom: 5px; }
.profile-sidebar .nav-tabs li a { 
    display: block; padding: 12px 15px; color: #333; 
    border: none; border-radius: 4px; transition: all 0.3s;
}
.profile-sidebar .nav-tabs li a:hover,
.profile-sidebar .nav-tabs li.active a { background: #D10024; color: #fff; }
.profile-content { background: #fff; padding: 30px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
.profile-content h3 { color: #D10024; margin-bottom: 20px; }
.form-group { margin-bottom: 20px; }
.form-group label { font-weight: 600; margin-bottom: 8px; display: block; }
.form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
</style>

<!-- SECTION -->
<div class="section profile-section">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="profile-sidebar">
                    <div class="user-info">
                        <i class="fa fa-user-circle"></i>
                        <h4><?php echo e($user['username']); ?></h4>
                        <p><?php echo e($user['Email']); ?></p>
                    </div>
                    <ul class="nav nav-tabs">
                        <li class="active"><a data-toggle="tab" href="#account"><?php echo t('account_info'); ?></a></li>
                        <li><a data-toggle="tab" href="#password"><?php echo t('change_password'); ?></a></li>
                        <li><a data-toggle="tab" href="#orders"><?php echo t('my_orders'); ?></a></li>
                        <li><a href="<?php echo url('user/logout'); ?>"><?php echo t('logout'); ?></a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Content -->
            <div class="col-md-9">
                <div class="profile-content">
                    <?php if(!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <?php if(!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <div class="tab-content">
                        <!-- Account Info -->
                        <div id="account" class="tab-pane fade in active">
                            <h3><?php echo t('account_info'); ?></h3>
                            <form action="<?php echo url('user/profile'); ?>" method="POST">
                                <input type="hidden" name="action" value="update_profile">
                                
                                <div class="form-group">
                                    <label><?php echo t('full_name'); ?></label>
                                    <input type="text" name="username" value="<?php echo e($user['username']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label><?php echo t('email'); ?></label>
                                    <input type="email" name="email" value="<?php echo e($user['Email']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label><?php echo t('phone'); ?></label>
                                    <input type="tel" name="phone" value="<?php echo e($user['SDT'] ?? ''); ?>">
                                </div>
                                
                                <button type="submit" class="primary-btn"><?php echo t('update_profile'); ?></button>
                            </form>
                        </div>
                        
                        <!-- Change Password -->
                        <div id="password" class="tab-pane fade">
                            <h3><?php echo t('change_password'); ?></h3>
                            <form action="<?php echo url('user/profile'); ?>" method="POST">
                                <input type="hidden" name="action" value="change_password">
                                
                                <div class="form-group">
                                    <label><?php echo t('old_password'); ?></label>
                                    <input type="password" name="old_password" required>
                                </div>
                                
                                <div class="form-group">
                                    <label><?php echo t('new_password'); ?></label>
                                    <input type="password" name="new_password" required>
                                </div>
                                
                                <div class="form-group">
                                    <label><?php echo t('confirm_new_password'); ?></label>
                                    <input type="password" name="confirm_password" required>
                                </div>
                                
                                <button type="submit" class="primary-btn"><?php echo t('update_password'); ?></button>
                            </form>
                        </div>
                        
                        <!-- Orders -->
                        <div id="orders" class="tab-pane fade">
                            <h3>Đơn hàng của tôi</h3>
                            <?php if(empty($orders)): ?>
                            <p>Bạn chưa có đơn hàng nào.</p>
                            <?php else: ?>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Mã ĐH</th>
                                        <th>Ngày đặt</th>
                                        <th>Tổng tiền</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['ID_order']; ?></td>
                                        <td><?php echo format_date($order['Ngaydat']); ?></td>
                                        <td><?php echo currency_format($order['Tongtien']); ?></td>
                                        <td>
                                            <span class="label label-<?php echo ($order['TrangThai'] ?? 'pending') == 'completed' ? 'success' : 'warning'; ?>">
                                                <?php echo $order['TrangThai'] ?? 'Đang xử lý'; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /SECTION -->

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
