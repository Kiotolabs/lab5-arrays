<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     Kelvin Mwenda Mutwiri
 * @student    ENE212-0067/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23 April 2026
 */

$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// EXERCISE A
echo "Total scores: " . count($scores) . "\n";
echo "Total marks: " . array_sum($scores) . "\n";
$avg = array_sum($scores) / count($scores);
echo "Average: " . round($avg, 2) . "\n";

// EXERCISE B
$arr_asc = $scores;
sort($arr_asc);
print_r($arr_asc);

$arr_desc = $scores;
rsort($arr_desc);
print_r($arr_desc);

$arr_asc_again = $scores;
sort($arr_asc_again);
$rev = array_reverse($arr_asc_again);
print_r($rev);

// sort() modifies the original array because it passes the array by reference instead of creating a new copy.

// EXERCISE C
if(in_array(88, $scores)) {
    echo "88 exists: true\n";
} else {
    echo "88 exists: false\n";
}

if(in_array(100, $scores)) {
    echo "100 exists: true\n";
} else {
    echo "100 exists: false\n";
}

echo "Index of 91: " . array_search(91, $scores) . "\n";

$search_res = array_search(100, $scores);
if($search_res === false) {
    echo "Value not found. Safely handled the false return.\n";
}

// EXERCISE D
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

$unique = array_unique($scores);
print_r($unique);

$slice = array_slice($scores, 2, 5);
print_r($slice);
// The parameters for array_slice: $scores is the array, 2 is the starting index, and 5 is the length or number of elements to take.

echo implode(", ", $scores) . "\n";

print_r(array_reverse($scores));
?>