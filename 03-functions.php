<?php

echo "<pre>";

// 1. Function with many parameters
function sumMyNumbers(...$x) {
  $n = 0;
  $len = count($x);
  for($i = 0; $i < $len; $i++) {
    $n += $x[$i];
  }
  return $n;
}

$a = sumMyNumbers(5, 2, 6, 2, 7, 7);
echo $a;

// 2. Function with default parameter values
function greet($name = "Guest") {
  return "Hello, $name!";
}
echo "\n";
echo greet();
echo "\n";
echo greet("Alice");
echo "\n";

// 3. Variadic arguments
function myFamily($lastname, ...$firstname) {
  $txt = "";
  $len = count($firstname);
  for($i = 0; $i < $len; $i++) {
    $txt = $txt."Hi, $firstname[$i] $lastname.<br>";
  }
  return $txt;
}

$a = myFamily("Doe", "Jane", "John", "Joey");
echo $a;

// 4. Return types  
function addNumbers(float $a, float $b): float {
  return $a + $b;
}
$result = addNumbers(5.5, 4.5);
echo "Sum: " . $result . "\n";

// 5. Anonymous functions
$multiply = function($x, $y) {
  return $x * $y;
};
echo "Product: " . $multiply(4, 5) . "\n";
echo "</pre>";