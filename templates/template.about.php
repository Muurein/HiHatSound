<?php
    /*
    Template Name: Om mig
    */
?>

<?php get_header(); ?>

<div class="about-flexbox">
    <div id="about-presentation">
        <?php
            if(have_posts()) {
                while(have_posts()) {
                    the_post();
                    ?>
                                        
                <h1 class="about-h1"><?php the_title(); ?></h1>

                <div class="about-image-small">
                    <img class="about-image" src="<?php echo get_template_directory_uri(); ?>/css/images/Aiat.jpg" alt="Aiat Almonsour" />
                </div>

                <div class="p-presentation"><?php the_content(); ?></div> 
    </div>

    <div class="about-image-large">
        <img class="about-image" src="<?php echo get_template_directory_uri(); ?>/css/images/Aiat.jpg" alt="Aiat Almonsour" />
    </div>

    <?php
            }
        }
    ?>
    
</div> 

<?php get_footer(); ?>