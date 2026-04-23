<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 3: Bubble Sort & Linear Search [7 marks]
 *
 * IMPORTANT: You must write pseudocode AND a flowchart for BOTH
 * the bubble sort and linear search in your PDF report BEFORE
 * writing any code below.
 *
 * @author     Kelvin Mwenda Mutwiri
 * @student    ENE212-0067/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23 April 2026
 */

// Working dataset
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Manual Bubble Sort (ascending)
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE A: Manual Bubble Sort ---\n";
$dataA = $data; // Copy to preserve original
$n = count($dataA);

for ($i = 0; $i < $n - 1; $i++) {
    // Inner loop goes up to n - 1 - i because the last i elements are already sorted
    for ($j = 0; $j < $n - 1 - $i; $j++) {
        if ($dataA[$j] > $dataA[$j + 1]) {
            // Swap using a temporary variable
            $temp = $dataA[$j];
            $dataA[$j] = $dataA[$j + 1];
            $dataA[$j + 1] = $temp;
        }
    }
    // Print the array after EACH full outer pass
    echo "Pass " . ($i + 1) . ": [" . implode(", ", $dataA) . "]\n";
}

/* * Q: How many comparisons does bubble sort make for n=10 elements in the worst case? Show your working.
 * * A: In the worst-case scenario (an array sorted in reverse order), the algorithm must 
 * make the maximum number of comparisons. The formula for the sum of comparisons is:
 * $\frac{n(n-1)}{2}$
 * * For n = 10 elements:
 * $\frac{10(10-1)}{2} = \frac{10 \times 9}{2} = \frac{90}{2} = 45$ comparisons.
 */
echo "\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE B — Optimised Bubble Sort
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE B: Optimised Bubble Sort ---\n";
// Testing on an already sorted array
$sorted_data = [1, 2, 3, 4, 5];
$m = count($sorted_data);
$swapped = false;

echo "Initial Array: [" . implode(", ", $sorted_data) . "]\n";

for ($i = 0; $i < $m - 1; $i++) {
    $swapped = false;
    for ($j = 0; $j < $m - 1 - $i; $j++) {
        if ($sorted_data[$j] > $sorted_data[$j + 1]) {
            $temp = $sorted_data[$j];
            $sorted_data[$j] = $sorted_data[$j + 1];
            $sorted_data[$j + 1] = $temp;
            $swapped = true;
        }
    }
    
    echo "Completed Pass " . ($i + 1) . "...\n";
    
    // If no swaps occurred, the array is already sorted
    if (!$swapped) {
        echo "--> No swaps made during Pass " . ($i + 1) . ". Array is fully sorted. Exiting early.\n";
        break;
    }
}
echo "\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE C — Linear Search
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE C: Linear Search ---\n";

/**
 * Perform a linear search on an array.
 * * @param array $arr The array to search
 * @param mixed $target The value to find
 * @return int|false The index if found, false otherwise
 */
function linearSearch(array $arr, $target): int|false {
    for ($i = 0; $i < count($arr); $i++) {
        if ($arr[$i] === $target) {
            return $i; // Target found, return index
        }
    }
    return false; // Target not found
}

// Test 1: Find 22 in original $data
$result1 = linearSearch($data, 22);
if ($result1 !== false) {
    echo "Found 22 at index $result1\n";
} else {
    echo "22 not found\n";
}

// Test 2: Find 99 in original $data
$result2 = linearSearch($data, 99);
if ($result2 !== false) {
    echo "Found 99 at index $result2\n";
} else {
    echo "99 not found\n";
}
echo "\n";


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Sort then Search
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE D: Sort then Search ---\n";

// 1. We already sorted $data into $dataA in Exercise A.
echo "Sorted Array: [" . implode(", ", $dataA) . "]\n";

// 2. Run linearSearch() on the sorted array for value 47
$result_sorted = linearSearch($dataA, 47);
if ($result_sorted !== false) {
    echo "Found 47 at index $result_sorted in the sorted array.\n";
}

/*
 * 3. In a comment, explain: after sorting, has the index of 47 changed compared to the original array? Why does this matter?
 * * Explanation:
 * Yes, the index has changed. In the original array ($data), 47 was at index 7. 
 * After sorting ($dataA), 47 is now at index 6. 
 * * Why this matters:
 * If an array's index has intrinsic meaning—for example, if it maps to data in a 
 * parallel array (like $student_names[7] corresponding to $scores[7])—sorting the 
 * array independently destroys that relationship. Searching for the value after 
 * sorting will yield an index that no longer points to the correct corresponding data.
 */
?>