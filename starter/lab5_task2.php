v<?php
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

// Working dataset — use this array for ALL exercises below
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Counting & Summing
// ══════════════════════════════════════════════════════════════
$total_marks = array_sum($scores);
$total_scores = count($scores);                 
$average = $total_marks / $total_scores;

echo "Total number of scores: $total_scores\n";
echo "Total marks: $total_marks\n";
echo "Average: " . number_format($average, 2) . "\n\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE B — Sorting
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE B ---\n";

// To keep the original array intact for later exercises, we'll work on copies here
$scores_asc = $scores;
$scores_desc = $scores;

// 1. Sort ascending using sort()
sort($scores_asc);
echo "1. Sorted ascending:\n";
print_r($scores_asc);

// 2. Sort descending using rsort()
rsort($scores_desc);
echo "\n2. Sorted descending:\n";
print_r($scores_desc);

// 3. Sort ascending again and use array_reverse()
$scores_temp = $scores;
sort($scores_temp);
$reversed_desc = array_reverse($scores_temp);
echo "\n3. Sorted ascending then array_reverse():\n";
print_r($reversed_desc);

/* * NOTE: Why does sort() modify the original array?
 * * The sort() function (and rsort()) accepts the array parameter by reference 
 * (indicated by &$array in the PHP documentation). This means it modifies 
 * the actual memory location of the array you pass into it, rather than 
 * creating and returning a new sorted copy. It returns a boolean (true on 
 * success, false on failure).
 */
echo "\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE C — Searching
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE C ---\n";

// 1. Check if 88 exists
$has_88 = in_array(88, $scores) ? 'true' : 'false';
echo "1. Does 88 exist? $has_88\n";

// 2. Check if 100 exists
$has_100 = in_array(100, $scores) ? 'true' : 'false';
echo "2. Does 100 exist? $has_100\n";

// 3. Find the index of 91
$index_91 = array_search(91, $scores);
echo "3. Index of 91: $index_91\n";

// 4. Safely handle a value that doesn't exist (e.g., 100)
$missing_index = array_search(100, $scores);

echo "4. Safely checking for a missing value:\n";
// We use strict equality (===) because array_search can return 0 (which evaluates to false) 
// if the element is found at index 0.
if ($missing_index === false) {
    echo "   Value not found in the array.\n";
} else {
    echo "   Value found at index: $missing_index\n";
}
echo "\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Transformation Functions
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE D ---\n";

// Re-declare to ensure we have the exact original order
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. Remove duplicates
$unique_scores = array_unique($scores);
echo "1. Unique scores:\n";
print_r($unique_scores);

// 2. array_slice
$sliced_scores = array_slice($scores, 2, 5);
echo "\n2. Sliced scores:\n";
print_r($sliced_scores);
/*
 * PARAMETERS EXPLANATION for array_slice($scores, 2, 5):
 * - $scores: The input array.
 * - 2: The offset (start index). It starts taking elements from index 2 (the 3rd element, 88).
 * - 5: The length. It returns exactly 5 elements starting from that offset.
 */

// 3. Implode
$scores_string = implode(", ", $scores);
echo "\n3. Imploded string: $scores_string\n";

// 4. Reverse
$reversed_scores = array_reverse($scores);
echo "\n4. Reversed original array:\n";
print_r($reversed_scores);

?>