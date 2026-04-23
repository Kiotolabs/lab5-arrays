<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     [Collins Muchiri]
 * @student    [ENE212-0059/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [23/04/2026]
 */

// Working dataset — use this array for ALL exercises below
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Counting & Summing
// ══════════════════════════════════════════════════════════════
// Use count() to print total number of scores
// Use array_sum() to print total marks
// Compute and print average (to 2 decimal places)

// TODO: Exercise A — your code here

echo "Count: " . count($scores) . "<br>";
echo "Total: " . array_sum($scores) . "<br>";
echo "Average: " . number_format(array_sum($scores)/count($scores), 2) . "<br>";


// ══════════════════════════════════════════════════════════════
// EXERCISE B — Sorting
// ══════════════════════════════════════════════════════════════
// 1. Sort $scores ascending using sort() — print result
// 2. Sort $scores descending using rsort() — print result
// 3. Sort $scores ascending again and use array_reverse()
//    to get descending — print result
// Note: explain in a comment why sort() modifies the original array

// TODO: Exercise B — your code here

sort($scores);
echo "Ascending: " . implode(",", $scores) . "<br>";

rsort($scores);
echo "Descending: " . implode(",", $scores) . "<br>";

sort($scores);
$desc = array_reverse($scores);
echo "Reversed Desc: " . implode(",", $desc) . "<br>";
// ══════════════════════════════════════════════════════════════
// EXERCISE C — Searching
// ══════════════════════════════════════════════════════════════
// 1. Use in_array() to check if 88 exists — print true/false
// 2. Use in_array() to check if 100 exists — print true/false
// 3. Use array_search() to find the index of 91 — print it
// 4. Use array_search() on a value that doesn't exist —
//    show how to handle the false return value safely

// TODO: Exercise C — your code here

echo in_array(88, $scores) ? "88 exists<br>" : "88 not found<br>";
echo in_array(100, $scores) ? "100 exists<br>" : "100 not found<br>";

$idx = array_search(91, $scores);
if ($idx !== false) {
    echo "91 found at index $idx<br>";
}

$idx2 = array_search(901, $scores);
if ($idx2 !== false) {
    echo "901 found at index $idx2<br>";
} else {
    echo "901 not found<br>";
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

// TODO: Exercise D — your code here
$unique = array_unique($scores);
echo "Unique: " . implode(",", $unique) . "<br>";

$slice = array_slice($scores, 2, 5); // start index 2, take 5 elements
echo "Sliced: " . implode(",", $slice) . "<br>";

echo "CSV: " . implode(", ", $scores) . "<br>";

$reversed = array_reverse($scores);
echo "Reversed: " . implode(",", $reversed) . "<br>";

?>