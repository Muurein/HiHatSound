<?php
    /*
    Template Name: Eventplanering
    */
?>

<?php get_header(); ?>

<h1>Eventplanering</h1>

<div class="info-section">
    <h2 id="help-h2">Vad du får hjälp med</h2>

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
<?php
    $event_gallery = new WP_Query([
        // 'post_type' => 'post',
        // 'post_status' => 'publish',
        'category_name' => 'event-galleri',
        'posts_per_page' => 15,
        'orderby' => 'date',
        'order' => 'DESC',
        // 'ignore_sticky_posts' => true,
        'no_found_rows' => true,
        'meta_query' => [
            [
                'key' => '_thumbnail_id',
                'compare' => 'EXISTS',
            ],
        ],
    ]);

    if ($event_gallery->have_posts()) {
?>

    <section class="event-gallery-section">

        <h2>Bilder från våra event</h2>

        <div class="event-gallery" data-event-gallery>

            <button 
                class="event-gallery__button event-gallery__button--prev"
                type="button"
                aria-label="Visa föregående bild"
                disabled
            >
                <span aria-hidden="true">&#10094;</span>
            </button>

            <div class="event-gallery__track"
                 role="region"
                 aria-label="Bildspel från våra event"
                 tabindex="0">

                <?php
                    while ($event_gallery->have_posts()) :
                        $event_gallery->the_post();
                ?>

                    <figure class="event-gallery__slide">

                        <?php
                            echo wp_get_attachment_image(
                                get_post_thumbnail_id(),
                                'info-image',
                                false,
                                [
                                    'class' => 'info-image event-gallery__image',
                                    'loading' => 'lazy',
                                    'decoding' => 'async',
                                ]
                            );
                        ?>

                    </figure>

                <?php endwhile; ?>

            </div>

            <button class="event-gallery__button event-gallery__button--next" type="button" aria-label="Visa nästa bild">
                <span aria-hidden="true">&#10095;</span>
            </button>

        </div>
    </section>

<?php
    }

    wp_reset_postdata();
?>
<?php get_footer(); ?>