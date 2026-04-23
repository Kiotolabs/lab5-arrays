<?php

/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 3: Bubble Sort & Linear Search [7 marks]
 *
 * IMPORTANT: You must write pseudocode AND a flowchart for BOTH
 * the bubble sort and linear search in your PDF report BEFORE
 * writing any code below.
 *
 * @author     David Kimutai
 * @student    ENE212-0062/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23/06/2026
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


$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];
$n = count($data);

echo "Initial Array: [" . implode(", ", $data) . "]\n\n";

// Bubble Sort Implementation
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        // Compare adjacent pairs
        if ($data[$j] > $data[$j + 1]) {
            // Swap using a $temp variable
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
        }
    }

    // Print the array after EACH full outer pass
    echo "Pass " . ($i + 1) . ": [" . implode(", ", $data) . "]\n";
}

echo "\nFinal Sorted Array: [" . implode(", ", $data) . "]\n";

/*
// ══════════════════════════════════════════════════════════════
// Q: How many comparisons does bubble sort make for n=10 elements
//    in the worst case? Show your working.
// ══════════════════════════════════════════════════════════════
// Working:
// The total number of comparisons is the sum of (n-1) + (n-2) + ... + 1.
// For n=10:
// Pass 1: 9 comparisons
// Pass 2: 8 comparisons
// Pass 3: 7 comparisons
// Pass 4: 6 comparisons
// Pass 5: 5 comparisons
// Pass 6: 4 comparisons
// Pass 7: 3 comparisons
// Pass 8: 2 comparisons
// Pass 9: 1 comparison
//
// Calculation: 9 + 8 + 7 + 6 + 5 + 4 + 3 + 2 + 1 = 45
// General Formula: (n * (n - 1)) / 2
// (10 * 9) / 2 = 45
//
// Answer: 45 comparisons.
*/




// ══════════════════════════════════════════════════════════════
// EXERCISE B — Optimised Bubble Sort
// ══════════════════════════════════════════════════════════════
// Modify your bubble sort to use a $swapped flag.
// If no swaps occur in a full pass, the array is already sorted
// — break early. This is the optimised version.
// Test it on an already-sorted array and show it exits early.


function optimizedBubbleSort($arr)
{
    $n = count($arr);

    for ($i = 0; $i < $n - 1; $i++) {
        $swapped = false; // Reset flag for each pass

        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] > $arr[$j + 1]) {
                // Swap
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;

                $swapped = true; // A swap occurred
            }
        }

        echo "Pass " . ($i + 1) . " completed.\n";

        // If no two elements were swapped by inner loop, then break
        if ($swapped == false) {
            echo "--- No swaps occurred. Array is sorted. Exiting early! ---\n";
            break;
        }
    }
    return $arr;
}

// TEST 1: Unsorted Data
echo "### TESTING UNSORTED DATA ###\n";
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];
$sorted_data = optimizedBubbleSort($data);
echo "Result: [" . implode(", ", $sorted_data) . "]\n\n";

// TEST 2: Already Sorted Data (The Optimization Test)
echo "### TESTING ALREADY SORTED DATA ###\n";
$sorted_array = [11, 12, 22, 25, 34, 38, 47, 55, 64, 90];
$final_test = optimizedBubbleSort($sorted_array);
echo "Result: [" . implode(", ", $final_test) . "]\n";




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


$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

/**
 * Manually searches for a value in an array.
 * * @param array $arr The array to search through
 * @param mixed $target The value to find
 * @return int|false The index if found, false otherwise
 */
function linearSearch(array $arr, $target)
{
    $n = count($arr);

    for ($i = 0; $i < $n; $i++) {
        // Check if the current element matches the target
        if ($arr[$i] == $target) {
            return $i; // Return the index immediately
        }
    }

    // If the loop finishes without returning, the value doesn't exist
    return false;
}

// Test cases
$targets = [22, 99];

foreach ($targets as $t) {
    $result = linearSearch($data, $t);

    if ($result !== false) {
        echo "Found $t at index $result\n";
    } else {
        echo "$t not found\n";
    }
}


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Sort then Search
// ══════════════════════════════════════════════════════════════
// 1. Sort $data using your bubble sort from Exercise A
// 2. Run linearSearch() on the sorted array for value 47
// 3. In a comment, explain: after sorting, has the index of 47
//    changed compared to the original array? Why does this matter?


$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

// 1. Sort $data using Bubble Sort
$n = count($data);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($data[$j] > $data[$j + 1]) {
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
        }
    }
}

echo "Sorted Array: [" . implode(", ", $data) . "]\n";

// 2. Run linearSearch() on the sorted array

foreach ($arr as $index => $value) {
    if ($value == $target) return $index;
}
return false;


$target = 47;
$newIndex = linearSearch($data, $target);

if ($newIndex !== false) {
    echo "Found $target at index $newIndex in the sorted array.\n";
}

/*
// ══════════════════════════════════════════════════════════════
// 3. Explanation: Index Change & Importance
// ══════════════════════════════════════════════════════════════
// Q: Has the index of 47 changed?
// A: Yes. In the original array, 47 was at index 7. 
//    In the sorted array [11, 12, 22, 25, 34, 38, 47, 55, 64, 90], 
//    it is now at index 6.
//
// Q: Why does this matter?
// A: This is critical for data integrity. If you have a separate array 
//    storing labels (like student names) that corresponds to these 
//    scores by index, sorting the scores without sorting the names 
//    will "de-couple" the data. You would end up assigning the wrong 
//    score to the wrong person.
//
//    Furthermore, sorting is a prerequisite for much faster search 
//    algorithms, like Binary Search, which can find elements in 
//    O(log n) time instead of O(n).
*/
