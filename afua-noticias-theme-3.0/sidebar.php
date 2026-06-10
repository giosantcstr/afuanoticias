<?php
/**
 * The sidebar template
 *
 * @package Afua_Noticias
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) :
?>

<aside id="secondary" class="widget-area">
    
    <!-- Mais Lidas -->
    <div class="widget widget-mais-lidas">
        <h3 class="widget-title"><?php _e( 'Mais Lidas', 'afua-noticias' ); ?></h3>
        
        <div class="mais-lidas-list">
            <?php
            $popular = afua_get_popular_posts( 5 );
            $count = 1;
            
            if ( $popular->have_posts() ) :
                while ( $popular->have_posts() ) :
                    $popular->the_post();
            ?>
                <div class="mais-lidas-item">
                    <div class="numero"><?php echo $count; ?></div>
                    <div class="texto">
                        <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                        <span><?php echo afua_get_post_views( get_the_ID() ); ?> visualizações</span>
                    </div>
                </div>
            <?php
                    $count++;
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
    
    <!-- Espaço Publicitário -->
    <div class="widget widget-ad-space">
        <span>📢</span>
        <span><?php _e( 'Espaço Publicitário', 'afua-noticias' ); ?></span>
    </div>
    
    <!-- Newsletter -->
    <div class="widget widget-newsletter">
        <h3 class="widget-title"><?php _e( 'Newsletter', 'afua-noticias' ); ?></h3>
        <p><?php _e( 'Receba as principais notícias de Afuá direto no seu e-mail!', 'afua-noticias' ); ?></p>
        <form action="#" method="post">
            <input type="email" name="email" placeholder="<?php esc_attr_e( 'Seu e-mail', 'afua-noticias' ); ?>" required>
            <button type="submit"><?php _e( 'Inscrever-se', 'afua-noticias' ); ?></button>
        </form>
    </div>
    
</aside>

<?php else : ?>

<aside id="secondary" class="widget-area">
    <?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>

<?php endif; ?>
