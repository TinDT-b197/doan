<!DOCTYPE html>
<html lang="<?php echo isset($_SESSION['lang']) ? $_SESSION['lang'] : 'vi'; ?>">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Electro</title>
    <link rel="icon" href="<?php echo url('public/img/logo.png'); ?>" type="image">
    
    <!-- Google font -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">
    
    <!-- Font Awesome 4.7 -->
    <link rel="stylesheet" href="<?php echo url('public/css/font-awesome.min.css'); ?>" />
    
    <!-- Bootstrap -->
    <link type="text/css" rel="stylesheet" href="<?php echo url('public/css/bootstrap.min.css'); ?>" />
    
    <!-- Slick -->
    <link type="text/css" rel="stylesheet" href="<?php echo url('public/css/slick.css'); ?>" />
    <link type="text/css" rel="stylesheet" href="<?php echo url('public/css/slick-theme.css'); ?>" />
    
    <!-- nouislider -->
    <link type="text/css" rel="stylesheet" href="<?php echo url('public/css/nouislider.min.css'); ?>" />
    
    <!-- Custom stylesheet -->
    <link type="text/css" rel="stylesheet" href="<?php echo url('public/css/style.css'); ?>" />
</head>
<body>
