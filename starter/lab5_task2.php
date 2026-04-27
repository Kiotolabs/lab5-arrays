<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     Declan Munene
 * @student    ENE212-0061/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       April 27, 2026
 */

// Working dataset
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Counting & Summing
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE A ---\n";

$total_count = count($scores);
$total_sum = array_sum($scores);
$average = $total_sum / $total_count;

echo "Total number of scores: $total_count\n";
echo "Total marks: $total_sum\n";
echo "Average Score: " . number_format($average, 2) . "\n\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE B — Sorting
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE B ---\n";

/**
 * Note: sort() and rsort() modify the original array because they 
 * pass the array by reference. This is more memory-efficient than 
 * creating and returning a new copy of the array.
 */

// 1. Sort Ascending
sort($scores);
echo "Sorted Ascending:\n";
print_r($scores);

// 2. Sort Descending
rsort($scores);
echo "Sorted Descending (rsort):\n";
print_r($scores);

// 3. Ascending then Reverse
sort($scores);
$reversed = array_reverse($scores);
echo "Sorted Ascending then array_reverse():\n";
print_r($reversed);
echo "\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE C — Searching
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE C ---\n";

// 1 & 2. in_array checks
echo "Does 88 exist? " . (in_array(88, $scores) ? "True" : "False") . "\n";
echo "Does 100 exist? " . (in_array(100, $scores) ? "True" : "False") . "\n";

// 3. array_search index
$index91 = array_search(91, $scores);
echo "Index of 91: $index91\n";

// 4. Safe handling of false return
$searchValue = 100;
$result = array_search($searchValue, $scores);

// We use identical comparison (===) because index 0 is "falsy" in PHP
if ($result !== false) {
    echo "Value $searchValue found at index: $result\n";
} else {
    echo "Value $searchValue not found in the array.\n";
}
echo "\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Transformation Functions
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE D ---\n";

// Resetting array to original state
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. Unique values
$unique_scores = array_unique($scores);
echo "Unique Scores:\n";
print_r($unique_scores);

// 2. array_slice
/**
 * array_slice parameters:
 * $scores: The input array
 * 2: The starting offset (starts from the 3rd element)
 * 5: The length (number of elements to extract)
 */
$slice = array_slice($scores, 2, 5);
echo "Sliced Array (from index 2, length 5):\n";
print_r($slice);

// 3. Implode
$score_string = implode(", ", $scores);
echo "As String: $score_string\n";

// 4. array_reverse
$final_reversed = array_reverse($scores);
echo "Reversed original array:\n";
print_r($final_reversed);

?>