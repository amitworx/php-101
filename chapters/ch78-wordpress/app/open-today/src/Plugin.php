<?php

declare(strict_types=1);

namespace OpenToday;

use WP_REST_Response;

final readonly class Plugin
{
    public const string OPTION = 'open_today_hours';

    public function __construct(private string $file) {}

    public function register(): void
    {
        add_action('init', $this->init(...));
        add_action('rest_api_init', $this->routes(...));
        add_filter('the_title', $this->markContactPage(...), 10, 2);
    }

    private function init(): void
    {
        add_shortcode('open_today', $this->render(...));
        register_block_type(dirname($this->file) . '/block', ['render_callback' => $this->render(...)]);
    }

    private function routes(): void
    {
        register_rest_route('open-today/v1', '/status', [
            'methods' => 'GET',
            'callback' => $this->status(...),
            'permission_callback' => '__return_true', // everyone may see this
        ]);
    }

    public function render(): string
    {
        $hours = self::hours();
        $now = current_datetime();
        $today = $hours->on($now);
        $text = match (true) {
            $today === null => __('We are closed today.', 'open-today'),
            /* translators: %s: opening hours, such as 09:00-18:00 */
            $hours->isOpenAt($now) => sprintf(__('We are open now! Today: %s', 'open-today'), $today),
            /* translators: %s: opening hours, such as 09:00-18:00 */
            default => sprintf(__('We are closed right now. Today: %s', 'open-today'), $today),
        };

        return '<p class="open-today">' . esc_html((string) apply_filters('open_today_text', $text, $hours)) . '</p>';
    }

    private function status(): WP_REST_Response
    {
        $now = current_datetime();

        return new WP_REST_Response(['open' => self::hours()->isOpenAt($now), 'today' => self::hours()->on($now)]);
    }

    private function markContactPage(string $title, int $postId = 0): string
    {
        $isContact = $postId > 0 && get_post_field('post_name', $postId) === 'contact';

        return $isContact && self::hours()->isOpenAt(current_datetime()) ? "$title \u{1F7E2}" : $title;
    }

    public static function hours(): Hours
    {
        return Hours::fromInput(get_option(self::OPTION, []));
    }
}
