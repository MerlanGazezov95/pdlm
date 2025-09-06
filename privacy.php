<?php
/*
Template Name: Privacy
*/
get_header();
?>
<main class="privacy" style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    <div class="container">
        <div class="ycont">
            <?php
            // Стандартный вывод содержимого страницы
            while ( have_posts() ) : the_post();
                the_content();
            endwhile;
            ?>
        </div>
    </div>
</main>
<?php get_footer(); ?>