<?php

/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     [Seth Almas anyonyi]
 * @student    [ENE212-0222/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [Date completed]
 */
?>
// Working dataset — use this array for ALL exercises below
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Counting & Summing
// ══════════════════════════════════════════════════════════════
// Use count() to print total number of scores
// Use array_sum() to print total marks
// Compute and print average (to 2 decimal places)

// TODO: Exercise A — your code here
<?php
echo "count: " . count($scores) . "<br>";
echo "total: " . array_sum($scores) . "<br>";
echo "average:" . (array_sum($scores) / count($scores)) . "<br>";

?>

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Sorting
// ══════════════════════════════════════════════════════════════
// 1. Sort $scores ascending using sort() — print result
// 2. Sort $scores descending using rsort() — print result
// 3. Sort $scores ascending again and use array_reverse()
// to get descending — print result
// Note: explain in a comment why sort() modifies the original array

// TODO: Exercise B — your code here
<?php
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];
sort($scores);
echo "Ascending: " . implode(",", $scores) . "<br>";
rsort($scores);
echo "Descending: " . implode(",", $scores) . "<br>";
sort(array_reverse($scores));
echo "Reversed: " . implode(",", $scores) . "<br>";

?>

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Searching
// ══════════════════════════════════════════════════════════════
// 1. Use in_array() to check if 88 exists — print true/false
// 2. Use in_array() to check if 100 exists — print true/false
// 3. Use array_search() to find the index of 91 — print it
// 4. Use array_search() on a value that doesn't exist —
// show how to handle the false return value safely

// TODO: Exercise C — your code here
<?php
echo in_array(88, $scores) ? "true" . "<br>" : "false" . "<br>";
echo in_array(100, $scores) ? "true" . "<br>" : "false" . "<br>";
$idx = array_search(91, $scores);
if ($idx) {
    echo "Found at $idx" . "<br>";
}
$idx2 = array_search(901, $scores);
if ($idx2) {
    echo "Found at $idx" . "<br>";
} else {
    echo "Not value found" . "<br>";
}

?>

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Transformation Functions
// ══════════════════════════════════════════════════════════════
// Use the original $scores array (re-declare if needed)
// 1. array_unique() — remove duplicates, print result
// 2. array_slice($scores, 2, 5) — print the slice and
// explain what the parameters mean in a comment
// 3. implode(", ", $scores) — print as comma-separated string
// 4. array_reverse() — print reversed array

// TODO: Exercise D — your code here
<?php
array_unique($scores);
echo "Unique: " . implode(",", $scores) . "<br>";
array_slice($scores, 2, 5);
echo "Sliced: " . implode(",", $scores) . "<br>";
echo implode(",", $scores) . "<br>";
array_reverse($scores);
echo "Reversed: " . implode(",", $scores) . "<br>";

?>