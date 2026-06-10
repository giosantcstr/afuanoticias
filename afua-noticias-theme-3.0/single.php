<?php
/**
 * The single post template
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
                
                <?php while ( have_posts() ) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-wrapper single-post' ); ?>>
                    
                    <header class="entry-header">
                        <?php echo afua_get_category_badge(); ?>
                        
                        <h1 class="entry-title"><?php the_title(); ?></h1>
                        
                        <div class="entry-meta">
                            <span><?php _e( 'Por', 'afua-noticias' ); ?> <strong><?php the_author(); ?></strong></span>
                            <span><?php _e( 'Publicado em', 'afua-noticias' ); ?> <strong><?php echo afua_format_date( 'd/m/Y \à\s H:i' ); ?></strong></span>
                            <span><?php echo afua_get_post_views( get_the_ID() ); ?> <?php _e( 'visualizações', 'afua-noticias' ); ?></span>
                        </div>
                    </header>
                    
                    <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail">
                        <?php the_post_thumbnail( 'afua-manchete' ); ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="entry-content">
                        <?php the_content(); ?>
                        
                        <?php
                        wp_link_pages( array(
                            'before' => '<div class="page-links">' . __( 'Páginas:', 'afua-noticias' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div>
                    
                    <footer class="entry-footer">
                        <?php
                        $tags_list = get_the_tag_list( '', ', ' );
                        if ( $tags_list ) :
                        ?>
                            <div class="tags-links">
                                <strong><?php _e( 'Tags:', 'afua-noticias' ); ?></strong> <?php echo $tags_list; ?>
                            </div>
                        <?php endif; ?>
                    </footer>
                    
                </article>
                
                <?php
                // Post navigation
                the_post_navigation( array(
                    'prev_text' => '<span class="nav-subtitle">' . __( 'Anterior:', 'afua-noticias' ) . '</span> <span class="nav-title">%title</span>',
                    'next_text' => '<span class="nav-subtitle">' . __( 'Próxima:', 'afua-noticias' ) . '</span> <span class="nav-title">%title</span>',
                ) );
                ?>
                
                <?php
                // Comments
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
                ?>
                
                <?php endwhile; ?>
                
            </main>
            
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php
get_footer();
