<?php
/**
 * The template for displaying comments
 *
 * @package Afua_Noticias
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">
    
    <?php if ( have_comments() ) : ?>
        
        <h2 class="comments-title">
            <?php
            $comment_count = get_comments_number();
            printf(
                _n(
                    '%d Comentário',
                    '%d Comentários',
                    $comment_count,
                    'afua-noticias'
                ),
                number_format_i18n( $comment_count )
            );
            ?>
        </h2>
        
        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 50,
            ) );
            ?>
        </ol>
        
        <?php
        the_comments_navigation( array(
            'prev_text' => __( '&larr; Comentários anteriores', 'afua-noticias' ),
            'next_text' => __( 'Próximos comentários &rarr;', 'afua-noticias' ),
        ) );
        ?>
        
        <?php if ( ! comments_open() ) : ?>
            <p class="no-comments"><?php _e( 'Os comentários estão fechados.', 'afua-noticias' ); ?></p>
        <?php endif; ?>
        
    <?php endif; ?>
    
    <?php comment_form(); ?>
    
</div>
