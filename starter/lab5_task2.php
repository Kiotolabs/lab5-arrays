<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     [Joshua Mativo Maluki]
 * @student    [ENE212-0071/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [23/04/2026]
 */

echo "<h2>Task 2 — Built-in Array Functions</h2>";
echo "<hr>";

// Working dataset — use this array for ALL exercises below
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

echo "<p><strong>Dataset:</strong> [" . implode(", ", $scores) . "]</p>";

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Counting & Summing
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise A — Counting & Summing</h3>";

// count() — total number of scores
$count = count($scores);
echo "count(): <strong>$count</strong> scores<br>";

// array_sum() — total marks
$total = array_sum($scores);
echo "array_sum(): <strong>$total</strong> total marks<br>";

// average to 2 decimal places
$average = round($total / $count, 2);
echo "Average: <strong>$average</strong><br>";

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Sorting
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise B — Sorting</h3>";

// sort() modifies the ORIGINAL array in place and resets all keys.
// This means the original order of $scores is permanently changed
// after sort() is called. Always work on a copy if you need the
// original preserved: $copy = $scores; sort($copy);

// 1. Sort ascending using sort()
$asc = $scores; // copy to preserve original
sort($asc);
echo "<strong>1. sort() ascending:</strong><br>";
echo "[" . implode(", ", $asc) . "]<br><br>";

// 2. Sort descending using rsort()
$desc = $scores;
rsort($desc);
echo "<strong>2. rsort() descending:</strong><br>";
echo "[" . implode(", ", $desc) . "]<br><br>";

// 3. Sort ascending then array_reverse() for descending
$asc2 = $scores;
sort($asc2);
$reversed_desc = array_reverse($asc2);
echo "<strong>3. sort() then array_reverse() (descending):</strong><br>";
echo "[" . implode(", ", $reversed_desc) . "]<br>";

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Searching
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise C — Searching</h3>";

// Re-use original $scores
// 1. in_array(88) — exists
$found88 = in_array(88, $scores);
echo "in_array(88): <strong>" . ($found88 ? "true — 88 exists" : "false") . "</strong><br>";

// 2. in_array(100) — does not exist
$found100 = in_array(100, $scores);
echo "in_array(100): <strong>" . ($found100 ? "true" : "false — 100 not in array") . "</strong><br>";

// 3. array_search(91) — returns index
$idx91 = array_search(91, $scores);
echo "array_search(91): <strong>found at index $idx91</strong><br>";

// 4. Handling false return value safely — search for a missing value
$idx999 = array_search(999, $scores);
// IMPORTANT: use strict !== false check (not just !$idx) because
// index 0 is falsy in PHP — always use !== false
if ($idx999 !== false) {
    echo "array_search(999): found at index $idx999<br>";
} else {
    echo "array_search(999): <strong>not found — returned false (handled safely with !== false)</strong><br>";
}

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Transformation Functions
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise D — Transformation Functions</h3>";

// Re-declare original $scores to ensure it is unchanged
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// 1. array_unique() — removes duplicate values
$unique = array_unique($scores);
echo "<strong>1. array_unique() — remove duplicates:</strong><br>";
echo "Original:  [" . implode(", ", $scores) . "] (" . count($scores) . " elements)<br>";
echo "Unique:    [" . implode(", ", $unique) . "] (" . count($unique) . " elements)<br>";
echo "Duplicates removed: 88 and 63 each appeared twice<br><br>";

// 2. array_slice($scores, 2, 5) — start at index 2, take 5 elements
// Parameters: array_slice(array, start_index, length)
// start_index=2 means begin at the 3rd element (index 2)
// length=5 means extract 5 consecutive elements
$slice = array_slice($scores, 2, 5);
echo "<strong>2. array_slice(\$scores, 2, 5):</strong><br>";
echo "Result: [" . implode(", ", $slice) . "]<br>";
echo "Explanation: start at index 2 (value 88), take 5 elements → 88, 91, 63, 77, 55<br><br>";

// 3. implode() — join array into a comma-separated string
$string = implode(", ", $scores);
echo "<strong>3. implode(', ', \$scores):</strong><br>";
echo "Result: \"$string\"<br><br>";

// 4. array_reverse() — reverse the array
$reversed = array_reverse($scores);
echo "<strong>4. array_reverse():</strong><br>";
echo "Original: [" . implode(", ", $scores) . "]<br>";
echo "Reversed: [" . implode(", ", $reversed) . "]<br>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";

