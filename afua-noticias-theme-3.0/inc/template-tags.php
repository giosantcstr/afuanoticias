<?php
/**
 * Custom template tags for this theme
 *
 * @package Afua_Noticias
 */

if ( ! function_exists( 'afua_posted_on' ) ) :
    /**
     * Prints HTML with meta information for the current post-date/time.
     */
    function afua_posted_on() {
        $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
        
        if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
            $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
        }
        
        $time_string = sprintf(
            $time_string,
            esc_attr( get_the_date( DATE_W3C ) ),
            esc_html( get_the_date() ),
            esc_attr( get_the_modified_date( DATE_W3C ) ),
            esc_html( get_the_modified_date() )
        );
        
        echo '<span class="posted-on">' . $time_string . '</span>';
    }
endif;

if ( ! function_exists( 'afua_posted_by' ) ) :
    /**
     * Prints HTML with meta information for the current author.
     */
    function afua_posted_by() {
        echo '<span class="byline"><span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span></span>';
    }
endif;

if ( ! function_exists( 'afua_entry_footer' ) ) :
    /**
     * Prints HTML with meta information for the categories, tags and comments.
     */
    function afua_entry_footer() {
        if ( 'post' === get_post_type() ) {
            $categories_list = get_the_category_list( ', ' );
            if ( $categories_list ) {
                printf( '<span class="cat-links">' . __( 'Categorias: %1$s', 'afua-noticias' ) . '</span>', $categories_list );
            }
            
            $tags_list = get_the_tag_list( '', ', ' );
            if ( $tags_list ) {
                printf( '<span class="tags-links">' . __( 'Tags: %1$s', 'afua-noticias' ) . '</span>', $tags_list );
            }
        }
        
        if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
            echo '<span class="comments-link">';
            comments_popup_link(
                sprintf(
                    wp_kses(
                        __( 'Deixe um comentário<span class="screen-reader-text"> em %s</span>', 'afua-noticias' ),
                        array( 'span' => array( 'class' => array() ) )
                    ),
                    wp_kses_post( get_the_title() )
                )
            );
            echo '</span>';
        }
    }
endif;

if ( ! function_exists( 'afua_post_thumbnail' ) ) :
    /**
     * Displays an optional post thumbnail.
     */
    function afua_post_thumbnail( $size = 'post-thumbnail' ) {
        if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
            return;
        }
        
        if ( is_singular() ) :
        ?>
            <div class="post-thumbnail">
                <?php the_post_thumbnail( $size ); ?>
            </div>
        <?php
        else :
        ?>
            <a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                <?php the_post_thumbnail( $size ); ?>
            </a>
        <?php
        endif;
    }
endif;

if ( ! function_exists( 'afua_comment_form' ) ) :
    /**
     * Custom comment form
     */
    function afua_comment_form_defaults( $defaults ) {
        $defaults['title_reply'] = __( 'Deixe seu comentário', 'afua-noticias' );
        $defaults['label_submit'] = __( 'Enviar comentário', 'afua-noticias' );
        
        return $defaults;
    }
    add_filter( 'comment_form_defaults', 'afua_comment_form_defaults' );
endif;
