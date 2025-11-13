<style>
    .hero-placeholder {

    }
</style>
<?php
global $post;

/*if (has_post_thumbnail()) {
    $image_sizes = get_intermediate_image_sizes();
    $image_alt = get_post_meta(get_post_meta($post->ID)['_thumbnail_id'][0], '_wp_attachment_image_alt', true);
    $hero_arr = [];
    $hero_arr['full'] = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'full')[0];
    foreach ($image_sizes as $image_size) {
        $image_url = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), $image_size)[0];
        $hero_arr[$image_size] = $image_url;
    }
}*/

if(get_field('hero_image_desktop')) {
    sectionInlineCssBg('page-hero', get_field('hero_image_mobile') ? get_field('hero_image_mobile') : null, get_field('hero_image_desktop'));
}
?>


<section class="hero-wrapper fade-in-block">
    <div class="hero-placeholder"></div>
    <div class="page-hero">
        <div class="container">
            <?php if (get_field('page_hero_title')) : ?>
                <h1><?= get_field('page_hero_title') ?></h1>
            <?php endif ?>
            <?php if (get_field('page_hero_text')) : ?>
                <p><?= get_field('page_hero_text') ?></p>
            <?php endif ?>
        </div>
    </div>
</section>
