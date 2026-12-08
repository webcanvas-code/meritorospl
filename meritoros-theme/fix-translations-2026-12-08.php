<?php
/**
 * Jednorazowy skrypt: tłumaczenia (EN/UK/RU) tekstów nowej, uproszczonej strony BPO
 * w WPML String Translation (domyślne teksty z __() w section-bpo-hero/info i page-bpo).
 *
 * Uruchomienie: /wp-admin/admin.php?mer_fix_translations_2026_12_08=1
 */
add_action('admin_init', function () {
    if (empty($_GET['mer_fix_translations_2026_12_08']) || !current_user_can('manage_options')) {
        return;
    }

    if (!function_exists('icl_add_string_translation') || !function_exists('icl_get_string_id')) {
        wp_die('WPML String Translation nie jest aktywne.');
    }

    $context = 'meritoros';

    $strings = [
        'Linia biznesowa Grupy Meritoros' => ['en' => 'A business line of the Meritoros Group', 'uk' => 'Напрям бізнесу Групи Meritoros', 'ru' => 'Направление бизнеса Группы Meritoros'],
        'Outsourcing procesów' => ['en' => 'Process outsourcing', 'uk' => 'Аутсорсинг процесів', 'ru' => 'Аутсорсинг процессов'],
        'w 10 dni' => ['en' => 'in 10 days', 'uk' => 'за 10 днів', 'ru' => 'за 10 дней'],
        'Przejmujemy procesy księgowe, kadrowe i płacowe średnich i większych firm. Usługi BPO rozwijamy teraz pod osobną marką: **Meritoros usługi biznesowe**.' => ['en' => 'We take over accounting, HR and payroll processes for medium-sized and larger companies. We are now developing our BPO services under a separate brand: **Meritoros usługi biznesowe**.', 'uk' => 'Ми беремо на себе бухгалтерські, кадрові та зарплатні процеси середніх і великих компаній. Тепер ми розвиваємо послуги BPO під окремим брендом: **Meritoros usługi biznesowe**.', 'ru' => 'Мы берём на себя бухгалтерские, кадровые и зарплатные процессы средних и крупных компаний. Теперь мы развиваем услуги BPO под отдельным брендом: **Meritoros usługi biznesowe**.'],
        'Odwiedź Meritoros Usługi Biznesowe' => ['en' => 'Visit Meritoros Usługi Biznesowe', 'uk' => 'Відвідайте Meritoros Usługi Biznesowe', 'ru' => 'Посетите Meritoros Usługi Biznesowe'],
        'Spotkanie biznesowe w biurze' => ['en' => 'Business meeting in an office', 'uk' => 'Ділова зустріч в офісі', 'ru' => 'Деловая встреча в офисе'],
        'Stabilne procesy. Rzetelne dane. **Spokój zarządu.**' => ['en' => 'Stable processes. Reliable data. **Peace of mind for the board.**', 'uk' => 'Стабільні процеси. Надійні дані. **Спокій правління.**', 'ru' => 'Стабильные процессы. Надёжные данные. **Спокойствие правления.**'],
        'Meritoros usługi biznesowe to linia biznesowa Grupy Meritoros dla firm, które chcą przekazać na zewnątrz całe procesy finansowo-kadrowe. Zapewniamy ciągłość i bezpieczeństwo bez budowania własnego zespołu. Pełną ofertę, kalkulator korzyści i opis startu współpracy znajdziesz na nowej stronie marki.' => ['en' => 'Meritoros usługi biznesowe is a business line of the Meritoros Group for companies that want to outsource entire finance and HR processes. We ensure continuity and security without you having to build your own team. The full offer, a benefits calculator and a description of how cooperation starts are available on the brand’s new website.', 'uk' => 'Meritoros usługi biznesowe — це напрям бізнесу Групи Meritoros для компаній, які хочуть передати на аутсорсинг цілі фінансові та кадрові процеси. Ми забезпечуємо безперервність і безпеку без необхідності створювати власну команду. Повну пропозицію, калькулятор вигод і опис початку співпраці ви знайдете на новому сайті бренду.', 'ru' => 'Meritoros usługi biznesowe — это направление бизнеса Группы Meritoros для компаний, которые хотят передать на аутсорсинг целые финансовые и кадровые процессы. Мы обеспечиваем непрерывность и безопасность без необходимости создавать собственную команду. Полное предложение, калькулятор выгод и описание начала сотрудничества вы найдёте на новом сайте бренда.'],
        'Raportowanie zarządcze i sprawozdawcze' => ['en' => 'Management and statutory reporting', 'uk' => 'Управлінська та фінансова звітність', 'ru' => 'Управленческая и финансовая отчётность'],
        'Cyfrowy obieg dokumentów' => ['en' => 'Digital document workflow', 'uk' => 'Цифровий документообіг', 'ru' => 'Цифровой документооборот'],
        'Pełna zastępowalność i ciągłość obsługi' => ['en' => 'Full substitutability and continuity of service', 'uk' => 'Повна взаємозамінність і безперервність обслуговування', 'ru' => 'Полная взаимозаменяемость и непрерывность обслуживания'],
        'Gotowość do skalowania' => ['en' => 'Ready to scale', 'uk' => 'Готовність до масштабування', 'ru' => 'Готовность к масштабированию'],
        'Rozwiązania w ramach BPO' => ['en' => 'BPO solutions', 'uk' => 'Рішення в рамках BPO', 'ru' => 'Решения в рамках BPO'],
        'BPO Rescue' => ['en' => 'BPO Rescue', 'uk' => 'BPO Rescue', 'ru' => 'BPO Rescue'],
        'Szybka pomoc przy zaległościach lub utracie ciągłości: diagnoza, uporządkowanie i przejęcie bieżącej obsługi.' => ['en' => 'Fast help with backlogs or lost continuity: diagnosis, putting things in order and taking over day-to-day service.', 'uk' => 'Швидка допомога при заборгованостях або втраті безперервності: діагностика, впорядкування та перебирання поточного обслуговування.', 'ru' => 'Быстрая помощь при задолженностях или потере непрерывности: диагностика, наведение порядка и принятие текущего обслуживания.'],
        'Obsługa przejściowa' => ['en' => 'Interim service', 'uk' => 'Тимчасове обслуговування', 'ru' => 'Временное обслуживание'],
        'Czasowa obsługa procesu do czasu powrotu lub zatrudnienia pracownika.' => ['en' => 'Temporary handling of a process until an employee returns or is hired.', 'uk' => 'Тимчасове ведення процесу до повернення або найму працівника.', 'ru' => 'Временное ведение процесса до возвращения или найма сотрудника.'],
        'Przygotowanie do audytu' => ['en' => 'Audit preparation', 'uk' => 'Підготовка до аудиту', 'ru' => 'Подготовка к аудиту'],
        'Uporządkowanie rozrachunków i dokumentacji przed badaniem, we współpracy z biegłym rewidentem.' => ['en' => 'Putting settlements and documentation in order before the audit, in cooperation with the statutory auditor.', 'uk' => 'Впорядкування розрахунків і документації перед перевіркою у співпраці з аудитором.', 'ru' => 'Приведение в порядок расчётов и документации перед проверкой в сотрудничестве с аудитором.'],
        'Sieć ekspertów' => ['en' => 'Expert network', 'uk' => 'Мережа експертів', 'ru' => 'Сеть экспертов'],
        'Dostęp do specjalistów dobranych do problemu; Meritoros koordynuje i odpowiada za całość.' => ['en' => 'Access to specialists matched to the problem; Meritoros coordinates and takes responsibility for the whole.', 'uk' => 'Доступ до фахівців, підібраних під проблему; Meritoros координує роботу й відповідає за все.', 'ru' => 'Доступ к специалистам, подобранным под задачу; Meritoros координирует работу и отвечает за всё.'],
        'Procesy, które przejmujemy:' => ['en' => 'Processes we take over:', 'uk' => 'Процеси, які ми беремо на себе:', 'ru' => 'Процессы, которые мы берём на себя:'],
        'Księga główna' => ['en' => 'General ledger', 'uk' => 'Головна книга', 'ru' => 'Главная книга'],
        'Zobowiązania' => ['en' => 'Accounts payable', 'uk' => 'Кредиторська заборгованість', 'ru' => 'Кредиторская задолженность'],
        'Należności' => ['en' => 'Accounts receivable', 'uk' => 'Дебіторська заборгованість', 'ru' => 'Дебиторская задолженность'],
        'Kadry' => ['en' => 'HR', 'uk' => 'Кадри', 'ru' => 'Кадры'],
        'Płace' => ['en' => 'Payroll', 'uk' => 'Зарплата', 'ru' => 'Зарплата'],
        'Nagrody i certyfikaty' => ['en' => 'Awards and certificates', 'uk' => 'Нагороди та сертифікати', 'ru' => 'Награды и сертификаты'],
        'Zobacz pełną ofertę BPO' => ['en' => 'See the full BPO offer', 'uk' => 'Переглянути повну пропозицію BPO', 'ru' => 'Посмотреть полное предложение BPO'],
        'Wiedza o **outsourcingu procesów**' => ['en' => 'Insights on **process outsourcing**', 'uk' => 'Знання про **аутсорсинг процесів**', 'ru' => 'Знания об **аутсорсинге процессов**'],
    ];

    $added   = 0;
    $updated = 0;
    $skipped = 0;

    foreach ($strings as $original => $translations) {
        do_action('wpml_register_single_string', $context, md5($original), $original);

        $string_id = icl_get_string_id($original, $context);
        if (!$string_id) {
            $string_id = icl_get_string_id($original, $context, md5($original));
        }

        if (!$string_id) {
            $skipped++;
            continue;
        }

        foreach ($translations as $lang => $translation) {
            $result = icl_add_string_translation($string_id, $lang, $translation, ICL_TM_COMPLETE);
            if ($result) {
                $added++;
            } else {
                $updated++;
            }
        }
    }

    $total = count($strings);
    wp_die(
        "<h2>Tłumaczenia zaktualizowane</h2>
         <p>Stringów: <strong>{$total}</strong></p>
         <p>Dodane: <strong>{$added}</strong></p>
         <p>Zaktualizowane: <strong>{$updated}</strong></p>
         <p>Pominięte (nie znaleziono ID): <strong>{$skipped}</strong></p>
         <p><a href='" . admin_url('admin.php?page=wpml-string-translation%2Fmenu%2Fstring-translation.php&context=meritoros') . "'>→ Sprawdź w WPML String Translation</a></p>",
        'Fix translations 2026-12-08',
        ['back_link' => true]
    );
});
