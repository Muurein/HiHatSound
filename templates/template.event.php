<?php
    /*
    Template Name: Eventplanering
    */
?>

<?php get_header(); ?>

<h1>Eventplanering</h1>

<div class="info-section">
    <h2>Vad du får hjälp med</h2>

    <div class="info-flexbox">
        <?php
            query_posts('category_name=event-steg&posts_per_page=3');
            if(have_posts()) {
                while(have_posts()) {
                    the_post();
                    ?>

                    <article class="info-article">
                        
                        <div class="info-image-div">
                            <?php the_post_thumbnail('info-image', array('class' => 'info-image')); ?>
                        </div>
                                        
                        <h3><?php the_title(); ?></h3>
                        <p><?php the_content(); ?></p> <!--gör kanske om till en div, har det i kattcaf+eet och det är nog av en anledning-->

                    </article>
                    <?php
                }
            }
        ?>
    </div>
</div>

<img class="decoration-image" src="<?php echo get_template_directory_uri(); ?>/css/images/mixerbord1.png" alt="ett mixerbord" />

<!--fixa posts där thumbnails är bilderna och gör ett bildspel, om inte WP har ett bättre sätt att göra ett bildspel på-->


<?php get_footer(); ?>