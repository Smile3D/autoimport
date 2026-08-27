<?php get_header(); ?>

<?php
$hero_eyebrow      = get_field( 'hero_eyebrow' ) ?: 'AUTO IMPORT 1654 · ПРИГОН ПІД КЛЮЧ';
$hero_title_raw    = get_field( 'hero_title' ) ?: "ТВОЄ АВТО\nВЖЕ ЇДЕ.\nЗІ США ЧИ КОРЕЇ.";
$hero_title_lines  = preg_split( '/\r\n|\r|\n/', trim( $hero_title_raw ) );
$hero_description  = get_field( 'hero_description' ) ?: 'Підбираємо, викуповуємо на аукціоні, доставляємо та розмитнюємо авто під ключ — і показуємо кожен долар кошторису ще до старту. Без "раптом" на митниці.';

$hero_buttons = get_field( 'hero_buttons' );
if ( ! $hero_buttons ) {
    $hero_buttons = array(
        array(
            'button_link'  => array( 'title' => 'Підібрати авто безкоштовно', 'url' => '#final', 'target' => '' ),
            'button_style' => 'primary',
        ),
        array(
            'button_link'  => array( 'title' => 'Як це працює →', 'url' => '#process', 'target' => '' ),
            'button_style' => 'ghost',
        ),
    );
}

$hero_chips = get_field( 'hero_chips' );
if ( ! $hero_chips ) {
    $hero_chips = array(
        array( 'chip_text' => 'Договір з фіксованою ціною' ),
        array( 'chip_text' => 'VIN-перевірка кожного лота' ),
        array( 'chip_text' => 'Страхування вантажу' ),
    );
}

$cost_eyebrow      = get_field( 'cost_eyebrow' ) ?: 'ПРИКЛАД КОШТОРИСУ';
$cost_car_name     = get_field( 'cost_car_name' ) ?: 'Toyota Highlander 2021';
$cost_note         = get_field( 'cost_note' ) ?: 'Орієнтовний приклад · точний кошторис під ваше авто — за 15 хв від менеджера';
$cost_total_amount_raw = get_field( 'cost_total_amount' );
$cost_total_amount = ( '' !== $cost_total_amount_raw && null !== $cost_total_amount_raw ) ? (int) $cost_total_amount_raw : 18150;

$cost_rows_fallback = array(
    array( 'row_label' => 'Викуп на аукціоні', 'row_amount' => 14200, 'row_label_text' => '' ),
    array( 'row_label' => 'Морська доставка', 'row_amount' => 2100, 'row_label_text' => '' ),
    array( 'row_label' => 'Мито та ПДВ', 'row_amount' => 1850, 'row_label_text' => '' ),
    array( 'row_label' => 'Наші послуги', 'row_amount' => '', 'row_label_text' => 'Включено' ),
);
?>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <div class="eyebrow hero-eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></div>
            <h1>
                <?php
                $hero_title_line_count = count( $hero_title_lines );
                foreach ( $hero_title_lines as $hero_title_line_index => $hero_title_line ) :
                    if ( 1 === $hero_title_line_index ) :
                        ?>
                <span class="line"><span class="grad-text"><?php echo esc_html( $hero_title_line ); ?></span></span>
                        <?php
                    elseif ( $hero_title_line_index === $hero_title_line_count - 1 ) :
                        $hero_title_words     = explode( ' ', $hero_title_line );
                        $hero_title_last_word = array_pop( $hero_title_words );
                        $hero_title_line_rest = implode( ' ', $hero_title_words );
                        ?>
                <span class="line"><span><?php echo esc_html( $hero_title_line_rest ? $hero_title_line_rest . ' ' : '' ); ?><span class="red-text"><?php echo esc_html( $hero_title_last_word ); ?></span></span></span>
                        <?php
                    else :
                        ?>
                <span class="line"><span><?php echo esc_html( $hero_title_line ); ?></span></span>
                        <?php
                    endif;
                endforeach;
                ?>
            </h1>
            <p class="lead"><?php echo esc_html( $hero_description ); ?></p>
            <div class="hero-ctas">
                <?php foreach ( $hero_buttons as $hero_button ) :
                    $button_link  = $hero_button['button_link'];
                    $button_style = 'ghost' === $hero_button['button_style'] ? 'btn-ghost' : 'btn-primary';
                    $button_target = ! empty( $button_link['target'] ) ? $button_link['target'] : '';
                    ?>
                <a href="<?php echo esc_url( $button_link['url'] ); ?>" class="btn <?php echo esc_attr( $button_style ); ?>"<?php echo $button_target ? ' target="' . esc_attr( $button_target ) . '"' : ''; ?>><?php echo esc_html( $button_link['title'] ); ?></a>
                <?php endforeach; ?>
            </div>
            <div class="hero-chips">
                <?php foreach ( $hero_chips as $hero_chip ) : ?>
                <div class="hero-chip"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg> <?php echo esc_html( $hero_chip['chip_text'] ); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="hero-visual">
            <div class="cost-preview-plate">
                <div class="cost-preview-top">
                    <div class="cost-eyebrow"><?php echo esc_html( $cost_eyebrow ); ?></div>
                    <div class="cost-car-name"><?php echo esc_html( $cost_car_name ); ?></div>
                </div>
                <div class="cost-list">
                    <?php
                    starter_theme_render_cost_rows( $cost_rows_fallback );
                    ?>
                    <div class="cost-row total"><span>Разом</span><span data-count="<?php echo esc_attr( $cost_total_amount ); ?>">$0</span></div>
                </div>
                <div class="cost-note"><?php echo esc_html( $cost_note ); ?></div>
            </div>
        </div>
    </div>
    <div class="scroll-cue"><span>SCROLL</span><div class="line"><i></i></div></div>
