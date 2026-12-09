<?php
/**
 * BPO — hero podstrony odsyłającej do marki „Meritoros usługi biznesowe”.
 * Nowe nazwy pól (bpo_hero_heading…), żeby stare treści z bazy nie nadpisały nowego układu.
 * Logotypy klientów: te same pola i ten sam wygląd co wcześniej (bpo_hero_logo_1…4).
 */
$eyebrow    = mer_field('bpo_hero_eyebrow',        __('Linia biznesowa Grupy Meritoros', 'meritoros'));
$heading    = mer_field('bpo_hero_heading',        __('Outsourcing procesów', 'meritoros'));
$accent     = mer_field('bpo_hero_heading_accent', __('w 10 dni', 'meritoros'));
$lead       = mer_field('bpo_hero_lead',           __('Przejmujemy procesy księgowe, kadrowe i płacowe średnich i większych firm. Usługi BPO rozwijamy teraz pod osobną marką: **Meritoros usługi biznesowe**.', 'meritoros'));
$cta_text   = mer_field('bpo_hero_cta_text',       __('Odwiedź Meritoros Usługi Biznesowe', 'meritoros'));
$cta_url    = mer_field('bpo_hero_cta_url',        'https://meritoros-outsourcing.pl/');
$logos_title = mer_field('bpo_hero_logos_title',   __('Zaufało nam ponad 1200 klientów', 'meritoros'));

$_img_base  = get_template_directory_uri() . '/images/';
$photo      = get_field('bpo_hero_photo');
$photo      = is_array($photo) ? $photo : ['url' => $_img_base . 'bpo-hero.jpg', 'alt' => __('Spotkanie biznesowe w biurze', 'meritoros')];
$brand_logo = get_field('bpo_hero_brand_logo');
$brand_logo = is_array($brand_logo) ? $brand_logo : ['url' => $_img_base . 'meritoros-uslugi-biznesowe-kolor.svg', 'alt' => 'Meritoros usługi biznesowe'];

$_logo_defaults = [
    ['url' => $_img_base . 'streamsoft.png', 'alt' => 'Streamsoft'],
    ['url' => $_img_base . 'sitech.png',     'alt' => 'Sitech'],
    ['url' => $_img_base . 'arco.svg',       'alt' => 'Arco'],
    ['url' => $_img_base . 'rofa.png',       'alt' => 'ROFA'],
];
$logos = [];
for ($i = 1; $i <= 4; $i++) {
    $acf = get_field("bpo_hero_logo_{$i}");
    $logos[] = is_array($acf) ? $acf : $_logo_defaults[$i - 1];
}
?>

<section id="bpo-hero" class="relative overflow-hidden bg-white flex flex-col">
    <div class="absolute top-0 right-0 z-0 w-[800px] h-[800px] bg-slate-50 rounded-full blur-3xl opacity-50 translate-x-1/3 -translate-y-1/4 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 z-0 w-[600px] h-[600px] bg-emerald-50 rounded-full blur-3xl opacity-30 -translate-x-1/3 translate-y-1/4 pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 w-full pt-36 pb-16 flex-1 flex flex-col justify-center hero-inner">

        <div class="flex items-center gap-2 text-sm text-slate-400 mb-6 hero-crumb">
            <span><?php esc_html_e('Strona główna', 'meritoros'); ?></span>
            <span>/</span>
            <span class="text-slate-600 font-medium"><?php echo mer_esc(get_the_title()); ?></span>
        </div>

        <div class="grid lg:grid-cols-[1.15fr_1fr] gap-12 lg:gap-16 items-center mb-12 hero-grid">
            <div>
                <?php if ($eyebrow) : ?>
                    <span class="mer-ub-text uppercase tracking-widest text-sm font-bold mb-6 block hero-chip"><?php echo mer_esc($eyebrow); ?></span>
                <?php endif; ?>
                <h1 class="hero-title text-pretty text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight mb-8 leading-[1.1]">
                    <?php echo mer_esc($heading); ?><?php if ($accent) : ?><br>
                    <span class="mer-ub-text"><?php echo mer_esc($accent); ?></span><?php endif; ?>
                </h1>
                <p class="text-base sm:text-lg text-slate-500 mb-10 leading-relaxed hero-lead">
                    <?php echo mer_esc($lead); ?>
                </p>
                <?php if ($cta_text) : ?>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="<?php echo esc_url($cta_url); ?>" class="mer-btn mer-ub-btn px-7 py-3.5 rounded-full text-white text-base font-semibold transition-colors flex items-center justify-center">
                            <?php echo mer_esc($cta_text); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Zdjęcie + logo marki „Meritoros usługi biznesowe” -->
            <div class="relative">
                <div class="hero-photo aspect-[4/3] lg:aspect-[5/4] rounded-3xl overflow-hidden bg-slate-100">
                    <img src="<?php echo esc_url($photo['url']); ?>" alt="<?php echo esc_attr($photo['alt'] ?? ''); ?>" class="w-full h-full object-cover" fetchpriority="high">
                </div>
                <div class="absolute left-3 bottom-3 sm:left-4 sm:bottom-4 rounded-xl mer-ub-soft px-4 py-3 shadow-xl">
                    <img src="<?php echo esc_url($brand_logo['url']); ?>" alt="<?php echo esc_attr($brand_logo['alt'] ?: 'Meritoros usługi biznesowe'); ?>" class="block h-7 sm:h-9 w-auto">
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-slate-100 hero-logos-wrap">
            <p class="text-base md:text-lg text-slate-500 font-medium mb-6 hero-logos-title">
                <?php echo mer_esc($logos_title); ?>
            </p>
            <style>
                .bpo-hero-logos { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; align-items: center; }
                .bpo-hero-logos img { width: auto; height: 36px; max-width: 100%; object-fit: contain; }
                @media (min-width: 640px) {
                    .bpo-hero-logos { display: flex; justify-content: space-between; align-items: center; gap: 2.5rem; }
                    .bpo-hero-logos img { height: 40px; max-width: 180px; }
                }
            </style>
            <div class="bpo-hero-logos">
                <?php foreach ($logos as $logo) : ?>
                    <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt'] ?: __('Logo klienta', 'meritoros')); ?>" loading="lazy">
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>
