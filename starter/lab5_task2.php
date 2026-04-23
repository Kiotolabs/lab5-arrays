<?php

/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     David Kimutai
 * @student    ENE212-0062/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23/04/2026
 */

// Working dataset — use this array for ALL exercises below
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Counting & Summing
// ══════════════════════════════════════════════════════════════
// Use count() to print total number of scores
// Use array_sum() to print total marks
// Compute and print average (to 2 decimal places)



$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];


$total_count = count($scores);
echo "Total number of scores: " . $total_count . "\n";


$sum_marks = array_sum($scores);
echo "Total marks: " . $sum_marks . "\n";


if ($total_count > 0) {
    $average = $sum_marks / $total_count;


    echo "Average score: " . number_format($average, 2) . "\n";
} else {
    echo "Cannot compute average for an empty array.\n";
}




// ══════════════════════════════════════════════════════════════
// EXERCISE B — Sorting
// ══════════════════════════════════════════════════════════════
// 1. Sort $scores ascending using sort() — print result
// 2. Sort $scores descending using rsort() — print result
// 3. Sort $scores ascending again and use array_reverse()
//    to get descending — print result
// Note: explain in a comment why sort() modifies the original array



$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

/* NOTE: Why does sort() modify the original array?
  In PHP, sort functions pass the array by "reference" (&). 
  This means the function works directly on the memory address of the 
  original variable rather than creating a temporary copy. This is 
  more memory-efficient, especially for very large datasets.
*/


sort($scores);
echo "--- 1. Sorted Ascending (sort) ---\n";
print_r($scores);
echo "\n";


rsort($scores);
echo "--- 2. Sorted Descending (rsort) ---\n";
print_r($scores);
echo "\n";


sort($scores);
$reversed = array_reverse($scores);
echo "--- 3. Descending via array_reverse ---\n";
print_r($reversed);




// ══════════════════════════════════════════════════════════════
// EXERCISE C — Searching
// ══════════════════════════════════════════════════════════════
// 1. Use in_array() to check if 88 exists — print true/false
// 2. Use in_array() to check if 100 exists — print true/false
// 3. Use array_search() to find the index of 91 — print it
// 4. Use array_search() on a value that doesn't exist —
//    show how to handle the false return value safely


$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1 & 2. Use in_array() to check for 88 and 100
// Note: We use a ternary operator or var_dump to show true/false as text
echo "Does 88 exist? " . (in_array(88, $scores) ? "True" : "False") . "\n";
echo "Does 100 exist? " . (in_array(100, $scores) ? "True" : "False") . "\n\n";

// 3. Use array_search() to find the index of 91
$index91 = array_search(91, $scores);
echo "The index of 91 is: " . $index91 . "\n\n";

// 4. Use array_search() on a non-existent value (e.g., 100)
$searchVal = 100;
$result = array_search($searchVal, $scores);

echo "--- Safe Search Handling ---\n";
/* CRITICAL: We must use the identity operator (===) here. 
   If a value is found at index 0, PHP might treat 0 as 'false' 
   if we only use a simple (==) check. 
*/
if ($result !== false) {
    echo "Value $searchVal found at index: $result\n";
} else {
    echo "Value $searchVal was not found in the array.\n";
}




// ══════════════════════════════════════════════════════════════
// EXERCISE D — Transformation Functions
// ══════════════════════════════════════════════════════════════
// Use the original $scores array (re-declare if needed)
// 1. array_unique() — remove duplicates, print result
// 2. array_slice($scores, 2, 5) — print the slice and
//    explain what the parameters mean in a comment
// 3. implode(", ", $scores) — print as comma-separated string
// 4. array_reverse() — print reversed array


$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. array_unique() — Remove duplicates
$unique_scores = array_unique($scores);
echo "--- 1. Unique Scores ---\n";
print_r($unique_scores);
echo "\n";

// 2. array_slice($scores, 2, 5)
/* EXPLANATION:
   - Parameter 1 ($scores): The input array.
   - Parameter 2 (2): The starting offset. We start at index 2 (the 3rd element).
   - Parameter 3 (5): The length. We want to grab 5 elements total from that starting point.
*/
$slice = array_slice($scores, 2, 5);
echo "--- 2. Array Slice (Index 2, Length 5) ---\n";
print_r($slice);
echo "\n";

// 3. implode(", ", $scores) — Convert array to string
$string_scores = implode(", ", $scores);
echo "--- 3. Imploded String ---\n";
echo $string_scores . "\n\n";

// 4. array_reverse() — Reverse the array order
$reversed_scores = array_reverse($scores);
echo "--- 4. Reversed Array ---\n";
print_r($reversed_scores);