</section>

<?php
$marquee_stats_fallback = array(
    array( 'stat_value' => '500+', 'stat_label' => 'авто розмитнено' ),
    array( 'stat_value' => '7', 'stat_label' => 'років на ринку' ),
    array( 'stat_value' => '45', 'stat_label' => 'днів у середньому "від лота до ключів"' ),
    array( 'stat_value' => '0%', 'stat_label' => 'прихованих платежів' ),
    array( 'stat_value' => '2', 'stat_label' => 'країни закупівлі: США та Корея' ),
);
?>

<!-- ===== MARQUEE ===== -->
<div class="marquee-strip">
    <div class="marquee-track" id="marqueeTrack">
        <?php
        starter_theme_render_marquee_stats( $marquee_stats_fallback );
        starter_theme_render_marquee_stats( $marquee_stats_fallback );
        ?>
    </div>
</div>

<?php
$pain_eyebrow         = get_field( 'pain_eyebrow' ) ?: 'ЗНАЙОМО?';
$pain_title_part_1    = get_field( 'pain_title_part_1' ) ?: 'ТАК ВИГЛЯДАЄ';
$pain_title_highlight = get_field( 'pain_title_highlight' ) ?: 'ТИПОВИЙ';
$pain_title_part_2    = get_field( 'pain_title_part_2' ) ?: 'ПРИГОН ЧЕРЕЗ "ПЕРЕВІРЕНОГО ХЛОПЦЯ"';
$pain_bridge_text     = get_field( 'pain_bridge_text' ) ?: 'Тому ми показуємо весь маршрут — і кошторис — до того, як ви заплатили перший долар';

$pain_cards_fallback = array(
    array(
        'card_title' => 'Фото не відповідають реальності',
        'card_text'  => 'На аукціонному фото — ідеальний бампер. У порту — тріщина рами, про яку "забули" сказати.',
    ),
    array(
        'card_title' => 'Тиша після оплати',
        'card_text'  => 'Гроші переведені, а на повідомлення "де авто" — відповідь "в дорозі, чекайте" тижнями.',
    ),
    array(
        'card_title' => 'Рахунок росте на митниці',
        'card_text'  => 'Кошторис "раптом" збільшується на $1500–2000 — і платити доводиться, бо авто вже у порту.',
    ),
);
?>

<!-- ===== PAIN ===== -->
<section class="pain">
    <div class="wrap">
        <div class="section-head reveal">
            <div class="section-tag"><?php echo esc_html( $pain_eyebrow ); ?></div>
            <h2><?php echo esc_html( $pain_title_part_1 ); ?> <span class="red-text"><?php echo esc_html( $pain_title_highlight ); ?></span> <?php echo esc_html( $pain_title_part_2 ); ?></h2>
        </div>
        <div class="pain-grid reveal">
            <?php starter_theme_render_pain_cards( $pain_cards_fallback ); ?>
        </div>
        <div class="bridge-line reveal">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            <?php echo esc_html( $pain_bridge_text ); ?>
        </div>
    </div>
