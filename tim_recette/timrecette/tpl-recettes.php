<?php /* Template Name: LLeste des recettes */ ?>


<?php get_header(); ?>

    <?php 
        $arg = array(
            'post_type' => 'recette',
            'post_status' => 'publish',
            'posts_per_page' => -1,
        );

        $query = new WP_Query($arg);
    ?>
    <section class="archive section">
        <div class="wrapper">
            <h1><?php the_title(); ?></h1>
                <div class="fiches">
                <?php if ($query->have_posts()) : ?>
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                        
                            <a href="<?php the_permalink(); ?>" class="fiche_recette">
                                <div class="fiche__media">
                                    <?php 
                                        $image = get_field('img_cover');
                                        if( !empty( $image ) ): ?>
                                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                                    <?php endif; ?>
                                </div>
                                <div class="fiche__content">
                                    <h2><?php the_title() ;?>
                                        <?php if (get_field('favorite_recipt')) : ?>
                                            &hearts;
                                        <?php endif;?>
                                    </h2>
                                        <?php if (get_field('recipe_description')) : ?>
                                            <p><?php the_field('recipe_description'); ?></p>
                                        <?php endif;?>

                                <?php $categories = array();  ?>
                                    <?php foreach(get_the_category() as $category) :?>
                                        <?php array_push($categories, $category->name); ?>
                                    <?php endforeach ;?>

                                    <?php if ($categories) : ?>
                                        <h4>Type de repas</h4>
                                        <p class="categorie"><?php echo implode(', ', $categories); ?></p>
                                    <?php endif;?>
                                </div>
                            </a>
                        
                    <?php endwhile ?>
                <?php endif ?>
                </div>
            <?php wp_reset_postdata(); ?>
        </div>
    </section>
<?php get_footer(); ?>