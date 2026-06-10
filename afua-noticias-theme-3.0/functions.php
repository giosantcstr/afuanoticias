<?php
/**
 * Afuá Notícias - Functions and definitions
 *
 * @package Afua_Noticias
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define constants
define( 'AFUA_VERSION', '1.0.0' );
define( 'AFUA_DIR', get_template_directory() );
define( 'AFUA_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function afua_noticias_setup() {
    // Add theme support
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array(
        'width'       => 400,
        'height'      => 100,
        'flex-width'  => true,
        'flex-height' => true,
    ) );
    add_theme_support( 'site-icon' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'customize-selective-refresh-widgets' );
    
    // Custom image sizes
    add_image_size( 'afua-manchete', 1200, 600, true );
    add_image_size( 'afua-card', 600, 400, true );
    add_image_size( 'afua-lista', 400, 280, true );
    add_image_size( 'afua-thumbnail', 150, 150, true );
    
    // Register navigation menus
    register_nav_menus( array(
        'primary'   => __( 'Menu Principal', 'afua-noticias' ),
        'footer'    => __( 'Menu Rodapé', 'afua-noticias' ),
        'social'    => __( 'Redes Sociais', 'afua-noticias' ),
    ) );
    
    // Load text domain
    load_theme_textdomain( 'afua-noticias', AFUA_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'afua_noticias_setup' );

/**
 * Enqueue scripts and styles
 */
function afua_noticias_scripts() {
    // Google Fonts
    wp_enqueue_style( 
        'afua-google-fonts', 
        'https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Source+Sans+3:wght@400;600;700&display=swap',
        array(),
        null
    );
    
    // Main stylesheet
    wp_enqueue_style( 
        'afua-style', 
        get_stylesheet_uri(), 
        array( 'afua-google-fonts' ), 
        AFUA_VERSION 
    );
    
    // Main script
    wp_enqueue_script( 
        'afua-main', 
        AFUA_URI . '/assets/js/main.js', 
        array(), 
        AFUA_VERSION, 
        true 
    );
    
    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'afua_noticias_scripts' );

/**
 * Register widget areas
 */
function afua_noticias_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar Principal', 'afua-noticias' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Adicione widgets aqui para aparecer na barra lateral.', 'afua-noticias' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
    
    register_sidebar( array(
        'name'          => __( 'Footer 1', 'afua-noticias' ),
        'id'            => 'footer-1',
        'description'   => __( 'Primeira coluna do rodapé.', 'afua-noticias' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );
    
    register_sidebar( array(
        'name'          => __( 'Footer 2', 'afua-noticias' ),
        'id'            => 'footer-2',
        'description'   => __( 'Segunda coluna do rodapé.', 'afua-noticias' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );
    
    register_sidebar( array(
        'name'          => __( 'Footer 3', 'afua-noticias' ),
        'id'            => 'footer-3',
        'description'   => __( 'Terceira coluna do rodapé.', 'afua-noticias' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'afua_noticias_widgets_init' );

/**
 * Custom excerpt length
 */
function afua_noticias_excerpt_length( $length ) {
    return 25;
}
add_filter( 'excerpt_length', 'afua_noticias_excerpt_length' );

/**
 * Custom excerpt more
 */
function afua_noticias_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'afua_noticias_excerpt_more' );

/**
 * Get category color class
 */
function afua_get_category_class( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }
    
    $categories = get_the_category( $post_id );
    
    if ( ! empty( $categories ) ) {
        $cat_slug = $categories[0]->slug;
        return 'cat-' . $cat_slug;
    }
    
    return '';
}

/**
 * Get category badge
 */
function afua_get_category_badge( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }
    
    $categories = get_the_category( $post_id );
    
    if ( ! empty( $categories ) ) {
        $category = $categories[0];
        $class = afua_get_category_class( $post_id );
        return '<span class="categoria-tag ' . esc_attr( $class ) . '">' . esc_html( $category->name ) . '</span>';
    }
    
    return '';
}

/**
 * Breadcrumbs function
 */
function afua_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }
    
    echo '<nav class="breadcrumbs" aria-label="Breadcrumb"><div class="container">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . __( 'Início', 'afua-noticias' ) . '</a>';
    
    if ( is_category() ) {
        echo '<span class="separator">›</span>';
        echo '<span class="current">' . single_cat_title( '', false ) . '</span>';
    } elseif ( is_single() ) {
        $categories = get_the_category();
        if ( ! empty( $categories ) ) {
            echo '<span class="separator">›</span>';
            echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
        }
        echo '<span class="separator">›</span>';
        echo '<span class="current">' . wp_trim_words( get_the_title(), 8 ) . '</span>';
    } elseif ( is_page() ) {
        echo '<span class="separator">›</span>';
        echo '<span class="current">' . get_the_title() . '</span>';
    } elseif ( is_search() ) {
        echo '<span class="separator">›</span>';
        echo '<span class="current">' . __( 'Busca: ', 'afua-noticias' ) . get_search_query() . '</span>';
    } elseif ( is_404() ) {
        echo '<span class="separator">›</span>';
        echo '<span class="current">' . __( 'Página não encontrada', 'afua-noticias' ) . '</span>';
    }
    
    echo '</div></nav>';
}

/**
 * Get posts by category
 */
function afua_get_posts_by_category( $category_slug, $count = 4, $exclude = array() ) {
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'category_name'  => $category_slug,
        'post__not_in'   => $exclude,
    );
    
    return new WP_Query( $args );
}

