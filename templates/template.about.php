<?php
    /*
    Template Name: Om mig
    */
?>

<?php get_header(); ?>

<div class="about-flexbox">
    <div class="about-presentation">
        <?php
            if(have_posts()) {
                while(have_posts()) {
                    the_post();
                    ?>
                                        
                <h1><?php the_title(); ?></h1>

                <div class="about-image-small">
                    <img class="about-image" src="<?php echo get_template_directory_uri(); ?>/css/images/Aiat.jpg" alt="Aiat Almonsour" />
                </div>

                <div class="p-presentation"><?php the_content(); ?></div> 

                <div class="about-image-large">
                    <img class="about-image" src="<?php echo get_template_directory_uri(); ?>/css/images/Aiat.jpg" alt="Aiat Almonsour" />
                </div>

                <?php
            }
        }
    ?>


    <!-- <div class="about-presentation">
        <h1 class="about-h1">Om mig</h1>
        
        <div class="about-image-small">
            <img class="about-image" src="/css/images/Aiat.jpg" alt="Aiat Almonsour" />
        </div>

        <p class="about-presentation-p">
            "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et  dolore magna aliqua. Ut enim ad minim  veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip 
            ex ea  commodo consequat. Duis aute irure dolor in reprehenderit in voluptate  velit esse cillum dolore eu 
            fugiat nulla pariatur. Excepteur sint  occaecat cupidatat non proident, sunt in culpa qui officia deserunt  
            mollit anim id est laborum."
        </p>

        <p class="about-presentation-p">
            "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et 
            dolore magna aliqua. Ut enim ad minim  veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip 
            ex ea  commodo consequat. Duis aute irure dolor in reprehenderit in voluptate  velit esse cillum dolore eu 
            fugiat nulla pariatur. Excepteur sint  occaecat cupidatat non proident, sunt in culpa qui officia deserunt  
            mollit anim id est laborum."
        </p>

        <p class="about-presentation-p">
            Jag kommer också börja erbjuda en <a class="link-to" href="#">kurs</a>. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim  veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea  commodo consequat.
        </p>
    </div>

    <div class="about-image-large">
        <img class="about-image" src="/css/images/Aiat.jpg" alt="Aiat Almonsour" />-->
    </div>
</div> 

<?php get_footer(); ?>