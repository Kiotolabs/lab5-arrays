<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     KIRAGU EPHY NJOKA
 * @student    ENE212-0061/2022
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       25-04-2026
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
<?php
// Exercise A — Counting & Summing
// Working dataset
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// Use count() to print total number of scores
$totalCount = count($scores);
echo "Total number of scores: $totalCount\n";

// Use array_sum() to print total marks
$totalSum = array_sum($scores);
echo "Total sum of marks: $totalSum\n";

// Compute and print average to 2 decimal places
$average = $totalSum / $totalCount;
printf("Average (to 2 decimal places): %.2f\n", $average);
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
// Exercise B — Sorting
// Working dataset
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. Sort $scores ascending using sort() — print result
$asc = $scores;
sort($asc);
echo "1. Ascending sort:\n";
print_r($asc);

// 2. Sort $scores descending using rsort() — print result
$desc = $scores;
rsort($desc);
echo "\n2. Descending sort (rsort):\n";
print_r($desc);

// 3. Sort $scores ascending again and use array_reverse() to get descending
$ascThenRev = $scores;
sort($ascThenRev);
$rev = array_reverse($ascThenRev);
echo "\n3. Ascending + array_reverse():\n";
print_r($rev);

// Explanation: why sort() modifies the original array
echo "\n// NOTE: sort() modifies the original array directly because it works by reference.\n";
echo "// This avoids creating a copy internally, which is more memory efficient.\n";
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
// Exercise C — Searching
// Working dataset (re-declared to avoid side effects)
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. in_array() to check if 88 exists — print true/false
$found88 = in_array(88, $scores);
echo "1. in_array(88): " . ($found88 ? "true" : "false") . "\n";

// 2. in_array() to check if 100 exists — print true/false
$found100 = in_array(100, $scores);
echo "2. in_array(100): " . ($found100 ? "true" : "false") . "\n";

// 3. array_search() to find the index of 91 — print it
$index91 = array_search(91, $scores);
echo "3. array_search(91): index = $index91\n";

// 4. Handle false return value safely
$target = 100;
$result = array_search($target, $scores);
if ($result !== false) {
    echo "4. Value $target found at index $result.\n";
} else {
    echo "4. Value $target not found (returned false).\n";
}
echo "// NOTE: Use !== false because array_search can return 0 (valid index) which is falsy in loose comparison.\n";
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
// Exercise D — Transformation Functions
// Working dataset (re-declared)
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. array_unique() — remove duplicates, print result
$unique = array_unique($scores);
echo "1. array_unique() - removes duplicates:\n";
print_r($unique);

// 2. array_slice($scores, 2, 5) — print the slice with explanation
$slice = array_slice($scores, 2, 5);
echo "\n2. array_slice(\$scores, 2, 5):\n";
print_r($slice);
echo "   // Explanation: start index = 2 (third element), length = 5 elements\n";

// 3. implode(", ", $scores) — print as comma-separated string
$string = implode(", ", $scores);
echo "\n3. implode(', ', \$scores): $string\n";

// 4. array_reverse() — print reversed array
$reversed = array_reverse($scores);
echo "\n4. array_reverse():\n";
print_r($reversed);
?>
