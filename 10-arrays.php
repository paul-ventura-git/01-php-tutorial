<?php
echo "<pre>";
// 1. explode() - Split a string into an array
$fruitsString = "apple,banana,cherry,dates";
$fruitsArray = explode(",", $fruitsString);
print_r("This is an array: \n");
print_r($fruitsArray);
echo "\n";

// 2. implode() - Join array elements into a string
$joinedFruits = implode(" | ", $fruitsArray);
print_r("This is plain text: ");
echo $joinedFruits . "\n\n";

// 3. strpos() - Find the position of the first occurrence of a substring in a string
$position = strpos($fruitsString, "cherry");
echo "Position of 'cherry' in the string: " . $position . "\n\n";

// 4. substr() - Extract a substring from a string
$substring = substr($fruitsString, 7, 6); // "banana"
echo "Substring extracted: " . $substring . "\n\n";

// 5. array_map() - Apply a callback to the elements of an array
$upperFruits = array_map('strtoupper', $fruitsArray);
print_r("Fruits in uppercase: \n");
print_r($upperFruits);
echo "\n";

// 6. array_filter() - Filter elements of an array using a callback
$longFruits = array_filter($fruitsArray, function ($fruit) {
  return strlen($fruit) > 5;
});
print_r("Fruits with more than 5 characters: \n");
print_r($longFruits);
echo "\n";

// 7. array_reduce() - Reduce an array to a single value using a callback
$totalLength = array_reduce($fruitsArray, function ($carry, $fruit) {
  return $carry + strlen($fruit);
}, 0);
echo "Total length of all fruit names: " . $totalLength . "\n\n";

// 8. array_merge() - Merge one or more arrays
$moreFruits = ["elderberry", "fig", "grape"];
$allFruits = array_merge($fruitsArray, $moreFruits);
print_r("All fruits merged: \n");
print_r($allFruits);
echo "\n";

// 9. in_array() - Check if a value exists in an array
$hasBanana = in_array("banana", $fruitsArray);
echo "Is 'banana' in the fruits array? " . ($hasBanana ? "Yes" : "No") . "\n\n";
// 10. array_slice() - Extract a slice of the array
$slicedFruits = array_slice($allFruits, 2, 4);
print_r("Sliced fruits (index 2 to 5): \n");
print_r($slicedFruits);
echo "\n";

// 11. sort() - Sort an array
sort($allFruits);
print_r("All fruits sorted: \n");
print_r($allFruits);

echo "</pre>";

