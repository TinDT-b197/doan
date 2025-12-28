<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Electro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            display: flex;
        }
        .login-image {
            width: 50%;
            background: url('https://images.unsplash.com/photo-1557821552-17105176677c?w=600') center/cover;
            min-height: 500px;
        }
        .login-form {
            width: 50%;
            padding: 50px;
        }
        .login-form h2 {
            color: #333;
            font-weight: 700;
            margin-bottom: 30px;
        }
        .login-form .form-control {
            border-radius: 25px;
            padding: 12px 20px;
            margin-bottom: 20px;
        }
        .login-form .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 40px;
            color: #fff;
            font-weight: 600;
            width: 100%;
        }
        .login-form .btn-login:hover {
            opacity: 0.9;
        }
        .error-msg {
            background: #dc3545;
            color: #fff;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .login-image { display: none; }
            .login-form { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-image"></div>
        <div class="login-form">
            <h2>ADMIN LOGIN</h2>
            
            <?php if(!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo adminUrl('auth/login'); ?>">
                <input type="text" name="adminname" class="form-control" placeholder="Admin Name" required>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
                <button type="submit" class="btn btn-login">LOGIN</button>
            </form>
        </div>
    </div>
</body>
</html>
