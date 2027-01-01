<?php

// Runs inside WordPress: php tools/wordpress.php check ch78-wordpress

use OpenToday\Hours;
use OpenToday\Plugin;

$check = function (string $what, bool $ok): void {
    echo $ok ? 'ok    ' : 'WRONG ', $what, "\n";
};

$always = array_fill_keys(Hours::DAYS, '00:00-23:59');
update_option(Plugin::OPTION, $always);
$check('the shortcode says that we are open', str_contains(do_shortcode('[open_today]'), 'We are open now! Today: 00:00-23:59'));
$check('the block says the same', do_blocks('<!-- wp:open-today/status /-->') === do_shortcode('[open_today]'));

$answer = rest_do_request(new WP_REST_Request('GET', '/open-today/v1/status'));
$check('the API answers', $answer->get_status() === 200 && $answer->get_data()['open'] === true);

add_filter('open_today_text', fn (): string => '<script>alert(1)</script>');
$check('texts from other plugins are escaped', !str_contains(do_shortcode('[open_today]'), '<script>'));
remove_all_filters('open_today_text');

update_option(Plugin::OPTION, ['mon' => '9 to 5', 'tue' => '<b>09:00-18:00</b>', 'wed' => '10:00-16:00']);
$check('nonsense is thrown out', Plugin::hours()->toArray() === ['wed' => '10:00-16:00']);

delete_option(Plugin::OPTION);
$check('without hours, we are closed', str_contains(do_shortcode('[open_today]'), 'We are closed today.'));
