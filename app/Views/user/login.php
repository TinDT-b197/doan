<?php include VIEW_PATH . 'layouts/header.php'; ?>
<?php include VIEW_PATH . 'layouts/topheader.php'; ?>
<?php include VIEW_PATH . 'layouts/navigation.php'; ?>

<style>
.login-section { padding: 50px 0; background: #f5f5f5; min-height: calc(100vh - 300px); }
.login-form { 
    background: #fff; padding: 40px; border-radius: 5px; 
    box-shadow: 0 0 20px rgba(0,0,0,0.1); max-width: 450px; margin: 0 auto;
}
.login-form h3 { 
    font-size: 24px; font-weight: 700; color: #D10024; 
    margin-bottom: 30px; text-align: center; text-transform: uppercase;
}
.login-form .form-group { margin-bottom: 20px; }
.login-form label { display: block; font-weight: 500; margin-bottom: 8px; color: #333; }
.login-form input { 
    width: 100%; height: 45px; padding: 0 15px; 
    border: 1px solid #E4E7ED; border-radius: 4px; font-size: 14px;
}
.login-form input:focus { border-color: #D10024; outline: none; }
.login-form .btn-login { 
    width: 100%; height: 45px; background: #D10024; color: #fff; 
    border: none; border-radius: 4px; font-size: 16px; font-weight: 600;
    cursor: pointer; transition: all 0.3s;
}
.login-form .btn-login:hover { background: #a3001c; }
.login-form .links { text-align: center; margin-top: 20px; }
.login-form .links a { color: #D10024; }
.error-msg { 
    background: #D10024; color: #fff; padding: 12px 20px; 
    border-radius: 4px; margin-bottom: 20px; text-align: center;
}
</style>

<!-- SECTION -->
<div class="section login-section">
    <div class="container">
        <div class="login-form">
            <h3><?php echo t('login_account'); ?></h3>
            
            <?php if(!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if(isset($_SESSION['login_message'])): ?>
            <div class="alert-msg" style="background: #f0ad4e; color: #fff; padding: 12px 20px; border-radius: 4px; margin-bottom: 20px; text-align: center;">
                <?php echo $_SESSION['login_message']; unset($_SESSION['login_message']); ?>
            </div>
            <?php endif; ?>
            
            <form action="<?php echo url('user/login'); ?>" method="POST">
                <div class="form-group">
                    <label><?php echo t('email'); ?></label>
                    <input type="email" name="email" placeholder="<?php echo t('enter_email'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label><?php echo t('password'); ?></label>
                    <input type="password" name="password" placeholder="<?php echo t('enter_password'); ?>" required>
                </div>
                
                <button type="submit" class="btn-login"><?php echo t('login'); ?></button>
                
                <div class="links">
                    <p><?php echo t('no_account'); ?> <a href="<?php echo url('user/register'); ?>"><?php echo t('register_now'); ?></a></p>
                    <p><a href="#"><?php echo t('forgot_password'); ?></a></p>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- /SECTION -->

<?php include VIEW_PATH . 'layouts/footer.php'; ?>
