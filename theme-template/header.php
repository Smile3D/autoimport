<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$nav_phone       = get_field( 'nav_phone' ) ?: '+380 67 165 40 65';
$nav_button_text = get_field( 'nav_button_text' ) ?: 'Підібрати авто';
$nav_button_url  = get_field( 'nav_button_url' ) ?: '#final';
?>

<!-- ===== NAV ===== -->
<header class="nav" id="siteNav">
    <div class="wrap nav-inner">
        <div class="logo-mark">
            <?php starter_theme_render_site_logo( '1654 · США / КОРЕЯ' ); ?>
        </div>
        <nav class="nav-links">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'items_wrap'     => '%3$s',
                'fallback_cb'    => 'starter_theme_primary_nav_fallback',
            ) );
            ?>
        </nav>
        <div class="nav-right">
            <span class="nav-phone"><?php echo esc_html( $nav_phone ); ?></span>
            <a href="<?php echo esc_url( $nav_button_url ); ?>" class="btn btn-primary btn-sm"><?php echo esc_html( $nav_button_text ); ?></a>
        </div>
    </div>
</header>
