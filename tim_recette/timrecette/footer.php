        <footer class="footer section-small">
            <div class="wrapper">

            <a href="<?php bloginfo('url'); ?>" class="logo">
                <svg class="icon icon--md icon--stroke">
                    <use xlink:href="#icon-logo"></use>
                </svg>
                <?php bloginfo('name'); ?>
            </a>

            <?php if( have_rows('socials_reapeater', 'options') ):?>
                <nav>
                    <ul class="nav">

                        <?php while( have_rows('socials_reapeater', 'options') ) : the_row();?>

                            <li>
                                <a href="<?php the_sub_field('social_link', 'options'); ?>" class="reseau">
                                    <svg class="icon icon--lg">
                                        <use xlink:href="#icon-<?php the_sub_field('social_icon', 'options'); ?>"></use>
                                    </svg>
                                </a>
                            </li>

                        <?php endwhile; ?>

                    </ul>
                </nav>
            <?php endif?>

            <?php if (get_field('text_copyright', 'options')) : ?>
                <p class="copyright"><?php the_field('text_copyright', 'options'); ?></p>
            <?php endif;?>
             

            </div>
        </footer>
    <?php wp_footer(); ?>
    </body>
</html>