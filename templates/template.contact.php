<?php
    /*
    Template Name: Kontakt
    */
?>


<?php get_header(); ?>

<main class="contact-page">


            <?php
                if(have_posts()) {
                    while(have_posts()) {
                        the_post();
                        ?>
                        
                        <div class="contact-layout">
                            <?php the_content(); ?>
                        </div>

                        <?php
                    }
                }
            ?>

</main>

<?php get_footer(); ?>
