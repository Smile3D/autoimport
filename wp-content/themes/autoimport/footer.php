<?php
$footer_description    = get_field( 'footer_description' ) ?: 'Авто з США та Кореї під ключ: підбір, викуп, доставка, розмитнення. Харків.';
$footer_office_city    = get_field( 'footer_office_city' ) ?: 'м. Харків';
$footer_office_hours   = get_field( 'footer_office_hours' ) ?: 'Пн–Сб, 9:00–19:00';
$footer_copyright_text = get_field( 'footer_copyright_text' ) ?: 'AUTO IMPORT 1654. Усі права захищено.';
$footer_privacy_label  = get_field( 'footer_privacy_label' ) ?: 'Політика конфіденційності';

$footer_contacts_fallback = array(
    array( 'contact_label' => '+380 67 165 40 65', 'contact_url' => 'tel:+380671654065' ),
    array( 'contact_label' => 'Telegram · @autoimport1654', 'contact_url' => '#' ),
    array( 'contact_label' => 'Instagram', 'contact_url' => '#' ),
);
?>

<!-- ===== FOOTER ===== -->
<footer>
    <div class="wrap">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="logo-mark" style="margin-bottom:16px">
                    <?php starter_theme_render_site_logo( '1654' ); ?>
                </div>
                <p style="max-width:260px"><?php echo esc_html( $footer_description ); ?></p>
            </div>
            <div class="footer-col">
                <h4>Навігація</h4>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'items_wrap'     => '%3$s',
                    'fallback_cb'    => 'starter_theme_footer_nav_fallback',
                ) );
                ?>
            </div>
            <div class="footer-col">
                <h4>Контакти</h4>
                <?php starter_theme_render_footer_contacts( $footer_contacts_fallback ); ?>
            </div>
            <div class="footer-col">
                <h4>Офіс</h4>
                <p><?php echo esc_html( $footer_office_city ); ?></p>
                <p><?php echo esc_html( $footer_office_hours ); ?></p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $footer_copyright_text ); ?></span>
            <span><?php echo esc_html( $footer_privacy_label ); ?></span>
        </div>
    </div>
</footer>

<?php
$floating_cta_text = get_field( 'floating_cta_text' ) ?: 'Написати менеджеру';
$floating_cta_url  = get_field( 'floating_cta_url' ) ?: '#final';
?>

<!-- ===== FLOATING CTA ===== -->
<a href="<?php echo esc_url( $floating_cta_url ); ?>" class="float-cta">
    <span class="ring"></span>
    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
    <span><?php echo esc_html( $floating_cta_text ); ?></span>
</a>

<?php wp_footer(); ?>
</body>
</html>
