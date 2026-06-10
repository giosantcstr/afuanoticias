<?php
/**
 * The 404 template
 *
 * @package Afua_Noticias
 */

get_header();
?>

<div class="site-content">
    <div class="container">
        
        <div class="content-area full-width">
            <main id="primary" class="site-main">
                
                <div class="error-404 post-wrapper">
                    <h1>404</h1>
                    <h2><?php _e( 'Página não encontrada', 'afua-noticias' ); ?></h2>
                    <p><?php _e( 'A página que você está procurando não existe ou foi removida. Use a busca abaixo ou volte para a página inicial.', 'afua-noticias' ); ?></p>
                    
                    <div class="search-box" style="max-width: 400px; margin: 30px auto;">
                        <?php get_search_form(); ?>
                    </div>
                    
                    <p><a href="<?php echo home_url( '/' ); ?>" class="btn-home" style="display: inline-block; background: var(--verde-principal); color: white; padding: 12px 30px; border-radius: 8px; font-weight: 600;"><?php _e( 'Voltar ao Início', 'afua-noticias' ); ?></a></p>
                </div>
                
            </main>
        </div>
    </div>
</div>

<?php
get_footer();
