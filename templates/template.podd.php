<?php
    /*
    Template Name: Poddklippning
    */
?>

<?php get_header(); ?>

<h1>Poddklippning</h1>

<div class="info-section">
    <h2 id="help-h2">Vad du får hjälp med</h2>

    <div class="info-flexbox">
        <?php
            query_posts('category_name=podd-steg&posts_per_page=3');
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

<section class=" prices info-section info-section-prices">
    <h2>Paket och priser</h2>
    <p class="p-presentation">Vid arbeten som ligger utanför paketen eller vid justeringar av befintliga paket - görs separat bedömning och offert på förfrågan</p> 

    <div class="prices-gridbox">
        <?php
            query_posts('category_name=podd-priser&posts_per_page=4');
            if(have_posts()) {
                while(have_posts()) {
                    the_post();
                    ?>

                    <article class="prices-article">
                        
                        <h3><?php the_title(); ?></h3>
                        <p><?php the_content(); ?></p> <!--gör kanske om till en div, har det i kattcaf+eet och det är nog av en anledning-->

                    </article>
                    <?php
                }
            }
        ?>
    </div>
</section>

<div class="image-and-button">
    <img class="decoration-image" src="<?php echo get_template_directory_uri(); ?>/css/images/laptop.png" alt="en laptop" />
    
    <div class="book-button-div">
            <h2>Vill du boka ett möte?</h2>
            <a class="brown-book-button" href="#">Boka</a>
    </div>
</div>

<!--A podd portfolio to show which podds the company has worked on-->
<h2 class="podds-h2" >Poddar jag har klippt</h2>
<div class="portfolio-flexbox portfolio-div">
    <?php 
        //sort posts by date
        $portfolio_query = new WP_Query([
            'category_name' => 'podd-portfolio',
            'orderby' => 'date',
            'order' => 'ASC',
            'posts_per_page' => -1
        ]);

        if($portfolio_query->have_posts()) {
            while($portfolio_query->have_posts()) {
                $portfolio_query->the_post();

                ?>

                <article class="portfolio-article">
                    <?php the_post_thumbnail('podd-image', array('class' => 'podd-image')); ?>

                    <h3><?php the_title(); ?></h3>

                    <div class="spotify-link">
                        <?php the_content(); ?>
                    </div>
                    <!-- <a class="spotify-link"><?php the_content(); ?></a> -->
                </article>

                <?php
            }
        }
    ?>
</div>


<?php get_footer(); ?>