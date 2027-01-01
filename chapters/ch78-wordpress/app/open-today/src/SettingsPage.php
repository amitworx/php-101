<?php

declare(strict_types=1);

namespace OpenToday;

final readonly class SettingsPage
{
    private const string ACTION = 'open_today_save';

    public function register(): void
    {
        add_action('admin_menu', function (): void {
            add_options_page(
                __('Opening hours', 'open-today'),
                __('Opening hours', 'open-today'),
                'manage_options',
                'open-today',
                $this->show(...),
            );
        });
        add_action('admin_post_' . self::ACTION, $this->save(...));
    }

    public function show(): void
    {
        $hours = Plugin::hours()->toArray();
        echo '<div class="wrap"><h1>', esc_html(get_admin_page_title()), '</h1>';
        echo '<form method="post" action="', esc_url(admin_url('admin-post.php')), '">';
        echo '<input type="hidden" name="action" value="', esc_attr(self::ACTION), '">';
        wp_nonce_field(self::ACTION);
        foreach (Hours::DAYS as $number => $day) {
            $name = wp_date('l', strtotime("2027-01-04 +$number days 12:00 UTC"));
            printf(
                '<p><label>%s <input name="hours[%s]" value="%s" placeholder="09:00-18:00"></label></p>',
                esc_html((string) $name),
                esc_attr($day),
                esc_attr($hours[$day] ?? ''),
            );
        }
        submit_button();
        echo '</form></div>';
    }

    public function save(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You may not do that.', 'open-today'), 403);
        }
        check_admin_referer(self::ACTION);

        $input = wp_unslash($_POST['hours'] ?? []);
        update_option(Plugin::OPTION, Hours::fromInput($input)->toArray());

        wp_safe_redirect(admin_url('options-general.php?page=open-today'));
        exit;
    }
}
