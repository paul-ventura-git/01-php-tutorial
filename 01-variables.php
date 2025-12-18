<?php
echo "<pre>";
// 10. Variables with strict typing (PHP 8 feature when enabled)
// declare(strict_types=1);

function add(int $a, int $b): int
{
  return $a + $b;
}

echo "Sum: " . add(5, 10) . "\n";

// 1. Basic variable declaration and assignment
$name = "Paul";
$age = 25;
$isStudent = true;

// Output basic variables
echo "Name: $name\n";
echo "Age: $age\n";
echo "Is student: " . ($isStudent ? "Yes" : "No") . "\n\n";

// 2. Variable types (PHP is dynamically typed)
$number = 10; // integer
$price = 19.99; // float
$text = "Hello PHP"; // string

var_dump($number);
var_dump($price);
var_dump($text);
echo "\n";

// 3. Variable reassignment
$count = 5;
$count = $count + 3; // now 8
echo "Count after reassignment: $count\n\n";

// 6. Global variable usage (not recommended, but possible)
$siteName = "My Website";


function showSiteName()
{
  global $siteName;
  echo "Site name: $siteName\n";
}

showSiteName();
echo "\n";

// 7. Constants vs variables
define("APP_VERSION", "1.0.0");

$appStatus = "development";

echo "App version: " . APP_VERSION . "\n";
echo "App status: $appStatus\n\n";

// 8. Variable variables (advanced usage)
$varName = "language";
$language = "PHP";

echo "Language: " . $$varName . "\n\n";

// 9. Nullable variables and null coalescing operator
$middleName = null;

echo "Middle name: " . ($middleName ?? "Not provided") . "\n\n";

// 11. Static scope variables
function myTest() {
  static $x = 0; // static scope
  echo $x;
  $x++;
}

myTest();
myTest();
myTest();
echo "</pre>";
?>