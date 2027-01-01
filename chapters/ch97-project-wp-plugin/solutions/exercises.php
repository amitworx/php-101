<?php

declare(strict_types=1);

// 1. register_block_type() with a block.json and render_callback. The callback calls Event_List::render().

// 2. In iCalendar, backslashes, commas, semicolons and line breaks need a backslash. Lines end with \r\n.
function icsText(string $text): string
{
    return strtr($text, ['\\' => '\\\\', ';' => '\;', ',' => '\,', "\r\n" => '\n', "\n" => '\n']);
}
function ics(string $id, string $title, string $place, int $start, int $end, int $now): string
{
    $time = fn (int $seconds): string => gmdate('Ymd\THis\Z', $seconds);

    return implode("\r\n", ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Modern PHP//Event List//EN', 'BEGIN:VEVENT', "UID:$id",
        'DTSTAMP:' . $time($now), 'DTSTART:' . $time($start), 'DTEND:' . $time($end),
        'SUMMARY:' . icsText($title), 'LOCATION:' . icsText($place), 'END:VEVENT', 'END:VCALENDAR', '']);
}
$file = ics('7@example.com', 'Chess; and tea', "Town hall,\nRoom 2", 1_800_000_000, 1_800_007_200, 1_799_000_000);
assert(str_contains($file, "SUMMARY:Chess\\; and tea\r\n") && str_contains($file, 'LOCATION:Town hall\,\nRoom 2'));
assert(str_contains($file, "DTSTART:20270115T080000Z\r\n"));
// Long lines should also be folded after 75 bytes. A library such as eluceo/ical does that for you.

// 3. The filter manage_event_list_event_posts_columns adds the headings, and the action
//    manage_event_list_event_posts_custom_column prints the values. Don't forget esc_html().

// 4. Watch for: can you always see where you are? Is the order sensible? Can you get out of everything again?

echo "All checks passed.\n";
