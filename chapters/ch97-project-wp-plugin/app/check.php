<?php

// Runs inside WordPress: php tools/wordpress.php check ch97-project-wp-plugin

use EventList\Details_Box;
use EventList\Plugin;

$check = function (string $what, bool $ok): void {
    echo $ok ? 'ok    ' : 'WRONG ', $what, "\n";
};
$api = function (string $method, array $data = []): WP_REST_Response {
    $request = new WP_REST_Request($method, '/event-list/v1/events');
    $method === 'GET' ? $request->set_query_params($data) : $request->set_body_params($data);

    return rest_do_request($request);
};
$editor = get_user_by('login', 'admin')->ID;
$soon = wp_date('Y-m-d\TH:i', time() + DAY_IN_SECONDS);
$event = ['title' => 'Chess <b>night</b> & tea', 'start' => $soon, 'place' => 'Room "2"'];

wp_set_current_user(0);
$check('visitors can\'t add events', $api('POST', $event)->get_status() === 401);

wp_set_current_user($editor);
$made = $api('POST', $event);
$id = $made->get_data()['id'] ?? 0;
$check('editors can', $made->get_status() === 201 && $made->get_data()['title'] === 'Chess night & tea');
$answer = $api('POST', ['start' => '2027-02-31T10:00'] + $event);
$check('31 February is refused', $answer->get_status() === 400 && str_contains($answer->get_data()['message'], 'start'));

wp_set_current_user(0);
$answer = $api('GET');
$check('everyone can read', $answer->get_status() === 200 && in_array($id, array_column($answer->get_data(), 'id'), true));
$check('too many per page are refused', $api('GET', ['per_page' => 999])->get_status() === 400);
$list = do_shortcode('[event_list number="50"]');
$check('the list shows it, escaped', str_contains($list, 'Chess night') && str_contains($list, 'Room &quot;2&quot;'));

// The form, as the editor sees it
wp_set_current_user($editor);
$box = new Details_Box();
$form = function () use ($box, $id): string {
    ob_start();
    $box->show(get_post($id));

    return (string) ob_get_clean();
};
$_POST = ['event_list_start' => '', 'event_list_end' => '', 'event_list_place' => 'Garden', 'event_list_details' => 'forged'];
$box->save($id);
$check('a wrong nonce changes nothing', get_post_meta($id, Plugin::PLACE, true) === 'Room "2"' && !str_contains($form(), 'aria-invalid'));

$_POST['event_list_details'] = wp_create_nonce('event_list_details');
$box->save($id);
$html = $form();
$check('a mistake is explained, and the input is kept', str_contains($html, 'aria-invalid="true"') && str_contains($html, 'Please enter a complete date') && str_contains($html, 'value="Garden"'));

$page = new DOMDocument();
@$page->loadHTML('<?xml encoding="utf-8">' . $html);
$paths = new DOMXPath($page);
$unnamed = $loose = 0;
foreach ($paths->query('//input[@type != "hidden"]') as $input) {
    $unnamed += $paths->query('//label[@for = "' . $input->getAttribute('id') . '"]')->length === 1 ? 0 : 1;
    $help = $input->getAttribute('aria-describedby');
    $loose += $help === '' || $page->getElementById($help) !== null ? 0 : 1;
}
$check('every field has its label, and every help text exists', $unnamed === 0 && $loose === 0);

$_POST['event_list_start'] = $soon;
$box->save($id);
$check('then it is saved', get_post_meta($id, Plugin::PLACE, true) === 'Garden' && !str_contains($form(), 'aria-invalid'));

// Over, or gone
update_post_meta($id, Plugin::END, time() - 60);
$check('past events disappear from the list', !in_array($id, array_column($api('GET')->get_data(), 'id'), true));
define('WP_UNINSTALL_PLUGIN', 'event-list/event-list.php');
require WP_PLUGIN_DIR . '/event-list/uninstall.php';
$check('nothing stays behind', get_post($id) === null && get_post_meta($id) === []);
