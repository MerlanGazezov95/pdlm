
<?php
/*
Template Name: 404
*/
get_header();
?>
<?php $lang = function_exists('pll_current_language') ? pll_current_language() : 'ru'; ?>   
<main class="error" style="min-height: 80vh; display: flex; align-items: center; justify-content: center;">
    <section id="first error" class="wrapper wrapper--error">
        <div class="ycont ycont--first">
            <div class="error">
                <h1 class="first__title"><?= $lang === 'en' ? 'Oops!' : 'Упс!'; ?></h1> 
                <p class="first__descript">
                    <?= $lang === 'en' ? 'Oops, we can\'t seem to find what you\'re looking for. Please visit our homepage for more information.' : 'Упс! Похоже, мы не можем найти то, что вы ищете. Посетите нашу домашнюю страницу, чтобы получить более подробную информацию.'; ?>
                </p>
                <button class="promo__btn">
                    <?= $lang === 'en' ? '<a href="https://asora-bay-island.com/">Back to Home</a>' : '<a href="https://asora-bay-island.com/ru/glavnaya/">Вернуться на главную</a>'; ?>
                </button> 
            </div> 
        </div>
    </section>
</main>
<?php get_footer(); ?>