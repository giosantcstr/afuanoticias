<?php
/**
 * The search results template
 *
 * @package Afua_Noticias
 */

get_header();
?>

<div class="site-content">
    <div class="container">
        <?php afua_breadcrumbs(); ?>
        
        <div class="content-area">
            <main id="primary" class="site-main">
                
                <?php if ( have_posts() ) : ?>
                
                <header class="page-header">
                    <h1 class="page-title">
                        <?php
                        printf(
                            __( 'Resultados da busca: %s', 'afua-noticias' ),
                            '<span>"' . get_search_query() . '"</span>'
                        );
                        ?>
                    </h1>
                    <p><?php printf( __( '%d resultados encontrados', 'afua-noticias' ), $wp_query->found_posts ); ?></p>
                </header>
                
                <div class="noticias-grid">
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        get_template_part( 'template-parts/content', 'card' );
                    endwhile;
                    ?>
                </div>
                
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '&laquo; ' . __( 'Anterior', 'afua-noticias' ),
                    'next_text' => __( 'Próxima', 'afua-noticias' ) . ' &raquo;',
                ) );
                ?>
                
                <?php else : ?>
                
                <header class="page-header">
                    <h1 class="page-title"><?php _e( 'Nenhum resultado encontrado', 'afua-noticias' ); ?></h1>
                </header>
                
                <div class="no-results">
                    <p><?php _e( 'Desculpe, não encontramos nenhuma notícia com os termos buscados. Tente novamente com palavras diferentes.', 'afua-noticias' ); ?></p>
                    
                    <div class="search-box" style="max-width: 500px; margin: 30px 0;">
                        <?php get_search_form(); ?>
                    </div>
                </div>
                
                <?php endif; ?>
                
            </main>
            
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php
get_footer();
