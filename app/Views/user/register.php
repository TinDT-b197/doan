<?php include VIEW_PATH . 'layouts/header.php'; ?>
<?php include VIEW_PATH . 'layouts/topheader.php'; ?>
<?php include VIEW_PATH . 'layouts/navigation.php'; ?>

<style>
.register-section { padding: 50px 0; background: #f5f5f5; min-height: calc(100vh - 300px); }
.register-form { 
    background: #fff; padding: 40px; border-radius: 5px; 
    box-shadow: 0 0 20px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto;
}
.register-form h3 { 
    font-size: 24px; font-weight: 700; color: #D10024; 
    margin-bottom: 30px; text-align: center; text-transform: uppercase;
}
.register-form .form-group { margin-bottom: 20px; }
.register-form label { display: block; font-weight: 500; margin-bottom: 8px; color: #333; }
.register-form input { 
    width: 100%; height: 45px; padding: 0 15px; 
    border: 1px solid #E4E7ED; border-radius: 4px; font-size: 14px;
}
.register-form input:focus { border-color: #D10024; outline: none; }
.register-form .btn-register { 
    width: 100%; height: 45px; background: #D10024; color: #fff; 
    border: none; border-radius: 4px; font-size: 16px; font-weight: 600;
    cursor: pointer; transition: all 0.3s;
}
.register-form .btn-register:hover { background: #a3001c; }
.register-form .links { text-align: center; margin-top: 20px; }
.register-form .links a { color: #D10024; }
.error-msg { background: #D10024; color: #fff; padding: 12px 20px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
.success-msg { background: #28a745; color: #fff; padding: 12px 20px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
</style>

<!-- SECTION -->
<div class="section register-section">
    <div class="container">
        <div class="register-form">
            <h3><?php echo t('register_account'); ?></h3>
            
            <?php if(!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($success)): ?>
            <div class="success-msg"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form action="<?php echo url('user/register'); ?>" method="POST">
                <div class="form-group">
                    <label><?php echo t('full_name'); ?> *</label>
                    <input type="text" name="username" placeholder="<?php echo t('enter_full_name'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('email'); ?> *</label>
                    <input type="email" name="email" placeholder="<?php echo t('enter_email'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('phone'); ?></label>
                    <input type="tel" name="phone" placeholder="<?php echo t('enter_phone'); ?>">
                </div>
                
                <div class="form-group">
                    <label><?php echo t('password'); ?> *</label>
                    <input type="password" name="password" placeholder="<?php echo t('enter_password'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('confirm_password'); ?> *</label>
                    <input type="password" name="confirm_password" placeholder="<?php echo t('enter_confirm_password'); ?>" required>
                </div>
                
                <button type="submit" class="btn-register"><?php echo t('register'); ?></button>
                
                <div class="links">
                    <p><?php echo t('have_account'); ?> <a href="<?php echo url('user/login'); ?>"><?php echo t('login_now'); ?></a></p>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /SECTION -->

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
