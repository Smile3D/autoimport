<?php
/**
 * Синхронізує (імпортує) усі групи полів ACF, описані через Local JSON
 * в acf-json/, у базу даних — так само, як робить кнопка "Sync" на
 * сторінці Custom Fields → Field Groups в адмінці.
 *
 * Потрібно один раз після клонування репозиторію (або будь-коли, якщо
 * групи існують лише в JSON і показують "0 полів" у списку Field Groups —
 * це відбувається саме тому, що для них ще немає відповідного посту в БД).
 *
 * Запуск: wp eval-file scripts/sync-acf-json.php
 * Ідемпотентний, безпечно запускати повторно — сам шукає існуючий пост
 * за ключем групи (post_name) і оновлює його, а не створює дублікат.
 */

if ( ! function_exists( 'acf_get_local_json_files' ) || ! function_exists( 'acf_import_field_group' ) ) {
    WP_CLI::error( 'ACF (Pro) не активний або застарілий — функції Local JSON недоступні.' );
}

$local_json_files = acf_get_local_json_files();

if ( empty( $local_json_files ) ) {
    WP_CLI::warning( 'Жодного файлу в acf-json/ не знайдено (перевір acf/settings/load_json).' );
    return;
}

$synced_count = 0;

// ВАЖЛИВО: acf_import_field_group() під час імпорту сама викликає дію
// "acf/update_field_group", на яку слухає Local JSON і одразу ж
// експортує групу НАЗАД у файл — але в цей момент фільтри ACF ще
// тимчасово вимкнені (acf_disable_filters() всередині import_post()),
// через що acf_get_fields() повертає порожній масив, і експорт
// перезаписує JSON-файл з "fields": [] — реальна причина, чому такий
// скрипт без цього фікса тихо трощив усі акуратно написані JSON-файли.
// Синхронізація ЗІ значень JSON ніколи не повинна писати НАЗАД у JSON —
// тому просто вимикаємо автоекспорт на час цього скрипта.
acf_update_setting( 'json', false );

foreach ( $local_json_files as $field_group_key => $file_path ) {
    $field_group = acf_get_field_group( $field_group_key );

    if ( ! $field_group ) {
        WP_CLI::warning( "Не вдалося прочитати групу {$field_group_key} з {$file_path}." );
        continue;
    }

    // КРИТИЧНО: acf_get_field_group() САМ ПО СОБІ не додає ключ 'fields'
    // у повернутий масив — це окрема функція. Без явного виклику
    // acf_get_fields() тут $field_group['fields'] порожній, і
    // acf_import_field_group() імпортує ЛИШЕ налаштування групи (назву,
    // location), не створюючи жодного дочірнього посту "acf-field" —
    // саме тому візуальний редактор полів в адмінці показував порожній/
    // дефолтний рядок "Текст" замість реальних Repeater/Select/Number.
    $field_group['fields'] = acf_get_fields( $field_group );

    // acf_get_field_group() у "local=json"-режимі повертає ID=0, навіть
    // якщо відповідний пост уже є в базі (JSON вважається пріоритетним
    // джерелом). Без явного пошуку існуючого посту за ключем
    // acf_import_field_group() щоразу створював би НОВИЙ дублікат замість
    // оновлення наявного — саме так набралися десятки дублів.
    $existing_post = get_page_by_path( $field_group_key, OBJECT, 'acf-field-group' );
    if ( $existing_post ) {
        $field_group['ID'] = $existing_post->ID;
    }

    acf_import_field_group( $field_group );
    WP_CLI::log( "Синхронізовано: {$field_group['title']} ({$field_group_key}), полів: " . count( $field_group['fields'] ) );
    $synced_count++;
}

acf_update_setting( 'json', true );

WP_CLI::success( "Синхронізовано {$synced_count} груп(и) полів ACF з Local JSON у базу даних." );
