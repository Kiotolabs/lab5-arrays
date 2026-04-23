<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 3: Bubble Sort & Linear Search [7 marks]
 *
 * IMPORTANT: You must write pseudocode AND a flowchart for BOTH
 * the bubble sort and linear search in your PDF report BEFORE
 * writing any code below.
 *
 * @author     Ken Amoke Odhiambo
 * @student    ENE-212-0220/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23/04/2026
 */
?>   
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
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];
$n = count($data);

echo "Starting Array: " . implode(", ", $data) . "<br><br>";

// Outer loop runs (n-1) times
for ($i = 0; $i < $n - 1; $i++) {
    
    // Inner loop compares adjacent pairs
    // We use ($n - $i - 1) because the last $i elements are already sorted
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($data[$j] > $data[$j + 1]) {
            // Swap using $temp variable
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
        }
    }
    
    // Print the array after each full outer pass to show progress
    echo "Pass " . ($i + 1) . ": " . implode(", ", $data) . "<br>";
}

echo "<br>Final Sorted Result: [" . implode(", ", $data) . "]";

/* COMMENT ANSWER:
  In the worst case (a reverse-sorted array), for n=10, 
  the number of comparisons is calculated as (n * (n - 1)) / 2.
  (10 * 9) / 2 = 45 comparisons.
  */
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
// Test with an already-sorted array to demonstrate the early exit
$data = [11, 12, 22, 25, 34, 38, 47, 55, 64, 90];
$n = count($data);

echo "Starting with sorted array: " . implode(", ", $data) . "<br><br>";

for ($i = 0; $i < $n - 1; $i++) {
    $swapped = false; // Reset flag at the start of each outer pass

    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($data[$j] > $data[$j + 1]) {
            // Swap logic
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
            
            $swapped = true; // A swap occurred!
        }
    }

    echo "Pass " . ($i + 1) . " completed.<br>";

    // If no two elements were swapped by inner loop, then break
    if ($swapped == false) {
        echo "<strong>Early Exit Triggered!</strong> Array is already sorted.<br>";
        break;
    }
}

echo "<br>Final Result: " . implode(", ", $data);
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

$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

/** 
 * Manually searches for a target value in an array.
 * * @param array $arr The haystack to search in
 * @param mixed $target The needle to find
 * @return int|false Returns the index if found, or false otherwise
*/

function linearSearch($arr, $target) {
    $n = count($arr);
    
    for ($i = 0; $i < $n; $i++) {
        // Check if current element matches the target
        if ($arr[$i] == $target) {
            return $i; // Return the index immediately and exit function
        }
    }
    
    // If the loop finishes without returning, the item isn't there
    return false;
}

// --- Testing the function ---

// Test 1: Finding 22
$search1 = 22;
$result1 = linearSearch($data, $search1);
echo "Searching for $search1: ";
if ($result1 !== false) {
    echo "Found at index $result1<br>";
} else {
    echo "Not found<br>";
}

// Test 2: Finding 99
$search2 = 99;
$result2 = linearSearch($data, $search2);
echo "Searching for $search2: ";
if ($result2 !== false) {
    echo "Found at index $result2<br>";
} else {
    echo "Not found<br>";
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
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

// 1. First, identify the original index of 47
$original_index = array_search(47, $data); 

// 2. Sort the array using Bubble Sort logic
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

// 3. Run your manual linearSearch() for the value 47
/*
function linearSearch($arr, $target) {
    foreach ($arr as $index => $value) {
        if ($value == $target) return $index;
    }
    return false;
}
    */

$new_index = linearSearch($data, 47);

echo "Original Index of 47: " . $original_index . "<br>";
echo "Sorted Array: " . implode(", ", $data) . "<br>";
echo "New Index of 47: " . $new_index . "<br><br>";

/* COMMENT ANSWER:
  Has the index changed? 
  Yes, the index of 47 moved from 7 to 6 (in this specific dataset).

  Why does this matter?
  This matters because if other parts of your program rely on the index 
  to identify a specific record (like a database ID or a specific sensor 
  location), sorting the array will break those references. You must 
  re-search for the item or use associative keys if the position 
  is meaningful.
  */
?>