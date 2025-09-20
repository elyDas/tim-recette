<?php get_header(); ?>

<section class="hero hero__small">
    <div class="hero__media">
        <?php the_post_thumbnail(); ?>
    </div>
    <div class="hero__content">
        <div class="wrapper">
            <h1><?php the_title(); ?></h1>
        </div>
    </div>
</section>


<section class="single section">
    <div class="wrapper">
        <h3 class="description"><?php the_content(); ?></h3>
        <div class="recette__texte">
            <div class="info_recette">
                <div class="info__pratique">

                    <?php if (get_field('cooking_time')) : ?>
                        <div class="info__display">
                            <h4>Temps de cuisson</h4>
                            <svg class="icon icon--lg">
                                <use href="#icon-timer"></use>
                            </svg>
                            <h3><?php the_field('cooking_time'); ?> min</h3>
                        </div>
                    <?php endif;?>

                    <?php if (get_field('nb_portion')) : ?>
                        <div class="info__display">
                            <h4>Nombre de portion</h4>
                            <svg class="icon icon--lg">
                                <use href="#icon-portion"></use>
                            </svg>
                            <h3><?php the_field('nb_portion'); ?></h3>
                        </div>
                    <?php endif;?>

                    <?php if (get_field('favorite_recipt')) : ?>
                        <h1 class="heart">&hearts;</h1>
                    <?php endif;?>
                </div>
                
                <div class="line"></div>
                <?php if (get_field('tip_list')) : ?>
                    <div class="info__tips"><?php the_field('tip_list'); ?></div>
                <?php endif;?>
            </div>

            <?php if( have_rows('steps') ):?>

                <div class="recette_steps">
                    <ol>
                        <?php while( have_rows('steps') ) : the_row();?>
                            <?php if (get_sub_field('step')) : ?>

                                <li><p><?php the_sub_field('step'); ?></p></li>

                            <?php endif;?>
                        <?php endwhile; ?>
                    </ol>
                </div>
             <?php endif; ?>
        </div>
    </div>

    <?php if( have_rows('gallery_repeater') ):?>

        <div class="recette_carousel">
            <div class="swiper" data-component="Carousel" data-loop>

                <div class="swiper-wrapper">

                <?php while( have_rows('gallery_repeater') ) : the_row();?>
                    <div class="swiper-slide">
                        
                        <div class="slide__media">
                            <?php 
                                $image = get_sub_field('img_recipe');
                                    if( !empty( $image ) ): ?>
                                        <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                                    <?php endif; ?>
                        </div>
                        <?php if (get_sub_field('img_legend')) : ?>
                            <div class="slide__content">
                                <h2><?php the_sub_field('img_legend'); ?></h2>
                            </div>
                        <?php endif;?>

                    </div>
                <?php endwhile; ?>
                </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    <?php endif; ?>
               

</section>

<?php get_footer(); ?>