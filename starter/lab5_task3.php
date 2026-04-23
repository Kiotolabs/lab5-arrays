<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 3: Bubble Sort & Linear Search [7 marks]
 *
 * IMPORTANT: You must write pseudocode AND a flowchart for BOTH
 * the bubble sort and linear search in your PDF report BEFORE
 * writing any code below.
 *
 * @author     [Joshua Mativo Maluki]
 * @student    [ENE212-0071/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [23/04/2026]
 */

echo "<h2>Task 3 — Bubble Sort & Linear Search</h2>";
echo "<hr>";

// Working dataset
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Manual Bubble Sort (ascending)
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise A — Manual Bubble Sort (ascending)</h3>";
echo "<p>Sorting: [" . implode(", ", $data) . "]</p>";
echo "<p>Printing array after each full outer pass:</p>";
echo "<pre style='background:#f5f5f5; padding:10px;'>";

$arr = $data; // work on a copy so original $data stays intact
$n   = count($arr);

// Outer loop: runs (n-1) times
for ($i = 0; $i < $n - 1; $i++) {
    // Inner loop: compares adjacent pairs
    // Each pass bubbles the largest unsorted element to its place
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($arr[$j] > $arr[$j + 1]) {
            // Swap using $temp variable
            $temp        = $arr[$j];
            $arr[$j]     = $arr[$j + 1];
            $arr[$j + 1] = $temp;
        }
    }
    // Print array after each full outer pass
    echo "Pass " . ($i + 1) . ": [" . implode(", ", $arr) . "]\n";
}

echo "</pre>";
echo "<p><strong>Final sorted result:</strong> [" . implode(", ", $arr) . "]</p>";

// Q: Worst-case comparisons for n=10
// The outer loop runs (n-1) = 9 times.
// Pass 1: (n-1)   = 9 comparisons
// Pass 2: (n-2)   = 8 comparisons
// Pass 3: (n-3)   = 7 comparisons  ... and so on
// Total = 9+8+7+6+5+4+3+2+1 = 45 comparisons
// Formula: n*(n-1)/2 = 10*9/2 = 45 comparisons in worst case.
echo "<p><em>Worst-case comparisons for n=10: 9+8+7+6+5+4+3+2+1 = <strong>45</strong> comparisons (formula: n×(n-1)/2)</em></p>";

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Optimised Bubble Sort
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise B — Optimised Bubble Sort (with \$swapped flag)</h3>";

// Test on an already-sorted array to demonstrate early exit
$sorted_input = [11, 12, 22, 25, 34, 38, 47, 55, 64, 90];
echo "<p>Testing on already-sorted array: [" . implode(", ", $sorted_input) . "]</p>";
echo "<pre style='background:#f5f5f5; padding:10px;'>";

$arr2 = $sorted_input;
$n2   = count($arr2);

for ($i = 0; $i < $n2 - 1; $i++) {
    $swapped = false; // reset flag at start of each pass

    for ($j = 0; $j < $n2 - $i - 1; $j++) {
        if ($arr2[$j] > $arr2[$j + 1]) {
            $temp          = $arr2[$j];
            $arr2[$j]      = $arr2[$j + 1];
            $arr2[$j + 1]  = $temp;
            $swapped       = true; // a swap occurred
        }
    }

    echo "Pass " . ($i + 1) . ": [" . implode(", ", $arr2) . "]";

    // If no swaps occurred in this pass, array is already sorted — exit early
    if (!$swapped) {
        echo "  ← no swaps, exiting early!\n";
        break;
    } else {
        echo "\n";
    }
}

echo "</pre>";
echo "<p><strong>Result:</strong> Optimised sort exits after Pass 1 because no swaps were needed — the array was already sorted.</p>";

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Linear Search
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise C — Linear Search</h3>";

// Linear search function — no in_array() or array_search() used
function linearSearch(array $arr, $target): int|false
{
    for ($i = 0; $i < count($arr); $i++) {
        if ($arr[$i] === $target) {
            return $i; // return index immediately when found
        }
    }
    return false; // target not found in array
}

// Test 1: search for 22 in original $data
$result22 = linearSearch($data, 22);
if ($result22 !== false) {
    echo "linearSearch(\$data, 22): <strong>Found 22 at index $result22</strong><br>";
} else {
    echo "linearSearch(\$data, 22): 22 not found<br>";
}

// Test 2: search for 99 — not in array
$result99 = linearSearch($data, 99);
if ($result99 !== false) {
    echo "linearSearch(\$data, 99): Found 99 at index $result99<br>";
} else {
    echo "linearSearch(\$data, 99): <strong>99 not found</strong><br>";
}

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Sort then Search
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise D — Sort then Search</h3>";

// 1. Sort $data using bubble sort
$data_sorted = $data; // copy original
$ns = count($data_sorted);
for ($i = 0; $i < $ns - 1; $i++) {
    for ($j = 0; $j < $ns - $i - 1; $j++) {
        if ($data_sorted[$j] > $data_sorted[$j + 1]) {
            $temp               = $data_sorted[$j];
            $data_sorted[$j]    = $data_sorted[$j + 1];
            $data_sorted[$j + 1]= $temp;
        }
    }
}

echo "<p>Original array: [" . implode(", ", $data) . "]</p>";
echo "<p>Sorted array:   [" . implode(", ", $data_sorted) . "]</p>";

// 2. Run linearSearch() on sorted array for value 47
$result47 = linearSearch($data_sorted, 47);
if ($result47 !== false) {
    echo "<p>linearSearch(sorted, 47): <strong>Found 47 at index $result47</strong></p>";
} else {
    echo "<p>linearSearch(sorted, 47): 47 not found</p>";
}

// Comment: After sorting, has the index of 47 changed?
// In the original array, 47 is at index 7.
// After bubble sort (ascending), 47 is at index 6.
// YES — the index changes after sorting because elements are
// rearranged into a new order. This matters because if you sort
// first and then search, you must use the index relative to the
// SORTED array, not the original. For finding a VALUE, linear
// search still works correctly — but the index it returns now
// refers to the sorted array's position, not the original.
echo "<p><em>Note: In the original array, 47 was at index 7. After sorting, it moved to index $result47. The index changes because sorting rearranges elements — always note which array version an index refers to.</em></p>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
