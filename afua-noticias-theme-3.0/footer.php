<?php
/**
 * The footer template
 *
 * @package Afua_Noticias
 */
?>

    <!-- Footer -->
    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-content">
                
                <!-- Footer Brand -->
                <div class="footer-brand">
                    <?php if ( has_custom_logo() ) : ?>
                        <?php 
                        $custom_logo_id = get_theme_mod( 'custom_logo' );
                        $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                        ?>
                        <img src="<?php echo esc_url( $logo[0] ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="custom-logo">
                    <?php endif; ?>
                    
                    <h3><?php bloginfo( 'name' ); ?></h3>
                    <p><?php bloginfo( 'description' ); ?> Jornalismo independente e comprometido com a verdade, direto da Veneza Marajoara.</p>
                </div>
                
                <!-- Footer Links - Categorias -->
                <div class="footer-links">
                    <h4><?php _e( 'Categorias', 'afua-noticias' ); ?></h4>
                    <ul>
                        <?php
                        $categories = get_categories( array(
                            'orderby' => 'name',
                            'order'   => 'ASC',
                            'number'  => 6,
                        ) );
                        
                        foreach ( $categories as $category ) :
                        ?>
                            <li><a href="<?php echo get_category_link( $category->term_id ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Footer Links - Institucional -->
                <div class="footer-links">
                    <h4><?php _e( 'Institucional', 'afua-noticias' ); ?></h4>
                    <?php
                    if ( has_nav_menu( 'footer' ) ) :
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'container'      => false,
                            'depth'          => 1,
                        ) );
                    else :
                    ?>
                        <ul>
                            <li><a href="<?php echo home_url( '/sobre/' ); ?>"><?php _e( 'Sobre Nós', 'afua-noticias' ); ?></a></li>
                            <li><a href="<?php echo home_url( '/equipe/' ); ?>"><?php _e( 'Equipe', 'afua-noticias' ); ?></a></li>
                            <li><a href="<?php echo home_url( '/contato/' ); ?>"><?php _e( 'Contato', 'afua-noticias' ); ?></a></li>
                            <li><a href="<?php echo home_url( '/anuncie/' ); ?>"><?php _e( 'Anuncie', 'afua-noticias' ); ?></a></li>
                        </ul>
                    <?php endif; ?>
                </div>
                
                <!-- Footer Links - Legal -->
                <div class="footer-links">
                    <h4><?php _e( 'Legal', 'afua-noticias' ); ?></h4>
                    <ul>
                        <li><a href="<?php echo home_url( '/politica-de-privacidade/' ); ?>"><?php _e( 'Política de Privacidade', 'afua-noticias' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/termos-de-uso/' ); ?>"><?php _e( 'Termos de Uso', 'afua-noticias' ); ?></a></li>
                        <li><a href="<?php echo home_url( '/direitos-autorais/' ); ?>"><?php _e( 'Direitos Autorais', 'afua-noticias' ); ?></a></li>
                    </ul>
                </div>
                
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php _e( 'Todos os direitos reservados.', 'afua-noticias' ); ?> | <?php _e( 'Desenvolvido com ❤️ para a comunidade afuaense.', 'afua-noticias' ); ?></p>
            </div>
        </div>
    </footer>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
