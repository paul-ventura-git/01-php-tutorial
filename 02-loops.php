<?php
echo "<pre>";
// 1. WHILE LOOP
$i = 1;
while ($i <= 5) {
    echo "While Loop iteration: $i\n";
    $i++;
}

// 2. DO-WHILE LOOP
$j = 1;
do {
    echo "Do-While Loop iteration: $j\n";
    $j++;
} while ($j <= 5);

// 3. FOR LOOP
for ($k = 1; $k <= 5; $k++) {
    echo "For Loop iteration: $k\n";
}

// 4. FOREACH LOOP
$colors = ["Red", "Green", "Blue"];
foreach ($colors as $color) {
    echo "Foreach Loop color: $color\n";
}
echo "</pre>";

?>