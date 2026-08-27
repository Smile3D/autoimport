<?php
function starter_theme_acf_json_save_point( $path ) {
    return get_stylesheet_directory() . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'starter_theme_acf_json_save_point' );

function starter_theme_acf_json_load_point( $paths ) {
    return array( get_stylesheet_directory() . '/acf-json' );
}
add_filter( 'acf/settings/load_json', 'starter_theme_acf_json_load_point' );

function starter_theme_acf_json_save_file_name( $filename, $post, $load_path ) {
    return $load_path ? basename( $load_path ) : $filename;
}
add_filter( 'acf/json/save_file_name', 'starter_theme_acf_json_save_file_name', 10, 3 );

function starter_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption' ) );

    register_nav_menus( array(
        'primary' => __( 'Основное меню', 'starter-theme' ),
        'footer'  => __( 'Меню в футере', 'starter-theme' ),
    ) );
}
add_action( 'after_setup_theme', 'starter_theme_setup' );

function starter_theme_scripts() {
    $theme_version = wp_get_theme()->get( 'Version' );

    $css_file = WP_DEBUG
        ? '/assets/css/style.css'
        : '/assets/css/style.min.css';

    $css_path = get_stylesheet_directory() . $css_file;

    if ( file_exists( $css_path ) ) {
        wp_enqueue_style(
            'starter-style',
            get_stylesheet_directory_uri() . $css_file,
            array(),
            $theme_version . '.' . filemtime( $css_path )
        );
    }

    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        array(),
        '3.12.5',
        false
    );

    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        array( 'gsap' ),
        '3.12.5',
        false
    );

    $js_file = WP_DEBUG
        ? '/assets/js/main.js'
        : '/assets/js/main.min.js';

    $js_path = get_stylesheet_directory() . $js_file;

    if ( file_exists( $js_path ) ) {
        wp_enqueue_script_module(
            'starter-main',
            get_stylesheet_directory_uri() . $js_file,
            array(),
            $theme_version . '.' . filemtime( $js_path )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'starter_theme_scripts' );

function starter_theme_primary_nav_fallback() {
    ?>
    <a href="#process">Як це працює</a>
    <a href="#sourcing">США / Корея</a>
    <a href="#guarantees">Гарантії</a>
    <a href="#faq">Питання</a>
    <?php
}

function starter_theme_footer_nav_fallback() {
    ?>
    <a href="#process">Як це працює</a>
    <a href="#sourcing">США / Корея</a>
    <a href="#guarantees">Гарантії</a>
    <a href="#faq">Питання</a>
    <?php
}

function starter_theme_render_marquee_stats( array $fallback_items ) {
    if ( have_rows( 'stats_marquee' ) ) {
        while ( have_rows( 'stats_marquee' ) ) {
            the_row();
            ?>
        <div class="marquee-item"><b><?php echo esc_html( get_sub_field( 'stat_value' ) ); ?></b><span><?php echo esc_html( get_sub_field( 'stat_label' ) ); ?></span></div>
            <?php
        }
    } else {
        foreach ( $fallback_items as $marquee_item ) {
            ?>
        <div class="marquee-item"><b><?php echo esc_html( $marquee_item['stat_value'] ); ?></b><span><?php echo esc_html( $marquee_item['stat_label'] ); ?></span></div>
            <?php
        }
    }
}

function starter_theme_render_pain_cards( array $fallback_items ) {
    if ( have_rows( 'pain_cards' ) ) {
        $pain_card_number = 0;
        while ( have_rows( 'pain_cards' ) ) {
            the_row();
            ++$pain_card_number;
            ?>
        <div class="pain-card">
            <div class="pain-num"><?php echo esc_html( str_pad( $pain_card_number, 2, '0', STR_PAD_LEFT ) ); ?></div>
            <h3><?php echo esc_html( get_sub_field( 'card_title' ) ); ?></h3>
            <p><?php echo esc_html( get_sub_field( 'card_text' ) ); ?></p>
        </div>
            <?php
        }
    } else {
        foreach ( $fallback_items as $pain_card_index => $pain_card ) {
            ?>
        <div class="pain-card">
            <div class="pain-num"><?php echo esc_html( str_pad( $pain_card_index + 1, 2, '0', STR_PAD_LEFT ) ); ?></div>
            <h3><?php echo esc_html( $pain_card['card_title'] ); ?></h3>
            <p><?php echo esc_html( $pain_card['card_text'] ); ?></p>
        </div>
            <?php
        }
    }
}

function starter_theme_get_process_stage_icon_svg( string $icon_key ): string {
    $icon_paths = array(
        'badge'     => '<path d="M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z"/>',
        'shield'    => '<path d="M9 12l2 2 4-4M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z"/>',
        'insurance' => '<path d="M3 18h18M5 18V9l7-4 7 4v9M9 18v-5h6v5"/>',
        'document'  => '<path d="M4 4h16v16H4z"/><path d="M4 9h16"/>',
        'check'     => '<path d="M20 6L9 17l-5-5"/>',
    );

    $path = $icon_paths[ $icon_key ] ?? $icon_paths['check'];

    return '<svg viewBox="0 0 24 24" fill="none" stroke-width="2">' . $path . '</svg>';
}

function starter_theme_render_process_stages( array $fallback_items ) {
    if ( have_rows( 'process_stages' ) ) {
        $stage_number = 0;
        while ( have_rows( 'process_stages' ) ) {
            the_row();
            ++$stage_number;
            ?>
            <div class="stage reveal" data-stage>
                <div class="stage-node"><?php echo esc_html( str_pad( $stage_number, 2, '0', STR_PAD_LEFT ) ); ?></div>
                <div class="stage-body">
                    <div class="stage-tag"><?php echo esc_html( get_sub_field( 'stage_tag' ) ); ?></div>
                    <h3><?php echo esc_html( get_sub_field( 'stage_title' ) ); ?></h3>
                    <p><?php echo esc_html( get_sub_field( 'stage_description' ) ); ?></p>
                    <div class="stage-meta"><div class="stage-meta-item"><?php echo starter_theme_get_process_stage_icon_svg( get_sub_field( 'stage_icon' ) ); ?><?php echo esc_html( get_sub_field( 'stage_meta_text' ) ); ?></div></div>
                </div>
            </div>
            <?php
        }
    } else {
        foreach ( $fallback_items as $stage_index => $stage ) {
            ?>
            <div class="stage reveal" data-stage>
                <div class="stage-node"><?php echo esc_html( str_pad( $stage_index + 1, 2, '0', STR_PAD_LEFT ) ); ?></div>
                <div class="stage-body">
                    <div class="stage-tag"><?php echo esc_html( $stage['stage_tag'] ); ?></div>
                    <h3><?php echo esc_html( $stage['stage_title'] ); ?></h3>
                    <p><?php echo esc_html( $stage['stage_description'] ); ?></p>
                    <div class="stage-meta"><div class="stage-meta-item"><?php echo starter_theme_get_process_stage_icon_svg( $stage['stage_icon'] ); ?><?php echo esc_html( $stage['stage_meta_text'] ); ?></div></div>
                </div>
            </div>
            <?php
        }
    }
}

function starter_theme_get_advantage_icon_svg( string $icon_key ): string {
    $icon_paths = array(
        'estimate'     => '<path d="M9 12l2 2 4-4M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z"/>',
        'manager'      => '<path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2M12 11a4 4 0 100-8 4 4 0 000 8z"/>',
        'verification' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'insurance'    => '<path d="M3 18h18M5 18V9l7-4 7 4v9M9 18v-5h6v5"/>',
        'logistics'    => '<path d="M2 12h4l3-9 4 18 3-9h6"/>',
        'legal'        => '<path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z"/>',
    );

    $path = $icon_paths[ $icon_key ] ?? $icon_paths['estimate'];

    return '<svg viewBox="0 0 24 24" fill="none" stroke-width="2">' . $path . '</svg>';
}

function starter_theme_render_advantage_cards( array $fallback_items ) {
    if ( have_rows( 'adv_cards' ) ) {
        while ( have_rows( 'adv_cards' ) ) {
            the_row();
            ?>
            <div class="adv-card">
                <div class="adv-icon"><?php echo starter_theme_get_advantage_icon_svg( get_sub_field( 'card_icon' ) ); ?></div>
                <h3><?php echo esc_html( get_sub_field( 'card_title' ) ); ?></h3>
                <p><?php echo esc_html( get_sub_field( 'card_text' ) ); ?></p>
            </div>
            <?php
        }
    } else {
        foreach ( $fallback_items as $adv_card ) {
            ?>
            <div class="adv-card">
                <div class="adv-icon"><?php echo starter_theme_get_advantage_icon_svg( $adv_card['card_icon'] ); ?></div>
                <h3><?php echo esc_html( $adv_card['card_title'] ); ?></h3>
                <p><?php echo esc_html( $adv_card['card_text'] ); ?></p>
            </div>
            <?php
        }
    }
}

function starter_theme_render_sourcing_panel( string $panel_style, string $flag_text, string $title, string $description, array $features ) {
    $title_class = 'usa' === $panel_style ? ' class="grad-text"' : '';
    ?>
    <div class="split-panel <?php echo esc_attr( $panel_style ); ?>">
        <div class="split-flag"><?php echo esc_html( $flag_text ); ?></div>
        <h3<?php echo $title_class; ?>><?php echo esc_html( $title ); ?></h3>
        <p><?php echo esc_html( $description ); ?></p>
        <ul class="split-list">
            <?php foreach ( $features as $feature_text ) : ?>
            <li><svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg><?php echo esc_html( $feature_text ); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
}

function starter_theme_render_sourcing_panels( array $fallback_items ) {
    if ( have_rows( 'sourcing_panels' ) ) {
        while ( have_rows( 'sourcing_panels' ) ) {
            the_row();
            $panel_features = array();
            if ( have_rows( 'panel_features' ) ) {
                while ( have_rows( 'panel_features' ) ) {
                    the_row();
                    $panel_features[] = get_sub_field( 'feature_text' );
                }
            }
            starter_theme_render_sourcing_panel(
                get_sub_field( 'panel_style' ) ?: 'none',
                get_sub_field( 'panel_flag_text' ),
                get_sub_field( 'panel_title' ),
                get_sub_field( 'panel_description' ),
                $panel_features
            );
        }
    } else {
        foreach ( $fallback_items as $panel ) {
            starter_theme_render_sourcing_panel(
                $panel['panel_style'],
                $panel['panel_flag_text'],
                $panel['panel_title'],
                $panel['panel_description'],
                $panel['panel_features']
            );
        }
    }
}

function starter_theme_render_urgency_slots( int $slots_filled, int $slots_total ) {
    $slots_total  = max( 1, $slots_total );
    $slots_filled = max( 0, min( $slots_filled, $slots_total ) );

    for ( $slot_index = 0; $slot_index < $slots_total; $slot_index++ ) {
        $slot_class = $slot_index < $slots_filled ? 'slot filled' : 'slot';
        echo '<div class="' . esc_attr( $slot_class ) . '"></div>';
    }
}

function starter_theme_get_guarantee_icon_svg( string $icon_key ): string {
    $icon_paths = array(
        'shield'       => '<path d="M12 2l8 4v6c0 5-3.5 9-8 10-4.5-1-8-5-8-10V6l8-4z"/>',
        'document'     => '<path d="M4 4h16v16H4z"/><path d="M4 9h16"/>',
        'check-circle' => '<path d="M9 12l2 2 4-4M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z"/>',
    );

    $path = $icon_paths[ $icon_key ] ?? $icon_paths['shield'];

    return '<svg viewBox="0 0 24 24" fill="none" stroke-width="1.6">' . $path . '</svg>';
}

function starter_theme_render_guarantee_cards( array $fallback_items ) {
    if ( have_rows( 'guarantee_cards' ) ) {
        while ( have_rows( 'guarantee_cards' ) ) {
            the_row();
            ?>
            <div class="guarantee-card">
                <?php echo starter_theme_get_guarantee_icon_svg( get_sub_field( 'card_icon' ) ); ?>
                <h3><?php echo esc_html( get_sub_field( 'card_title' ) ); ?></h3>
                <p><?php echo esc_html( get_sub_field( 'card_text' ) ); ?></p>
            </div>
            <?php
        }
    } else {
        foreach ( $fallback_items as $guarantee_card ) {
            ?>
            <div class="guarantee-card">
                <?php echo starter_theme_get_guarantee_icon_svg( $guarantee_card['card_icon'] ); ?>
                <h3><?php echo esc_html( $guarantee_card['card_title'] ); ?></h3>
                <p><?php echo esc_html( $guarantee_card['card_text'] ); ?></p>
            </div>
            <?php
        }
    }
}

function starter_theme_get_author_initials( string $author_name ): string {
    $name_parts = array_filter( preg_split( '/\s+/', trim( $author_name ) ) );
    $name_parts = array_values( $name_parts );

    if ( empty( $name_parts ) ) {
        return '';
    }

    $first_initial = mb_substr( $name_parts[0], 0, 1 );
    $last_initial   = count( $name_parts ) > 1 ? mb_substr( $name_parts[ count( $name_parts ) - 1 ], 0, 1 ) : '';

    return mb_strtoupper( $first_initial . $last_initial );
}

function starter_theme_render_testimonial_cards( array $fallback_items ) {
    if ( have_rows( 'testimonial_items' ) ) {
        while ( have_rows( 'testimonial_items' ) ) {
            the_row();
            $author_name = get_sub_field( 'author_name' );
            ?>
            <div class="testi-card">
                <div class="testi-stars"><?php echo esc_html( str_repeat( '★', max( 0, min( 5, (int) get_sub_field( 'rating' ) ) ) ) ); ?></div>
                <p>"<?php echo esc_html( get_sub_field( 'review_text' ) ); ?>"</p>
                <div class="testi-who"><div class="testi-avatar"><?php echo esc_html( starter_theme_get_author_initials( $author_name ) ); ?></div><div><b><?php echo esc_html( $author_name ); ?></b><span><?php echo esc_html( get_sub_field( 'author_detail' ) ); ?></span></div></div>
            </div>
            <?php
        }
    } else {
        foreach ( $fallback_items as $testimonial ) {
            ?>
            <div class="testi-card">
                <div class="testi-stars"><?php echo esc_html( str_repeat( '★', max( 0, min( 5, (int) $testimonial['rating'] ) ) ) ); ?></div>
                <p>"<?php echo esc_html( $testimonial['review_text'] ); ?>"</p>
                <div class="testi-who"><div class="testi-avatar"><?php echo esc_html( starter_theme_get_author_initials( $testimonial['author_name'] ) ); ?></div><div><b><?php echo esc_html( $testimonial['author_name'] ); ?></b><span><?php echo esc_html( $testimonial['author_detail'] ); ?></span></div></div>
            </div>
            <?php
        }
    }
}

function starter_theme_render_faq_items( array $fallback_items ) {
    if ( have_rows( 'faq_items' ) ) {
        while ( have_rows( 'faq_items' ) ) {
            the_row();
            ?>
            <div class="faq-item">
                <button class="faq-q"><span><?php echo esc_html( get_sub_field( 'question' ) ); ?></span><span class="plus"></span></button>
                <div class="faq-a"><p><?php echo esc_html( get_sub_field( 'answer' ) ); ?></p></div>
            </div>
            <?php
        }
    } else {
        foreach ( $fallback_items as $faq_item ) {
            ?>
            <div class="faq-item">
                <button class="faq-q"><span><?php echo esc_html( $faq_item['question'] ); ?></span><span class="plus"></span></button>
                <div class="faq-a"><p><?php echo esc_html( $faq_item['answer'] ); ?></p></div>
            </div>
            <?php
        }
    }
}

function starter_theme_get_messenger_icon_svg( string $icon_key ): string {
    $icon_paths = array(
        'telegram' => '<path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>',
        'viber'    => '<path d="M20 4L4 12l6 2 2 6 8-16z"/>',
        'phone'    => '<path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3 19.5 19.5 0 01-6-6 19.8 19.8 0 01-3-8.7A2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .3 2 .6 2.9a2 2 0 01-.5 2.1L8 10a16 16 0 006 6l1.3-1.2a2 2 0 012.1-.5c.9.3 1.9.5 2.9.6a2 2 0 011.7 2z"/>',
    );

    $path = $icon_paths[ $icon_key ] ?? $icon_paths['telegram'];

    return '<svg viewBox="0 0 24 24" fill="none" stroke-width="2">' . $path . '</svg>';
}

function starter_theme_render_final_messengers( array $fallback_items ) {
    if ( have_rows( 'final_messengers' ) ) {
        while ( have_rows( 'final_messengers' ) ) {
            the_row();
            ?>
            <a href="<?php echo esc_url( get_sub_field( 'messenger_url' ) ); ?>" class="msg-btn"><?php echo starter_theme_get_messenger_icon_svg( get_sub_field( 'messenger_icon' ) ); ?><?php echo esc_html( get_sub_field( 'messenger_label' ) ); ?></a>
            <?php
        }
    } else {
        foreach ( $fallback_items as $messenger ) {
            ?>
            <a href="<?php echo esc_url( $messenger['messenger_url'] ); ?>" class="msg-btn"><?php echo starter_theme_get_messenger_icon_svg( $messenger['messenger_icon'] ); ?><?php echo esc_html( $messenger['messenger_label'] ); ?></a>
            <?php
        }
    }
}

function starter_theme_render_footer_contacts( array $fallback_items ) {
    if ( have_rows( 'footer_contacts' ) ) {
        while ( have_rows( 'footer_contacts' ) ) {
            the_row();
            ?>
            <a href="<?php echo esc_url( get_sub_field( 'contact_url' ) ); ?>"><?php echo esc_html( get_sub_field( 'contact_label' ) ); ?></a>
            <?php
        }
    } else {
        foreach ( $fallback_items as $contact ) {
            ?>
            <a href="<?php echo esc_url( $contact['contact_url'] ); ?>"><?php echo esc_html( $contact['contact_label'] ); ?></a>
            <?php
        }
    }
}

function starter_theme_render_cost_row( string $row_label, $row_amount, string $row_label_text ) {
    ?>
    <div class="cost-row">
        <span><?php echo esc_html( $row_label ); ?></span>
        <?php if ( '' !== $row_amount && null !== $row_amount ) : ?>
        <span data-count="<?php echo esc_attr( (int) $row_amount ); ?>">$0</span>
        <?php else : ?>
        <span data-label="<?php echo esc_attr( $row_label_text ); ?>">$0</span>
        <?php endif; ?>
    </div>
    <?php
}

function starter_theme_render_cost_rows( array $fallback_items ) {
    if ( have_rows( 'cost_rows' ) ) {
        while ( have_rows( 'cost_rows' ) ) {
            the_row();
            starter_theme_render_cost_row(
                get_sub_field( 'row_label' ),
                get_sub_field( 'row_amount' ),
                get_sub_field( 'row_label_text' )
            );
        }
    } else {
        foreach ( $fallback_items as $row ) {
            starter_theme_render_cost_row( $row['row_label'], $row['row_amount'], $row['row_label_text'] );
        }
    }
}

function starter_theme_render_site_logo( string $fallback_subtitle ) {
    $site_logo = get_field( 'site_logo' );

    if ( $site_logo ) {
        ?>
        <img src="<?php echo esc_url( $site_logo['url'] ); ?>" alt="<?php echo esc_attr( $site_logo['alt'] ?: get_bloginfo( 'name' ) ); ?>" class="logo-image">
        <?php
        return;
    }
    ?>
    <svg viewBox="0 0 40 40" fill="none">
        <circle cx="20" cy="20" r="18" stroke="var(--red)" stroke-width="1.5"/>
        <path d="M6 21c2-3 6-4 9-4l3-3h6l4 3c2 0 4 1 5 3" stroke="var(--chrome-100)" stroke-width="1.4" stroke-linecap="round"/>
    </svg>
    <div class="logo-word">AUTO <b>IMPORT</b><small><?php echo esc_html( $fallback_subtitle ); ?></small></div>
    <?php
}