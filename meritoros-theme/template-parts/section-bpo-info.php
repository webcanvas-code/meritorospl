<?php
/**
 * BPO — komunikat, punkty, kafelki „Rozwiązania w ramach BPO”, procesy, nagrody i certyfikaty.
 * Nowe nazwy pól (bpo_info_heading…), żeby stare treści z bazy nie nadpisały nowego układu.
 */
$heading = mer_field('bpo_info_heading', __('Stabilne procesy. Rzetelne dane. **Spokój zarządu.**', 'meritoros'));
$lead    = mer_field('bpo_info_lead',    __('Meritoros usługi biznesowe to linia biznesowa Grupy Meritoros dla firm, które chcą przekazać na zewnątrz całe procesy finansowo-kadrowe. Zapewniamy ciągłość i bezpieczeństwo bez budowania własnego zespołu. Pełną ofertę, kalkulator korzyści i opis startu współpracy znajdziesz na nowej stronie marki.', 'meritoros'));

$_lines = function (string $raw): array {
    $raw = str_replace(["\r\n", "\r"], "\n", trim($raw));
    return array_values(array_filter(array_map('trim', preg_split('/\n+/', $raw))));
};
$points = $_lines(mer_field('bpo_info_points', implode("\n", [
    __('Raportowanie zarządcze i sprawozdawcze', 'meritoros'),
    __('Cyfrowy obieg dokumentów', 'meritoros'),
    __('Pełna zastępowalność i ciągłość obsługi', 'meritoros'),
    __('Gotowość do skalowania', 'meritoros'),
])));

$tiles_label = mer_field('bpo_tiles_label', __('Rozwiązania w ramach BPO', 'meritoros'));
$_tile_defaults = [
    1 => ['life-buoy',       __('BPO Rescue', 'meritoros'),               __('Szybka pomoc przy zaległościach lub utracie ciągłości: diagnoza, uporządkowanie i przejęcie bieżącej obsługi.', 'meritoros')],
    2 => ['clock',           __('Obsługa przejściowa', 'meritoros'),      __('Czasowa obsługa procesu do czasu powrotu lub zatrudnienia pracownika.', 'meritoros')],
    3 => ['clipboard-check', __('Przygotowanie do audytu', 'meritoros'),  __('Uporządkowanie rozrachunków i dokumentacji przed badaniem, we współpracy z biegłym rewidentem.', 'meritoros')],
    4 => ['users',           __('Sieć ekspertów', 'meritoros'),           __('Dostęp do specjalistów dobranych do problemu; Meritoros koordynuje i odpowiada za całość.', 'meritoros')],
];
$tiles = [];
foreach ($_tile_defaults as $i => [$icon, $title, $text]) {
    $tiles[] = [
        'icon'  => "bpo_tile{$i}_icon",
        'iconf' => $icon,
        'title' => mer_field("bpo_tile{$i}_title", $title),
        'text'  => mer_field("bpo_tile{$i}_text",  $text),
    ];
}

$proc_label = mer_field('bpo_proc_label', __('Procesy, które przejmujemy:', 'meritoros'));
$processes  = $_lines(mer_field('bpo_proc_items', implode("\n", [
    __('Księga główna', 'meritoros'),
    __('Zobowiązania', 'meritoros'),
    __('Należności', 'meritoros'),
    __('Kadry', 'meritoros'),
    __('Płace', 'meritoros'),
])));

$cert_label = mer_field('bpo_cert_label', __('Nagrody i certyfikaty', 'meritoros'));
$_img = get_template_directory_uri() . '/images/';
$_cert_defaults = [
    1 => ['url' => $_img . 'forbes-crop.png',      'alt' => 'Diamenty Miesięcznika Forbes 2024', 'class' => 'h-24'],
    2 => ['url' => $_img . 'logo_gazele.png',      'alt' => 'Gazele Biznesu',                    'class' => 'h-20'],
    3 => ['url' => $_img . 'ISO_27001-dark.svg',   'alt' => 'ISO 27001',                         'class' => 'h-24'],
    4 => ['url' => $_img . 'ISO_9001_cert.png',    'alt' => 'ISO 9001:2015',                     'class' => 'h-24'],
];
$certs = [];
foreach ($_cert_defaults as $i => $def) {
    $acf = get_field("bpo_cert_{$i}");
    $certs[] = is_array($acf) ? ['url' => $acf['url'], 'alt' => $acf['alt'] ?: $def['alt'], 'class' => $def['class']] : $def;
}

$cta_text = mer_field('bpo_info_cta_text', __('Zobacz pełną ofertę BPO', 'meritoros'));
$cta_url  = mer_field('bpo_info_cta_url',  'https://meritoros-outsourcing.pl/');
?>

<section id="bpo-info" class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 w-full">

        <div class="grid lg:grid-cols-2 gap-12 lg:gap-24 mb-16">
            <div>
                <h2 class="text-pretty text-4xl md:text-5xl font-bold tracking-tight mb-6 leading-tight">
                    <?php echo mer_esc($heading); ?>
                </h2>
                <p class="text-lg text-slate-500 leading-relaxed">
                    <?php echo mer_esc($lead); ?>
                </p>
            </div>
            <?php if ($points) : ?>
                <ul class="space-y-4 flex flex-col justify-center">
                    <?php foreach ($points as $point) : ?>
                        <li class="flex items-start gap-3">
                            <i data-lucide="check-circle-2" stroke-width="1.5" class="w-6 h-6 mer-ub-text shrink-0 mt-0.5"></i>
                            <span class="text-lg text-slate-700"><?php echo mer_esc($point); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <?php if ($tiles_label) : ?>
            <p class="mer-ub-text uppercase tracking-widest text-sm font-bold mb-5"><?php echo mer_esc($tiles_label); ?></p>
        <?php endif; ?>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php foreach ($tiles as $tile) : ?>
                <div class="bg-slate-50 border border-slate-100 rounded-2xl p-6 lg:p-7">
                    <div class="w-12 h-12 rounded-xl mer-ub-soft flex items-center justify-center mb-5">
                        <?php echo mer_icon($tile['icon'], $tile['iconf'], 'w-6 h-6 mer-ub-text'); ?>
                    </div>
                    <h3 class="text-lg font-bold tracking-tight mb-2"><?php echo mer_esc($tile['title']); ?></h3>
                    <p class="text-sm text-slate-500 leading-relaxed"><?php echo mer_esc($tile['text']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($processes) : ?>
            <div class="mt-8 flex flex-wrap gap-2.5 items-center">
                <span class="text-base font-semibold text-slate-900 mr-2"><?php echo mer_esc($proc_label); ?></span>
                <?php foreach ($processes as $process) : ?>
                    <span class="inline-flex items-center rounded-full mer-ub-chip px-4 py-2 text-sm font-semibold"><?php echo mer_esc($process); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="mt-16 pt-10 border-t border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div>
                <p class="text-base font-semibold text-slate-500 mb-5"><?php echo mer_esc($cert_label); ?></p>
                <div class="flex flex-wrap items-center gap-x-12 gap-y-8">
                    <?php foreach ($certs as $cert) : ?>
                        <img src="<?php echo esc_url($cert['url']); ?>" alt="<?php echo esc_attr($cert['alt']); ?>" class="<?php echo esc_attr($cert['class']); ?> w-auto object-contain" loading="lazy">
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if ($cta_text) : ?>
                <a href="<?php echo esc_url($cta_url); ?>" class="mer-ub-btn shrink-0 px-7 py-3.5 rounded-full text-white text-base font-semibold transition-colors inline-flex items-center justify-center self-start lg:self-auto">
                    <?php echo mer_esc($cta_text); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