/**
 * Get featured/manchete post
 */
function afua_get_manchete_post() {
    // First try to get from 'manchete' category
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
        'category_name'  => 'manchete',
    );
    
    $query = new WP_Query( $args );
    
    // If no manchete category, get the latest sticky or latest post
    if ( ! $query->have_posts() ) {
        $sticky = get_option( 'sticky_posts' );
        
        if ( ! empty( $sticky ) ) {
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 1,
                'post__in'       => $sticky,
                'post_status'    => 'publish',
            );
        } else {
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 1,
                'post_status'    => 'publish',
            );
        }
        
        $query = new WP_Query( $args );
    }
    
    return $query;
}

/**
 * Get popular posts (by comment count or views)
 */
function afua_get_popular_posts( $count = 5 ) {
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => $count,
        'post_status'    => 'publish',
        'orderby'        => 'comment_count',
        'order'          => 'DESC',
    );
    
    return new WP_Query( $args );
}

/**
 * Track post views (simple implementation)
 */
function afua_set_post_views( $post_id ) {
    $count_key = 'afua_post_views';
    $count = get_post_meta( $post_id, $count_key, true );
    
    if ( $count == '' ) {
        delete_post_meta( $post_id, $count_key );
        add_post_meta( $post_id, $count_key, '1' );
    } else {
        $count++;
        update_post_meta( $post_id, $count_key, $count );
    }
}

function afua_track_post_views( $post_id ) {
    if ( ! is_single() ) return;
    if ( empty( $post_id ) ) {
        global $post;
        $post_id = $post->ID;
    }
    afua_set_post_views( $post_id );
}
add_action( 'wp_head', 'afua_track_post_views' );

function afua_get_post_views( $post_id ) {
    $count_key = 'afua_post_views';
    $count = get_post_meta( $post_id, $count_key, true );
    
    if ( $count == '' ) {
        return '0';
    }
    
    return $count;
}

/**
 * Format date in Portuguese
 */
function afua_format_date( $format = 'd/m/Y' ) {
    return get_the_date( $format );
}

/**
 * Add custom body classes
 */
function afua_body_classes( $classes ) {
    if ( is_singular() ) {
        $classes[] = 'singular';
    }
    
    if ( ! is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'no-sidebar';
    }
    
    return $classes;
}
add_filter( 'body_class', 'afua_body_classes' );

/**
 * Add custom post classes
 */
function afua_post_classes( $classes ) {
    $categories = get_the_category();
    
    if ( ! empty( $categories ) ) {
        $classes[] = 'categoria-' . $categories[0]->slug;
    }
    
    return $classes;
}
add_filter( 'post_class', 'afua_post_classes' );

/**
 * Customizer settings
 */
