<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?php echo isset($pageTitle) ? $pageTitle : 'Dashboard'; ?></title>
    <link rel="icon" href="<?php echo url('public/img/logo.png'); ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Heebo', sans-serif; background: #f8f9fa; }
        
        .sidebar {
            position: fixed; left: 0; top: 0; width: 250px; height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            padding: 20px; overflow-y: auto; z-index: 1000;
        }
        .sidebar .logo { color: #fff; font-size: 24px; font-weight: 700; padding: 20px 0; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px; }
        .sidebar .logo i { color: #D10024; margin-right: 10px; }
        .sidebar .nav-item { margin-bottom: 5px; }
        .sidebar .nav-link { 
            display: flex; align-items: center; padding: 12px 15px; 
            color: rgba(255,255,255,0.7); border-radius: 5px; 
            text-decoration: none; transition: all 0.3s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .nav-link i { width: 25px; margin-right: 10px; }
        
        .main-content { margin-left: 250px; padding: 20px; min-height: 100vh; }
        
        .top-bar {
            background: #fff; padding: 15px 25px; border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 25px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .top-bar h4 { margin: 0; color: #2c3e50; }
        .top-bar .admin-info { display: flex; align-items: center; gap: 15px; }
        .top-bar .admin-info img { width: 40px; height: 40px; border-radius: 50%; }
        
        .stat-card {
            background: #fff; padding: 25px; border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05); margin-bottom: 25px;
        }
        .stat-card .icon { width: 60px; height: 60px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .stat-card h3 { font-size: 28px; margin: 10px 0; color: #2c3e50; }
        .stat-card p { margin: 0; color: #7f8c8d; }
        
        .card { border: none; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.05); }
        .card-header { background: #fff; border-bottom: 1px solid #eee; padding: 15px 20px; font-weight: 600; }
        
        .table { margin: 0; }
        .table th { background: #f8f9fa; font-weight: 600; color: #2c3e50; }
        
        .btn-primary { background: #D10024; border-color: #D10024; }
        .btn-primary:hover { background: #a3001c; border-color: #a3001c; }
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="fa fa-hashtag"></i>ELECTRO
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo (!isset($_GET['url']) || strpos($_GET['url'], 'dashboard') !== false) ? 'active' : ''; ?>" href="<?php echo adminUrl('dashboard'); ?>">
                    <i class="fa fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['url']) && strpos($_GET['url'], 'user') !== false) ? 'active' : ''; ?>" href="<?php echo adminUrl('user'); ?>">
                    <i class="fa fa-users"></i> Quản lý người dùng
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['url']) && strpos($_GET['url'], 'category') !== false) ? 'active' : ''; ?>" href="<?php echo adminUrl('category'); ?>">
                    <i class="fa fa-th"></i> Quản lý danh mục
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['url']) && strpos($_GET['url'], 'product') !== false) ? 'active' : ''; ?>" href="<?php echo adminUrl('product'); ?>">
                    <i class="fa fa-box"></i> Quản lý sản phẩm
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['url']) && strpos($_GET['url'], 'order') !== false) ? 'active' : ''; ?>" href="<?php echo adminUrl('order'); ?>">
                    <i class="fa fa-shopping-bag"></i> Quản lý đơn hàng
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?php echo adminUrl('auth/logout'); ?>">
                    <i class="fa fa-sign-out-alt"></i> Đăng xuất
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <h4><?php echo isset($pageTitle) ? $pageTitle : 'Dashboard'; ?></h4>
            <div class="admin-info">
                <span>Xin chào, <?php echo isset($_SESSION['adminname']) ? e($_SESSION['adminname']) : 'Admin'; ?></span>
            </div>
        </div>
