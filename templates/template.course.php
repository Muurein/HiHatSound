<?php
    /*
    Template Name: Kurs
    */
?>

<?php get_header(); ?>

<div>
    <?php
        if(have_posts()) {
            while(have_posts()) {
                the_post();
                ?>
                                        
                <h1><?php the_title(); ?></h1>
                <div class="p-presentation"><?php the_content(); ?></div> 

                <?php
            }
        }
    ?>
</div>

<?php get_footer(); ?>
