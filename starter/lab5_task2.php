<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     [Kevin Mutua]
 * @student    [ENE212-0078/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [21st April 2026]
 */

// Working dataset — use this array for ALL exercises below
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];
?>

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Counting & Summing
// ══════════════════════════════════════════════════════════════
// Use count() to print total number of scores
// Use array_sum() to print total marks
// Compute and print average (to 2 decimal places)

// TODO: Exercise A — your code here
<?php
// The Dataset
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. count() — Total number of scores
$totalCount = count($scores);
echo "Total number of scores: " . $totalCount . "<br>";

// 2. array_sum() — Total marks
$totalSum = array_sum($scores);
echo "Total marks: " . $totalSum . "<br>";

// 3. Compute average to 2 decimal places
// Average = Sum / Count
$average = $totalSum / $totalCount;

// round() or number_format() works here. 
// number_format is often better for displaying strings.
echo "Average Score: " . number_format($average, 2) . "<br>";
?>

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Sorting
// ══════════════════════════════════════════════════════════════
// 1. Sort $scores ascending using sort() — print result
// 2. Sort $scores descending using rsort() — print result
// 3. Sort $scores ascending again and use array_reverse()
//    to get descending — print result
// Note: explain in a comment why sort() modifies the original array

// TODO: Exercise B — your code here
<?php

$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. sort() ascending
sort($scores);
echo "Ascending sort: " . implode(", ", $scores) . "<br>";

// 2. rsort() descending
rsort($scores);
echo "Descending (rsort): " . implode(", ", $scores) . "<br>";

// 3. Sort ascending then use array_reverse()
sort($scores); // Reset to ascending
$reversed = array_reverse($scores);
echo "Ascending then reversed: " . implode(", ", $reversed) . "<br><br>";

/* 4. Why does sort() modify the original array?
  
  In PHP, sort() passes the array by reference (indicated by the '&' in the 
  function signature: sort(&$array)). This is done for memory efficiency. 
  By modifying the original array instead of creating a copy, PHP saves 
  memory, especially when dealing with very large datasets.
*/
?>

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Searching
// ══════════════════════════════════════════════════════════════
// 1. Use in_array() to check if 88 exists — print true/false
// 2. Use in_array() to check if 100 exists — print true/false
// 3. Use array_search() to find the index of 91 — print it
// 4. Use array_search() on a value that doesn't exist —
//    show how to handle the false return value safely

// TODO: Exercise C — your code here
<?php
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. in_array(88, $scores)
echo "Is 88 in the array? " . (in_array(88, $scores) ? "True" : "False") . "<br>";

// 2. in_array(100, $scores)
echo "Is 100 in the array? " . (in_array(100, $scores) ? "True" : "False") . "<br>";

// 3. array_search(91, $scores)
$index = array_search(91, $scores);
echo "The index of 91 is: " . $index . "<br><br>";

// 4. Safely handling the 'false' return value
$search_value = 100;
$result = array_search($search_value, $scores);

echo "--- Safe Search Check for $search_value ---<br>";
if ($result !== false) {
    echo "Found $search_value at index: $result";
} else {
    echo "Value $search_value was not found in the array.";
}
?>

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Transformation Functions
// ══════════════════════════════════════════════════════════════
// Use the original $scores array (re-declare if needed)
// 1. array_unique() — remove duplicates, print result
// 2. array_slice($scores, 2, 5) — print the slice and
//    explain what the parameters mean in a comment
// 3. implode(", ", $scores) — print as comma-separated string
// 4. array_reverse() — print reversed array

// TODO: Exercise D — your code here
<?php
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. array_unique() — remove duplicates
$unique_scores = array_unique($scores);
echo "Unique scores: " . implode(", ", $unique_scores) . "<br>";

// 2. array_slice($scores, 2, 5) 
$sliced_scores = array_slice($scores, 2, 5);
echo "Sliced scores (index 2 to 6): " . implode(", ", $sliced_scores) . "<br>";
/* Explanation of array_slice parameters:
   - $scores: The input array.
   - 2: The offset (start index). It starts at the 3rd element.
   - 5: The length. It extracts exactly 5 elements from the starting point.
*/

// 3. implode(", ", $scores) — print as a string
$string_scores = implode(", ", $scores);
echo "Scores as a string: " . $string_scores . "<br>";

// 4. array_reverse() — print reversed
$reversed_scores = array_reverse($scores);
echo "Reversed scores: " . implode(", ", $reversed_scores) . "<br>";
?>