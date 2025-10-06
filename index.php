<?php
$timezones = [
    'America/New_York',
    'Europe/London',
    'Europe/Paris',
    'Asia/Tokyo',
    'Australia/Sydney'
];

foreach ($timezones as $zone) {
    $date = new DateTime('now', new DateTimeZone($zone));
    echo "Current time in $zone: " . $date->format('Y-m-d H:i:s') . "<br>";
}
?>

