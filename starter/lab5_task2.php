<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     Robin Wanyonyi
 * @student    ENE212-0208/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       24/04/2026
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
echo "EXERCISE A<br>";
echo "Total number of scores: " . count($scores) . "<br>";
echo "Total marks: " . array_sum($scores) . "<br>";
echo "Average: " . number_format(array_sum($scores) / count($scores), 2) . "<br>";

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Sorting
// ══════════════════════════════════════════════════════════════
// 1. Sort $scores ascending using sort() — print result
// 2. Sort $scores descending using rsort() — print result
// 3. Sort $scores ascending again and use array_reverse()
//    to get descending — print result
// Note: explain in a comment why sort() modifies the original array

// TODO: Exercise B — your code here
echo "<hr>";

echo "EXERCISE B<br>";
sort($scores);
echo "Sorted ascending: ";
print_r($scores);
rsort($scores); 

echo "<br>";
echo "Sorted descending: ";
print_r($scores);
sort($scores);

echo "<br>";
echo "Reversed after sorting: ";
print_r($scores);
// The sort() function modifies the original array in place, which is why we see the changes reflected in the array itself.


// ══════════════════════════════════════════════════════════════
// EXERCISE C — Searching
// ══════════════════════════════════════════════════════════════
// 1. Use in_array() to check if 88 exists — print true/false
// 2. Use in_array() to check if 100 exists — print true/false
// 3. Use array_search() to find the index of 91 — print it
// 4. Use array_search() on a value that doesn't exist —
//    show how to handle the false return value safely

// TODO: Exercise C — your code here
echo "<hr>";
echo "EXERCISE C<br>";
echo "Is 88 in the array? " . (in_array(88, $scores) ? "true" : "false") . "<br>";
echo "Is 100 in the array? " . (in_array(100, $scores) ? "true" : "false") . "<br>";
$index = array_search(91, $scores);
echo "Index of 91: " . ($index !== false ? $index : "Not found") . "<br>";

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
echo "<hr>";
echo "EXERCISE D<br>";
echo "Array with duplicates removed: ";
print_r(array_unique($scores));

echo "<br>";
echo "Slice of array (index 2 to 6): ";
print_r(array_slice($scores, 2, 5)); // Parameters: array, offset, length
echo "Array as a string: " . implode(", ", $scores) . "<br>";
echo "Reversed array: ";
print_r(array_reverse($scores));
?>