<?php
/**
 * The main template file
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
                
                <?php if ( is_home() && ! is_paged() ) : ?>
                    
                    <?php
                    // Manchete Principal
                    $manchete = afua_get_manchete_post();
                    $exclude_ids = array();
                    
                    if ( $manchete->have_posts() ) :
                        while ( $manchete->have_posts() ) :
                            $manchete->the_post();
                            $exclude_ids[] = get_the_ID();
                    ?>
                    
                    <article class="manchete-principal">
                        <a href="<?php the_permalink(); ?>">
                            <div class="post-thumbnail">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'afua-manchete' ); ?>
                                <?php else : ?>
                                    <img src="<?php echo AFUA_URI; ?>/assets/images/placeholder-manchete.jpg" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="overlay">
                                <?php echo afua_get_category_badge(); ?>
                                <h2 class="entry-title"><?php the_title(); ?></h2>
                                <p class="entry-summary"><?php echo get_the_excerpt(); ?></p>
                                <div class="entry-meta">
                                    <span>Por <?php the_author(); ?></span>
                                    <span><?php echo afua_format_date(); ?></span>
                                </div>
                            </div>
                        </a>
                    </article>
                    
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                    
                    <!-- Últimas Notícias -->
                    <section class="secao-categoria">
                        <div class="secao-titulo">
                            <h2><?php _e( 'Últimas Notícias', 'afua-noticias' ); ?></h2>
                        </div>
                        
                        <div class="noticias-grid">
                            <?php
                            $ultimas = new WP_Query( array(
                                'post_type'      => 'post',
                                'posts_per_page' => 6,
                                'post__not_in'   => $exclude_ids,
                            ) );
                            
                            if ( $ultimas->have_posts() ) :
                                while ( $ultimas->have_posts() ) :
                                    $ultimas->the_post();
                                    $exclude_ids[] = get_the_ID();
                                    get_template_part( 'template-parts/content', 'card' );
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </div>
                    </section>
                    
                    <!-- Seção Cidade -->
                    <?php
                    $cidade = afua_get_posts_by_category( 'cidade', 3, $exclude_ids );
                    if ( $cidade->have_posts() ) :
                    ?>
                    <section class="secao-categoria cidade">
                        <div class="secao-titulo">
                            <h2><?php _e( 'Cidade', 'afua-noticias' ); ?></h2>
                            <a href="<?php echo get_category_link( get_cat_ID( 'cidade' ) ); ?>" class="ver-mais"><?php _e( 'Ver mais →', 'afua-noticias' ); ?></a>
                        </div>
                        
                        <div class="noticias-lista">
                            <?php
                            while ( $cidade->have_posts() ) :
                                $cidade->the_post();
                                get_template_part( 'template-parts/content', 'lista' );
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    
                    <!-- Seção Política -->
                    <?php
                    $politica = afua_get_posts_by_category( 'politica', 3, $exclude_ids );
                    if ( $politica->have_posts() ) :
                    ?>
                    <section class="secao-categoria politica">
                        <div class="secao-titulo">
                            <h2><?php _e( 'Política', 'afua-noticias' ); ?></h2>
                            <a href="<?php echo get_category_link( get_cat_ID( 'politica' ) ); ?>" class="ver-mais"><?php _e( 'Ver mais →', 'afua-noticias' ); ?></a>
                        </div>
                        
                        <div class="noticias-lista">
                            <?php
                            while ( $politica->have_posts() ) :
                                $politica->the_post();
                                get_template_part( 'template-parts/content', 'lista' );
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    
                    <!-- Seção Cultura -->
                    <?php
                    $cultura = afua_get_posts_by_category( 'cultura', 3, $exclude_ids );
                    if ( $cultura->have_posts() ) :
                    ?>
                    <section class="secao-categoria cultura">
                        <div class="secao-titulo">
                            <h2><?php _e( 'Cultura', 'afua-noticias' ); ?></h2>
                            <a href="<?php echo get_category_link( get_cat_ID( 'cultura' ) ); ?>" class="ver-mais"><?php _e( 'Ver mais →', 'afua-noticias' ); ?></a>
                        </div>
                        
                        <div class="noticias-lista">
                            <?php
                            while ( $cultura->have_posts() ) :
                                $cultura->the_post();
                                get_template_part( 'template-parts/content', 'lista' );
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    
                    <!-- Seção Esporte -->
                    <?php
                    $esporte = afua_get_posts_by_category( 'esporte', 3, $exclude_ids );
                    if ( $esporte->have_posts() ) :
                    ?>
                    <section class="secao-categoria esporte">
                        <div class="secao-titulo">
                            <h2><?php _e( 'Esporte', 'afua-noticias' ); ?></h2>
                            <a href="<?php echo get_category_link( get_cat_ID( 'esporte' ) ); ?>" class="ver-mais"><?php _e( 'Ver mais →', 'afua-noticias' ); ?></a>
                        </div>
                        
                        <div class="noticias-lista">
                            <?php
                            while ( $esporte->have_posts() ) :
                                $esporte->the_post();
                                get_template_part( 'template-parts/content', 'lista' );
                            endwhile;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    
                <?php else : ?>
                    
                    <!-- Archive/Search/Pagination view -->
                    <?php if ( have_posts() ) : ?>
                        
                        <div class="noticias-grid">
                            <?php
                            while ( have_posts() ) :
                                the_post();
                                get_template_part( 'template-parts/content', 'card' );
                            endwhile;
                            ?>
                        </div>
                        
                        <?php the_posts_pagination( array(
                            'mid_size'  => 2,
                            'prev_text' => '&laquo; Anterior',
                            'next_text' => 'Próxima &raquo;',
                        ) ); ?>
                        
                    <?php else : ?>
                        
                        <p><?php _e( 'Nenhuma notícia encontrada.', 'afua-noticias' ); ?></p>
                        
                    <?php endif; ?>
                    
                <?php endif; ?>
                
            </main>
            
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php
get_footer();
