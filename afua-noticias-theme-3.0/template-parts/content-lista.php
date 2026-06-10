<?php
/**
 * Template part for displaying post list items
 *
 * @package Afua_Noticias
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'noticia-lista-item' ); ?>>
    <a href="<?php the_permalink(); ?>">
        <div class="post-thumbnail">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'afua-lista' ); ?>
            <?php else : ?>
                <img src="<?php echo AFUA_URI; ?>/assets/images/placeholder.jpg" alt="<?php the_title_attribute(); ?>">
            <?php endif; ?>
        </div>
        
        <div class="item-content">
            <h3 class="entry-title"><?php the_title(); ?></h3>
            
            <div class="entry-meta">
                <span><?php the_author(); ?> • <?php echo afua_format_date(); ?></span>
            </div>
        </div>
    </a>
</article>
