<?php get_header(); ?>

<section class="hero">
    <div class="hero__media">
        <?php the_post_thumbnail(); ?>
    </div>
    <div class="hero__content">
        <div class="wrapper">
            <?php the_content(); ?>
            
            <?php if (get_field('cta_link')) : ?>
                <a href="<?php the_field('cta_link'); ?>" class="btn">
                    <?php if (get_field('cta_texte')) : ?>
                        <?php the_field('cta_texte'); ?>
                    <?php endif;?>
                </a>
            <?php endif;?>

        </div>
    </div>
</section>

<section class="favorite section">
    <div class="wrapper">

        <?php if (get_field('section_title')) : ?>
            <h1><?php the_field('section_title'); ?></h1>
        <?php endif;?>


          <?php 

                $arg = array(
                    'post_type' => 'recette',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    'order' => 'asc',
                    'meta_query' => array(
                                        array(
                                            'key'   => 'favorite_recipt',
                                            'value' => '1',
                                        )
                                    )

                );
                $query = new WP_Query($arg);
        ?>
        <div class="fav_recettes">
  
                <?php if ($query->have_posts()) : ?>
                    <?php while ($query->have_posts()) : $query->the_post(); ?>

                        <a href="<?php the_permalink() ; ?>" class="recette_fav">
                            <div class="recette__media">
                                    <?php 
                                        $image = get_field('img_cover');
                                        if( !empty( $image ) ): ?>
                                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                                    <?php endif; ?>
                            </div>
                            <div class="recette__content">
                                <h2><?php the_title() ;?> 
                                <?php if (get_field('favorite_recipt')) : ?>
                                    &hearts;
                                <?php endif;?>
                                
                            </h2>
                                <?php if (get_field('recipe_description')) : ?>
                                    <p><?php the_field('recipe_description'); ?></p>
                                <?php endif;?>
                                
                            </div>
                        </a>

                    <?php endwhile ?>
                <?php endif ?>
            <?php wp_reset_postdata(); ?>

        </div>

    </div>
</section>

<?php get_footer(); ?>