<?php
    /*
    Template Name: Kontakt
    */
?>


<?php get_header(); ?>

<div class="contact-flexbox">
    <div class="form-container">
        <?php
            if(have_posts()) {
                while(have_posts()) {
                    the_post();
                    ?>
                    
                    <div class="presentation-container">
                        <h1><?php the_title(); ?></h1>
                        <div class="p-presentation"><?php the_content(); ?></div> 
                    </div>

                    <?php
                }
            }
        ?>
    </div>
</div>

<?php get_footer(); ?>