</section>

<?php
$process_eyebrow     = get_field( 'process_eyebrow' ) ?: 'МАРШРУТ АВТО';
$process_title       = get_field( 'process_title' ) ?: 'Від лота на аукціоні — до ключів у вашій руці';
$process_description = get_field( 'process_description' ) ?: 'П\'ять етапів, на кожному з яких ви отримуєте фото, документ або підтвердження — жодного "чекайте, скоро".';
$process_button_text = get_field( 'process_button_text' ) ?: 'Розрахувати мій маршрут';
$process_button_url  = get_field( 'process_button_url' ) ?: '#final';

$process_stages_fallback = array(
    array(
        'stage_tag'         => 'Підбір · 1–2 дні',
        'stage_title'       => 'Підбір та перевірка авто',
        'stage_description' => 'Знаходимо лоти на Copart, IAAI та Encar під ваш бюджет, знімаємо VIN-звіт і надсилаємо повне відео стану — до будь-якої ставки.',
        'stage_icon'        => 'badge',
        'stage_meta_text'   => 'VIN + Carfax/AutoCheck',
    ),
    array(
        'stage_tag'         => 'Викуп · 1–3 дні',
        'stage_title'       => 'Викуп на аукціоні',
        'stage_description' => 'Робимо ставку від вашого імені, фіксуємо ціну лота в договорі — сума в кошторисі не змінюється після оплати.',
        'stage_icon'        => 'shield',
        'stage_meta_text'   => 'Договір з фіксованою ціною',
    ),
    array(
        'stage_tag'         => 'Доставка · 25–35 днів',
        'stage_title'       => 'Морське перевезення',
        'stage_description' => 'Контейнер або ро-ро до порту Європи, вантаж застрахований на повну вартість — трек судна надсилаємо особисто.',
        'stage_icon'        => 'insurance',
        'stage_meta_text'   => 'Страхування вантажу',
    ),
    array(
        'stage_tag'         => 'Розмитнення · 3–7 днів',
        'stage_title'       => 'Митне оформлення',
        'stage_description' => 'Розраховуємо мито та ПДВ заздалегідь, займаємось сертифікацією та СБКО — без несподіванок у фінальному чеку.',
        'stage_icon'        => 'document',
        'stage_meta_text'   => 'Кошторис фіксується наперед',
    ),
    array(
        'stage_tag'         => 'Видача · 1 день',
        'stage_title'       => 'Видача клієнту',
        'stage_description' => 'Особистий огляд авто перед видачею разом з вами, повний пакет документів — авто готове до реєстрації.',
        'stage_icon'        => 'check',
        'stage_meta_text'   => 'Огляд на місці з клієнтом',
    ),
);
?>

<!-- ===== PROCESS ===== -->
<section id="process" class="process">
    <div class="wrap">
        <div class="section-head reveal">
            <div class="section-tag"><?php echo esc_html( $process_eyebrow ); ?></div>
            <h2><?php echo esc_html( $process_title ); ?></h2>
            <p><?php echo esc_html( $process_description ); ?></p>
        </div>
        <div class="process-wrap" id="processWrap">
            <div class="route-rail"></div>
            <div class="route-progress" id="routeProgress"></div>
            <div class="route-marker" id="routeMarker"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg></div>

            <?php starter_theme_render_process_stages( $process_stages_fallback ); ?>
        </div>
        <div style="margin-top:56px;text-align:center" class="reveal">
            <a href="<?php echo esc_url( $process_button_url ); ?>" class="btn btn-primary"><?php echo esc_html( $process_button_text ); ?></a>
        </div>
    </div>
</section>

<?php
$adv_eyebrow = get_field( 'adv_eyebrow' ) ?: 'Чому саме ми';
$adv_title   = get_field( 'adv_title' ) ?: 'Прозорість там, де інші ховають деталі';

