<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 3: Bubble Sort & Linear Search [7 marks]
 *
 * @author     Declan Munene
 * @student    ENE212-0061/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       April 27, 2026
 */

// Working dataset
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Manual Bubble Sort (ascending)
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE A: Standard Bubble Sort ---\n";

$n = count($data);
$temp_data = $data; // Using a copy to preserve original for later exercises

for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($temp_data[$j] > $temp_data[$j + 1]) {
            // Swap using $temp
            $temp = $temp_data[$j];
            $temp_data[$j] = $temp_data[$j + 1];
            $temp_data[$j + 1] = $temp;
        }
    }
    echo "Pass " . ($i + 1) . ": " . implode(", ", $temp_data) . "\n";
}

/**
 * Q: How many comparisons does bubble sort make for n=10 elements in the worst case?
 * A: The formula for comparisons is (n * (n - 1)) / 2.
 * For n=10: (10 * 9) / 2 = 45 comparisons.
 * Working: The first pass makes 9, the second 8, third 7... (9+8+7+6+5+4+3+2+1 = 45).
 */


// ══════════════════════════════════════════════════════════════
// EXERCISE B — Optimised Bubble Sort
// ══════════════════════════════════════════════════════════════
echo "\n--- EXERCISE B: Optimised Bubble Sort ---\n";

$sorted_array = [10, 20, 30, 40, 50]; // Test with already sorted array
echo "Testing on: " . implode(", ", $sorted_array) . "\n";

$n_opt = count($sorted_array);
for ($i = 0; $i < $n_opt - 1; $i++) {
    $swapped = false;
    for ($j = 0; $j < $n_opt - $i - 1; $j++) {
        if ($sorted_array[$j] > $sorted_array[$j + 1]) {
            $temp = $sorted_array[$j];
            $sorted_array[$j] = $sorted_array[$j + 1];
            $sorted_array[$j + 1] = $temp;
            $swapped = true;
        }
    }
    echo "Pass " . ($i + 1) . " completed.\n";
    if (!$swapped) {
        echo "No swaps occurred. Array is sorted. Exiting early at Pass " . ($i + 1) . ".\n";
        break;
    }
}


// ══════════════════════════════════════════════════════════════
// EXERCISE C — Linear Search
// ══════════════════════════════════════════════════════════════
echo "\n--- EXERCISE C: Linear Search ---\n";

function linearSearch(array $arr, $target) {
    foreach ($arr as $index => $value) {
        if ($value === $target) {
            return $index;
        }
    }
    return false;
}

$search_22 = linearSearch($data, 22);
echo "Search for 22: " . ($search_22 !== false ? "Found 22 at index $search_22" : "22 not found") . "\n";

$search_99 = linearSearch($data, 99);
echo "Search for 99: " . ($search_99 !== false ? "Found 99 at index $search_99" : "99 not found") . "\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Sort then Search
// ══════════════════════════════════════════════════════════════
echo "\n--- EXERCISE D: Sort then Search ---\n";

// 1. Sort the original $data array using bubble sort logic
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($data[$j] > $data[$j + 1]) {
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
        }
    }
}

// 2. Run linearSearch for 47 on the sorted array
$search_47 = linearSearch($data, 47);
echo "In sorted array: " . ($search_47 !== false ? "Found 47 at index $search_47" : "47 not found") . "\n";

/**
 * Explanation:
 * The index of 47 has changed from 7 (original) to 6 (sorted).
 * This matters because many algorithms (like Binary Search) require data to be sorted to work, 
 * but if you need to track the original position of data (e.g., a specific database record ID 
 * tied to an index), you must account for the shift or use associative keys.
 */
?>