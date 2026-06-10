<?php
/**
 * The archive template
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
                
                <header class="archive-header">
                    <?php
                    the_archive_title( '<h1 class="archive-title">', '</h1>' );
                    the_archive_description( '<div class="archive-description">', '</div>' );
                    ?>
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
                
                <p><?php _e( 'Nenhuma notícia encontrada nesta categoria.', 'afua-noticias' ); ?></p>
                
                <?php endif; ?>
                
            </main>
            
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php
get_footer();