$adv_cards_fallback = array(
    array(
        'card_icon'  => 'estimate',
        'card_title' => 'Кошторис до копійки',
        'card_text'  => 'Повна сума — авто, доставка, мито, послуги — фіксується в договорі до оплати.',
    ),
    array(
        'card_icon'  => 'manager',
        'card_title' => 'Особистий менеджер',
        'card_text'  => 'Один контакт на весь маршрут — відповідає у Telegram протягом дня, а не "ага, передам колезі".',
    ),
    array(
        'card_icon'  => 'verification',
        'card_title' => 'Перевірка кожного лота',
        'card_text'  => 'VIN, Carfax/AutoCheck та відеоогляд перед ставкою — бачите стан авто раніше, ніж платите.',
    ),
    array(
        'card_icon'  => 'insurance',
        'card_title' => 'Страхування вантажу',
        'card_text'  => 'Морське перевезення застраховане на повну вартість авто на кожному етапі маршруту.',
    ),
    array(
        'card_icon'  => 'logistics',
        'card_title' => 'Власна логістика',
        'card_text'  => 'Перевірені перевізники в США, Кореї та портах Європи — без посередників, що піднімають ціну.',
    ),
    array(
        'card_icon'  => 'legal',
        'card_title' => 'Юридичний супровід',
        'card_text'  => 'Розмитнення, сертифікація та СБКО ведемо самі — ви отримуєте авто, готове до реєстрації.',
    ),
);
?>

<!-- ===== ADVANTAGES ===== -->
<section class="advantages">
    <div class="wrap">
        <div class="section-head reveal">
            <div class="section-tag"><?php echo esc_html( $adv_eyebrow ); ?></div>
            <h2><?php echo esc_html( $adv_title ); ?></h2>
        </div>
        <div class="adv-grid reveal">
            <?php starter_theme_render_advantage_cards( $adv_cards_fallback ); ?>
        </div>
    </div>
</section>

<?php
$sourcing_eyebrow = get_field( 'sourcing_eyebrow' ) ?: 'Звідки авто';
$sourcing_title   = get_field( 'sourcing_title' ) ?: 'США чи Корея — залежить від того, що вам треба';

$sourcing_panels_fallback = array(
    array(
        'panel_style'       => 'usa',
        'panel_flag_text'   => '🇺🇸 США · Copart / IAAI',
        'panel_title'       => 'Вибір та ціна',
        'panel_description' => 'Найбільші у світі аукціони страхових авто — величезний вибір позашляховиків, пікапів та маскулкарів за ціною нижче ринку.',
        'panel_features'    => array(
            'Позашляховики, пікапи, спорткари',
            'Ціна на 20–35% нижче українського ринку',
            'Повна історія по Carfax / AutoCheck',
        ),
    ),
    array(
        'panel_style'       => 'korea',
        'panel_flag_text'   => '🇰🇷 Корея · Encar',
        'panel_title'       => 'Пробіг та стан',
        'panel_description' => 'Дилерські trade-in програми з мінімальним пробігом та повною сервісною історією — ідеально для щоденного авто.',
        'panel_features'    => array(
            'Седани, кросовери, електромобілі',
            'Малий пробіг, одна доросла особа в обслуговуванні',
            'Дилерська сервісна книжка',
        ),
    ),
);
?>

<!-- ===== SOURCING SPLIT ===== -->
<section id="sourcing">
    <div class="wrap">
        <div class="section-head reveal">
            <div class="section-tag"><?php echo esc_html( $sourcing_eyebrow ); ?></div>
            <h2><?php echo esc_html( $sourcing_title ); ?></h2>
        </div>
        <div class="split reveal">
            <?php starter_theme_render_sourcing_panels( $sourcing_panels_fallback ); ?>
        </div>
    </div>
</section>

<?php
$urgency_badge_text      = get_field( 'urgency_badge_text' ) ?: 'Обмежена кількість місць';
$urgency_title_part_1    = get_field( 'urgency_title_part_1' ) ?: 'У серпні в роботу беремо лише';
$urgency_title_highlight = get_field( 'urgency_title_highlight' ) ?: '8 нових авто';
$urgency_description     = get_field( 'urgency_description' ) ?: 'Це не маркетинговий трюк — на менеджера припадає обмежена кількість активних маршрутів, щоб кожен клієнт отримував відповідь за хвилини, а не години.';
$urgency_slots_total_raw  = get_field( 'urgency_slots_total' );
$urgency_slots_filled_raw = get_field( 'urgency_slots_filled' );
$urgency_slots_total      = '' !== $urgency_slots_total_raw && null !== $urgency_slots_total_raw ? (int) $urgency_slots_total_raw : 8;
$urgency_slots_filled     = '' !== $urgency_slots_filled_raw && null !== $urgency_slots_filled_raw ? (int) $urgency_slots_filled_raw : 5;
$urgency_button_text     = get_field( 'urgency_button_text' ) ?: 'Зайняти місце в Telegram';
$urgency_button_url      = get_field( 'urgency_button_url' ) ?: 'https://t.me/autoimport1654';
?>

