<?php
/* Template Name: BPO */
get_header();

// Blog: wpisy z kategorii BPO (domyślnie ID 27), z własnym tytułem
$_bpo_blog_cat = (int) mer_field('bpo_blog_category', 27);
?>
<main class="bg-white text-slate-900 antialiased">
    <?php get_template_part('template-parts/section', 'bpo-hero'); ?>
    <?php get_template_part('template-parts/section', 'bpo-info'); ?>
    <?php get_template_part('template-parts/section', 'bpo-historie'); ?>
    <?php get_template_part('template-parts/section', 'blog', [
        'category' => $_bpo_blog_cat,
        'label'    => mer_field('bpo_blog_label', __('Wiedza i aktualności', 'meritoros')),
        'title'    => mer_field('bpo_blog_title', __('Wiedza o **outsourcingu procesów**', 'meritoros')),
    ]); ?>
</main>
<?php get_footer(); ?>