function afua_customize_register( $wp_customize ) {
    // Social Links Section
    $wp_customize->add_section( 'afua_social_links', array(
        'title'    => __( 'Redes Sociais', 'afua-noticias' ),
        'priority' => 30,
    ) );
    
    // Facebook
    $wp_customize->add_setting( 'afua_facebook_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'afua_facebook_url', array(
        'label'   => __( 'URL do Facebook', 'afua-noticias' ),
        'section' => 'afua_social_links',
        'type'    => 'url',
    ) );
    
    // Instagram
    $wp_customize->add_setting( 'afua_instagram_url', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'afua_instagram_url', array(
        'label'   => __( 'URL do Instagram', 'afua-noticias' ),
        'section' => 'afua_social_links',
        'type'    => 'url',
    ) );
    
    // WhatsApp
    $wp_customize->add_setting( 'afua_whatsapp_number', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'afua_whatsapp_number', array(
        'label'       => __( 'Número do WhatsApp', 'afua-noticias' ),
        'description' => __( 'Formato: 5596999990000', 'afua-noticias' ),
        'section'     => 'afua_social_links',
        'type'        => 'text',
    ) );
    
    // Contact Info Section
    $wp_customize->add_section( 'afua_contact_info', array(
        'title'    => __( 'Informações de Contato', 'afua-noticias' ),
        'priority' => 35,
    ) );
    
    // Address
    $wp_customize->add_setting( 'afua_address', array(
        'default'           => 'Rua Principal, Centro - Afuá, PA',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'afua_address', array(
        'label'   => __( 'Endereço', 'afua-noticias' ),
        'section' => 'afua_contact_info',
        'type'    => 'text',
    ) );
    
    // Email
    $wp_customize->add_setting( 'afua_email', array(
        'default'           => 'contato@afuanoticias.com.br',
        'sanitize_callback' => 'sanitize_email',
    ) );
    
    $wp_customize->add_control( 'afua_email', array(
        'label'   => __( 'E-mail', 'afua-noticias' ),
        'section' => 'afua_contact_info',
        'type'    => 'email',
    ) );
    
    // Phone
    $wp_customize->add_setting( 'afua_phone', array(
        'default'           => '(96) 99999-0000',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'afua_phone', array(
        'label'   => __( 'Telefone', 'afua-noticias' ),
        'section' => 'afua_contact_info',
        'type'    => 'text',
    ) );
    
    // Phone 2 (additional)
    $wp_customize->add_setting( 'afua_phone2', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'afua_phone2', array(
        'label'   => __( 'Telefone 2 (opcional)', 'afua-noticias' ),
        'section' => 'afua_contact_info',
        'type'    => 'text',
    ) );
}
add_action( 'customize_register', 'afua_customize_register' );

/**
 * Custom Walker for main navigation
 */
class Afua_Nav_Walker extends Walker_Nav_Menu {
    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        
        // Add manchete class if category is manchete
        if ( in_array( 'menu-item-object-category', $classes ) ) {
            $term = get_term( $item->object_id );
            if ( $term && $term->slug === 'manchete' ) {
                $classes[] = 'menu-item-manchete';
            }
        }
        
        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';
        
        $output .= '<li' . $class_names . '>';
        
        $atts = array();
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target ) ? $item->target : '';
        $atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
        $atts['href']   = ! empty( $item->url ) ? $item->url : '';
        
        $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );
        
        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }
        
        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;
        
        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }
}

/**
 * Required featured image for posts
 */
function afua_require_featured_image( $post_id ) {
    if ( get_post_type( $post_id ) !== 'post' ) {
        return;
    }
    
    if ( ! has_post_thumbnail( $post_id ) ) {
        // Add admin notice but don't prevent publishing
        add_filter( 'redirect_post_location', function( $location ) {
            return add_query_arg( 'afua_notice', 'no_thumbnail', $location );
        } );
    }
}
add_action( 'save_post', 'afua_require_featured_image' );

/**
 * Admin notice for missing thumbnail
 */
function afua_admin_notices() {
    if ( isset( $_GET['afua_notice'] ) && $_GET['afua_notice'] === 'no_thumbnail' ) {
        echo '<div class="notice notice-warning is-dismissible">';
        echo '<p><strong>Afuá Notícias:</strong> ' . __( 'Recomendamos adicionar uma imagem destacada para melhor apresentação da notícia.', 'afua-noticias' ) . '</p>';
        echo '</div>';
    }
}
add_action( 'admin_notices', 'afua_admin_notices' );

/**
 * Add SEO meta tags
 */
function afua_add_meta_tags() {
    if ( is_single() ) {
        global $post;
        
        // Description
        $description = has_excerpt() ? get_the_excerpt() : wp_trim_words( $post->post_content, 30 );
        echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
        
        // Open Graph
        echo '<meta property="og:title" content="' . esc_attr( get_the_title() ) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
        echo '<meta property="og:url" content="' . esc_url( get_permalink() ) . '">' . "\n";
        echo '<meta property="og:type" content="article">' . "\n";
        echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
        
        if ( has_post_thumbnail() ) {
            $thumb = wp_get_attachment_image_src( get_post_thumbnail_id(), 'afua-manchete' );
            if ( $thumb ) {
                echo '<meta property="og:image" content="' . esc_url( $thumb[0] ) . '">' . "\n";
            }
        }
        
        // Twitter Card
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr( get_the_title() ) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
    } elseif ( is_front_page() || is_home() ) {
        $description = get_bloginfo( 'description' );
        echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
        echo '<meta property="og:type" content="website">' . "\n";
    }
}
add_action( 'wp_head', 'afua_add_meta_tags', 5 );

/**
 * Include template parts
 */
require_once AFUA_DIR . '/inc/template-tags.php';
