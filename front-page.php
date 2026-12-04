<?php get_header(); ?>

<main>
    <!-- <div class="hero-image-area">
        <img class="hero-image" src="<?php echo get_template_directory_uri(); ?>/css/images/hero.png" alt="ett mixerbord" />
        <a class="book-button-frontpage" href="<?php echo get_permalink(get_page_by_path('contact')); ?>">Boka ett första möte</a>
    </div> -->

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

    
    <!--Introduction to services-->
    <div class="info-section">

        <div class="info-flexbox">
            <?php
                query_posts('category_name=startsida-services&posts_per_page=2');
                if(have_posts()) {
                    while(have_posts()) {
                        the_post();
                        ?>

                        <article class="info-article">
                    
                            <div class="info-image-div">
                                <?php the_post_thumbnail('info-image', array('class' => 'info-image')); ?>
                         </div>
                                
                            <h3><?php the_title(); ?></h3>
                            <div><?php the_content(); ?></div> <!--gör kanske om till en div, har det i kattcaf+eet och det är nog av en anledning-->

                        </article>
                        <?php
                    }
                }
            ?>
        </div>
    </div>

    <img class="decoration-image" src="<?php echo get_template_directory_uri(); ?>/css/images/mixerbord1.png" alt="ett mixerbord" />

    <article class="home-course-article">
        <h2>Kurs i poddklippning</h2>
        <p>
            "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim  veniam.
        </p>
        <p>
            "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim  veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea  commodo consequat. Duis aute irure dolor in <a routerLink="/course">reprehenderi</a>.
        </p>
    </article>

</main>

<?php get_footer(); ?>