<!-- ===== URGENCY BANNER ===== -->
<div class="urgency">
    <div class="wrap urgency-inner">
        <div class="urgency-left reveal">
            <div class="urgency-badge">● <?php echo esc_html( $urgency_badge_text ); ?></div>
            <h3><?php echo esc_html( $urgency_title_part_1 ); ?> <span class="red-text"><?php echo esc_html( $urgency_title_highlight ); ?></span></h3>
            <p style="font-size:14px"><?php echo esc_html( $urgency_description ); ?></p>
            <div class="urgency-slots">
                <?php starter_theme_render_urgency_slots( $urgency_slots_filled, $urgency_slots_total ); ?>
            </div>
        </div>
        <div class="urgency-form reveal">
            <a href="<?php echo esc_url( $urgency_button_url ); ?>" class="btn btn-primary btn-sm" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg> <?php echo esc_html( $urgency_button_text ); ?></a>
        </div>
    </div>
</div>

<?php
$guarantees_eyebrow = get_field( 'guarantees_eyebrow' ) ?: 'Гарантії';
$guarantees_title   = get_field( 'guarantees_title' ) ?: 'Що захищає саме вас, а не лише нашу репутацію';

$guarantee_cards_fallback = array(
    array(
        'card_icon'  => 'check-circle',
        'card_title' => 'Гарантія відповідності',
        'card_text'  => 'Якщо реальний стан авто істотно розходиться з відео та звітом — повертаємо кошти за ставку до перевезення.',
    ),
    array(
        'card_icon'  => 'document',
        'card_title' => 'Фіксована сума в договорі',
        'card_text'  => 'Кошторис, підписаний на старті, не змінюється — жодних "додаткових зборів" на митниці.',
    ),
    array(
        'card_icon'  => 'shield',
        'card_title' => 'Юридична чистота',
        'card_text'  => 'Кожне авто перевіряємо на застави, розшук та обмеження перед ставкою — не лише після оплати.',
    ),
);
?>

<!-- ===== GUARANTEES ===== -->
<section id="guarantees">
    <div class="wrap">
        <div class="section-head reveal">
            <div class="section-tag"><?php echo esc_html( $guarantees_eyebrow ); ?></div>
            <h2><?php echo esc_html( $guarantees_title ); ?></h2>
        </div>
        <div class="guarantee-grid reveal">
            <?php starter_theme_render_guarantee_cards( $guarantee_cards_fallback ); ?>
        </div>
    </div>
</section>

<?php
$testimonials_eyebrow = get_field( 'testimonials_eyebrow' ) ?: 'Відгуки клієнтів';
$testimonials_title   = get_field( 'testimonials_title' ) ?: 'Що кажуть ті, хто вже отримав ключі';

$testimonial_items_fallback = array(
    array(
        'rating'        => 5,
        'review_text'   => 'Показали кошторис до копійки ще до оплати — на митниці сума не змінилась ні на гривню. Авто прийшло за 41 день.',
        'author_name'   => 'Дмитро К.',
        'author_detail' => 'Toyota Highlander, США',
    ),
    array(
        'rating'        => 5,
        'review_text'   => 'Менеджер відповідав навіть у вихідні. Відео авто зняли особисто на майданчику в Пусані — все співпало з описом.',
        'author_name'   => 'Ольга М.',
        'author_detail' => 'Hyundai Tucson, Корея',
    ),
    array(
        'rating'        => 5,
        'review_text'   => 'Другий раз привозжу авто саме тут — цінник нижче ринку і жодних сюрпризів на розмитненні.',
        'author_name'   => 'Роман С.',
        'author_detail' => 'Ford F-150, США',
    ),
);
?>

<!-- ===== TESTIMONIALS ===== -->
<section class="testimonials">
    <div class="wrap">
        <div class="section-head reveal">
            <div class="section-tag"><?php echo esc_html( $testimonials_eyebrow ); ?></div>
            <h2><?php echo esc_html( $testimonials_title ); ?></h2>
        </div>
        <div class="testi-grid reveal">
            <?php starter_theme_render_testimonial_cards( $testimonial_items_fallback ); ?>
        </div>
    </div>
