<?php
$timezones = [
    'America/New_York',
    'America/Los_Angeles',
    'America/Sao_Paulo',
    'Europe/London',
    'Europe/Paris',
    'Europe/Berlin',
    'Europe/Moscow',
    'Africa/Johannesburg',
    'Africa/Cairo',
    'Asia/Tokyo',
    'Asia/Shanghai',
    'Asia/Kolkata',
    'Asia/Dubai',
    'Australia/Sydney',
    'Pacific/Auckland',
    'Pacific/Honolulu'
];

foreach ($timezones as $zone) {
    $date = new DateTime('now', new DateTimeZone($zone));
    echo "Current time in $zone: " . $date->format('Y-m-d H:i:s') . "<br>";
}
?>

