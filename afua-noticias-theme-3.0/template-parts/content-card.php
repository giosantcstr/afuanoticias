<?php
/**
 * Template part for displaying post cards
 *
 * @package Afua_Noticias
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'noticia-card' ); ?>>
    <a href="<?php the_permalink(); ?>">
        <div class="post-thumbnail">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'afua-card' ); ?>
            <?php else : ?>
                <img src="<?php echo AFUA_URI; ?>/assets/images/placeholder.jpg" alt="<?php the_title_attribute(); ?>">
            <?php endif; ?>
            
            <?php echo afua_get_category_badge(); ?>
        </div>
        
        <div class="card-content">
            <h3 class="entry-title"><?php the_title(); ?></h3>
            
            <p class="entry-summary"><?php echo get_the_excerpt(); ?></p>
            
            <div class="entry-meta">
                <span class="author"><?php the_author(); ?></span>
                <span class="date"><?php echo afua_format_date(); ?></span>
            </div>
        </div>
    </a>
</article>
