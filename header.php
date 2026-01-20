<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <!-- titleタグは add_theme_support('title-tag') で自動生成されるので削除 -->
</head>
<body <?php body_class(); ?>>
    <header>
        <h1><?php bloginfo('name'); ?></h1>
        <p><?php bloginfo('description'); ?></p>
        
        <?php
        // メニューを表示（functions.phpで register_nav_menus(['primary' => 'メインメニュー']) で登録したメニュー）
        // Reactで例えると：<Menu location="primary" /> みたいな感じ
        wp_nav_menu([
            'theme_location' => 'primary', // functions.phpで登録した'primary'メニューを指定
            'container' => 'nav',          // <nav>タグで囲む
            'container_class' => 'main-menu', // navタグにクラスを追加
        ]);
        ?>
    </header>
