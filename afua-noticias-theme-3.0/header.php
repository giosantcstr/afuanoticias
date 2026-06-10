<?php
/**
 * The header template
 *
 * @package Afua_Noticias
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-date">
                    <span><?php echo date_i18n( 'l, j \d\e F \d\e Y' ); ?></span>
                </div>
                <div class="top-bar-social">
                    <?php if ( get_theme_mod( 'afua_facebook_url' ) ) : ?>
                        <a href="<?php echo esc_url( get_theme_mod( 'afua_facebook_url' ) ); ?>" target="_blank" rel="noopener">Facebook</a>
                    <?php endif; ?>
                    <?php if ( get_theme_mod( 'afua_instagram_url' ) ) : ?>
                        <a href="<?php echo esc_url( get_theme_mod( 'afua_instagram_url' ) ); ?>" target="_blank" rel="noopener">Instagram</a>
                    <?php endif; ?>
                    <?php if ( get_theme_mod( 'afua_whatsapp_number' ) ) : ?>
                        <a href="https://wa.me/<?php echo esc_attr( get_theme_mod( 'afua_whatsapp_number' ) ); ?>" target="_blank" rel="noopener">WhatsApp</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Header -->
    <header id="masthead" class="site-header">
        <div class="container">
            <div class="header-content">
                
                <!-- Site Branding -->
                <div class="site-branding">
                    <?php if ( has_custom_logo() ) : ?>
                        <?php the_custom_logo(); ?>
                    <?php else : ?>
                        <img src="<?php echo AFUA_URI; ?>/assets/images/logo.png" alt="<?php bloginfo( 'name' ); ?>" class="custom-logo">
                    <?php endif; ?>
                    
                    <div class="site-branding-text">
                        <?php if ( is_front_page() && is_home() ) : ?>
                            <h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
                        <?php else : ?>
                            <p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
                        <?php endif; ?>
                        
                        <?php $description = get_bloginfo( 'description', 'display' ); ?>
                        <?php if ( $description || is_customize_preview() ) : ?>
                            <p class="site-description"><?php echo $description; ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Search Box -->
                <div class="search-box">
                    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Buscar notícias...', 'afua-noticias' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
                        <button type="submit" class="search-submit">🔍</button>
                    </form>
                </div>
                
                <!-- Mobile Menu Toggle -->
                <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                    <span class="screen-reader-text"><?php esc_html_e( 'Menu', 'afua-noticias' ); ?></span>
                    ☰
                </button>
                
            </div>
        </div>
    </header>
    
    <!-- Navigation -->
    <nav id="site-navigation" class="main-navigation">
        <div class="container">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_id'        => 'primary-menu',
                'menu_class'     => 'nav-menu',
                'container'      => false,
                'walker'         => new Afua_Nav_Walker(),
                'fallback_cb'    => function() {
                    echo '<ul class="nav-menu">';
                    echo '<li><a href="' . home_url( '/' ) . '">Início</a></li>';
                    wp_list_categories( array(
                        'orderby'    => 'name',
                        'title_li'   => '',
                        'hide_empty' => false,
                    ) );
                    echo '</ul>';
                },
            ) );
            ?>
        </div>
    </nav>
