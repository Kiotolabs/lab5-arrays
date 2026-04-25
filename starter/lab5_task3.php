<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 3: Bubble Sort & Linear Search [7 marks]
 *
 * IMPORTANT: You must write pseudocode AND a flowchart for BOTH
 * the bubble sort and linear search in your PDF report BEFORE
 * writing any code below.
 *
 * @author     KIRAGU EPHY NJOKA
 * @student    ENE212-0061/2022
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       25-04-2026
 */

// Working dataset
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Manual Bubble Sort (ascending)
// ══════════════════════════════════════════════════════════════
// Implement bubble sort WITHOUT using PHP's sort() function.
// Use nested for loops.
// Rules:
//   - Outer loop: runs (n-1) times
//   - Inner loop: compares adjacent pairs
//   - Swap if left > right using a $temp variable
//   - Print the array after EACH full outer pass to show progress
//
// Expected: [11, 12, 22, 25, 34, 38, 47, 55, 64, 90]
//
// After sorting, answer in a comment:
// Q: How many comparisons does bubble sort make for n=10 elements
//    in the worst case? Show your working.

// TODO: Exercise A — Bubble Sort — your code here
<?php
// Exercise A — Manual Bubble Sort (ascending)
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];
$n = count($data);

echo "Original array:\n";
print_r($data);
echo "\n--- Bubble Sort Progress ---\n";

// Bubble sort – nested loops
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - 1 - $i; $j++) {
        if ($data[$j] > $data[$j + 1]) {
            // swap using $temp variable
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
        }
    }
    echo "After pass " . ($i + 1) . ":\n";
    print_r($data);
}

echo "\nFinal sorted array:\n";
print_r($data);

// Answer: worst-case comparisons for n=10
echo "\n// ANSWER: Worst-case comparisons = n*(n-1)/2 = 10*9/2 = 45 comparisons.\n";
?>

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Optimised Bubble Sort
// ══════════════════════════════════════════════════════════════
// Modify your bubble sort to use a $swapped flag.
// If no swaps occur in a full pass, the array is already sorted
// — break early. This is the optimised version.
// Test it on an already-sorted array and show it exits early.

// TODO: Exercise B — Optimised Bubble Sort — your code here
<?php
// Exercise B — Optimised Bubble Sort with early exit

// 1. Sort the original unsorted array
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];
$n = count($data);
echo "--- Optimised Bubble Sort on unsorted array ---\n";
$pass = 0;
for ($i = 0; $i < $n - 1; $i++) {
    $swapped = false;
    for ($j = 0; $j < $n - 1 - $i; $j++) {
        if ($data[$j] > $data[$j + 1]) {
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
            $swapped = true;
        }
    }
    $pass++;
    echo "Pass $pass: ";
    print_r($data);
    if (!$swapped) {
        echo "→ No swaps, early exit after pass $pass.\n";
        break;
    }
}

// 2. Test on an already-sorted array (shows early exit after first pass)
echo "\n--- Testing on already-sorted array [11,12,22,25,34,...] ---\n";
$sorted = [11, 12, 22, 25, 34, 38, 47, 55, 64, 90];
$m = count($sorted);
$pass2 = 0;
for ($i = 0; $i < $m - 1; $i++) {
    $swapped = false;
    for ($j = 0; $j < $m - 1 - $i; $j++) {
        if ($sorted[$j] > $sorted[$j + 1]) {
            $temp = $sorted[$j];
            $sorted[$j] = $sorted[$j + 1];
            $sorted[$j + 1] = $temp;
            $swapped = true;
        }
    }
    $pass2++;
    echo "Pass $pass2: ";
    print_r($sorted);
    if (!$swapped) {
        echo "→ Already sorted – stopping after first pass (no swaps).\n";
        break;
    }
}
?>

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Linear Search
// ══════════════════════════════════════════════════════════════
// Implement a linear search function:
//   linearSearch(array $arr, $target): int|false
// Returns the INDEX of $target if found, false if not found.
// Do NOT use in_array() or array_search() — implement manually.
//
// Test with:
//   linearSearch($data, 22)  → should return index 4 (original array)
//   linearSearch($data, 99)  → should return false
//
// Print clearly: "Found 22 at index 4" or "99 not found"

// TODO: Exercise C — Linear Search — your code here
<?php
// Exercise C — Linear Search (no built-in functions)
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

function linearSearch($arr, $target) {
    for ($i = 0; $i < count($arr); $i++) {
        if ($arr[$i] === $target) {
            return $i;     // return index if found
        }
    }
    return false;          // not found
}

// Test 1: target = 22
$result1 = linearSearch($data, 22);
if ($result1 !== false) {
    echo "Found 22 at index $result1\n";
} else {
    echo "22 not found\n";
}

// Test 2: target = 99
$result2 = linearSearch($data, 99);
if ($result2 !== false) {
    echo "Found 99 at index $result2\n";
} else {
    echo "99 not found\n";
}
?>


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Sort then Search
// ══════════════════════════════════════════════════════════════
// 1. Sort $data using your bubble sort from Exercise A
// 2. Run linearSearch() on the sorted array for value 47
// 3. In a comment, explain: after sorting, has the index of 47
//    changed compared to the original array? Why does this matter?

// TODO: Exercise D — your code here
<?php
// Exercise D — Sort then Search

// Original data
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];
echo "Original array:\n";
print_r($data);

// 1. Sort $data using bubble sort (from Exercise A)
$sorted = $data;
$n = count($sorted);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - 1 - $i; $j++) {
        if ($sorted[$j] > $sorted[$j + 1]) {
            $temp = $sorted[$j];
            $sorted[$j] = $sorted[$j + 1];
            $sorted[$j + 1] = $temp;
        }
    }
}
echo "\nAfter bubble sort (ascending):\n";
print_r($sorted);

// 2. Linear search for 47 on the sorted array
function linearSearch($arr, $target) {
    for ($i = 0; $i < count($arr); $i++) {
        if ($arr[$i] === $target) {
            return $i;
        }
    }
    return false;
}

$index = linearSearch($sorted, 47);
echo "\nSearching for 47 in the sorted array...\n";
if ($index !== false) {
    echo "Found 47 at index $index\n";
} else {
    echo "47 not found\n";
}

// 3. Explanation
echo "\n// COMMENT:\n";
echo "In the original array, 47 was at index 7 (0-based). After sorting,\n";
echo "its index changed to 6. Sorting rearranges elements unpredictably,\n";
echo "so the index of a value is not preserved. This matters if you need\n";
echo "to track the original position — you must search before sorting\n";
echo "or store a mapping of values to original indices.\n";
?>