</section>

<?php
$faq_eyebrow = get_field( 'faq_eyebrow' ) ?: 'Питання, що ставлять найчастіше';
$faq_title   = get_field( 'faq_title' ) ?: 'Все, що варто знати перед стартом';

$faq_items_fallback = array(
    array(
        'question' => 'Скільки коштує розмитнення авто?',
        'answer'   => 'Залежить від об\'єму двигуна, року випуску та типу авто. Точну суму рахуємо персонально та фіксуємо в договорі до оплати — без "приблизно".',
    ),
    array(
        'question' => 'Які документи потрібні від мене?',
        'answer'   => 'Паспорт та ідентифікаційний код для оформлення договору й митних документів. Решту готуємо ми — від інвойсу до сертифікату відповідності.',
    ),
    array(
        'question' => 'Що як стан авто на місці відрізняється від відео?',
        'answer'   => 'Таке трапляється рідко, бо ми знімаємо власне відео перед ставкою. Якщо розходження суттєве — діє гарантія відповідності з поверненням коштів.',
    ),
    array(
        'question' => 'Чи можна оформити розстрочку?',
        'answer'   => 'Так, працюємо з поетапною оплатою: викуп, доставка та розмитнення можна розбити на частини — деталі обговорює менеджер.',
    ),
    array(
        'question' => 'Що вигідніше — авто зі США чи з Кореї?',
        'answer'   => 'Якщо важлива ціна та вибір моделей — США. Якщо пробіг та стан "як новий" — Корея. На консультації підберемо варіант під ваш бюджет і задачі.',
    ),
);
?>

<!-- ===== FAQ ===== -->
<section id="faq">
    <div class="wrap">
        <div class="section-head reveal">
            <div class="section-tag"><?php echo esc_html( $faq_eyebrow ); ?></div>
            <h2><?php echo esc_html( $faq_title ); ?></h2>
        </div>
        <div class="faq-list reveal">
            <?php starter_theme_render_faq_items( $faq_items_fallback ); ?>
        </div>
    </div>
</section>

<?php
$final_eyebrow         = get_field( 'final_eyebrow' ) ?: 'Останній крок';
$final_title_raw       = get_field( 'final_title' ) ?: "ГОТОВІ ЗУСТРІТИ\nСВОЄ АВТО?";
$final_title_lines     = preg_split( '/\r\n|\r|\n/', trim( $final_title_raw ) );
$final_description     = get_field( 'final_description' ) ?: 'Залиште номер — менеджер зателефонує протягом 15 хвилин, підбере варіанти під бюджет і надішле перший кошторис того ж дня.';
$final_button_text     = get_field( 'final_button_text' ) ?: 'Отримати підбір авто в Telegram';
$final_button_url      = get_field( 'final_button_url' ) ?: 'https://t.me/autoimport1654';

$final_messengers_fallback = array(
    array(
        'messenger_icon'  => 'telegram',
        'messenger_label' => 'Telegram',
        'messenger_url'   => 'https://t.me/autoimport1654',
    ),
    array(
        'messenger_icon'  => 'viber',
        'messenger_label' => 'Viber',
        'messenger_url'   => '#',
    ),
    array(
        'messenger_icon'  => 'phone',
        'messenger_label' => 'Подзвонити',
        'messenger_url'   => 'tel:+380671654065',
    ),
);
?>

<!-- ===== FINAL CTA ===== -->
<section id="final" class="final-cta">
    <div class="wrap">
        <div class="section-tag reveal" style="justify-content:center;display:flex"><?php echo esc_html( $final_eyebrow ); ?></div>
        <h2 class="reveal"><?php echo implode( '<br>', array_map( 'esc_html', $final_title_lines ) ); ?></h2>
        <p class="lead reveal"><?php echo esc_html( $final_description ); ?></p>
        <div class="final-form reveal">
            <a href="<?php echo esc_url( $final_button_url ); ?>" class="btn btn-primary" target="_blank" rel="noopener"><?php echo starter_theme_get_messenger_icon_svg( 'telegram' ); ?> <?php echo esc_html( $final_button_text ); ?></a>
        </div>
        <div class="final-messengers reveal">
            <?php starter_theme_render_final_messengers( $final_messengers_fallback ); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
