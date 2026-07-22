<?php

date_default_timezone_set("Asia/Kolkata");

$date = new DateTime();

echo "Date and Time: " . $date->format("Y-m-d H:i:s");
echo "<br>";

echo "Timezone: " . $date->getTimezone()->getName();

?>