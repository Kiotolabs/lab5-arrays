<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 3: Bubble Sort & Linear Search [7 marks]
 *
 * IMPORTANT: You must write pseudocode AND a flowchart for BOTH
 * the bubble sort and linear search in your PDF report BEFORE
 * writing any code below.
 *
 * @author     Kimari Nevis Muchiri
 * @student    ENE212-0081/2022
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       24/04/2026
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
//    in the worst case? Show your working

echo "<h2>A: Manual Bubble Sort (ascending)</h2>";
echo "<hr>";

echo "Starting Array: [" . implode(", ", $data) . "]<hr>";

$n = count($data);
for ($i = 0; $i < $n - 1; $i++){
    for ($j = 0; $j <$n - $i - 1; $j++){
        if ($data[$j] > $data[$j + 1]){
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
        }
    } 
    echo "Pass " . ($i + 1) . ": [" . implode(", ", $data) . "]<br>";
}

echo "<hr><strong>Final Result:</strong> [" . implode(", ", $data) . "]";

//The number of comparisons in bubble sort is defined by the sum of the first (n-1) integers
/**
*For n = 10:
* (10 * 9) / 2 = 45
*/
//Therefore, there are a total of 45 comparisons in the worst case

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Optimised Bubble Sort
// ══════════════════════════════════════════════════════════════
// Modify your bubble sort to use a $swapped flag.
// If no swaps occur in a full pass, the array is already sorted
// — break early. This is the optimised version.
// Test it on an already-sorted array and show it exits early.

echo "<h2>B: Optimised Bubble Sort </h2>";
echo "<hr>";

echo "<h3>Testing Unsorted Data</h3>";
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];
$n = count($data);

for ($i = 0; $i < $n - 1; $i++){
    $swapped = false;

    for ($j = 0; $j < $n - $i - 1; $j++){
        if ($data[$j] > $data[$j + 1]){
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;

            $swapped = true;
        }
    }

    echo "Pass " . ($i + 1) . ": [" . implode(", ", $data) . "]<br>";
    
    if ($swapped == false){
        echo "<strong>Exit triggered early. No swaps have been made this pass</strong>";
        break;
    }
}

echo "<h3>Testing Already-Sorted</h3>";

for ($i = 0; $i < $n - 1; $i++){
    $swapped = false;

    for ($j = 0; $j < $n - $i - 1; $j++){
        if ($data[$j] > $data[$j + 1]){
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
            $swapped = true; 
        }
    }
    echo "Pass " . ($i + 1) . ": [" . implode(", ", $data) . "]<br>";

    if ($swapped == false){
        echo "<strong>Exit triggered early. Algorithm stopped after one pass.</strong>";
        break;
    }
}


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

echo "<h2>C: Linear Search</h2>";
echo "<hr>";
function linearSearch($arr, $target){
    for ($i = 0; $i < count($arr); $i++){
        if ($arr[$i] === $target){
            return $i;
        }
    }
    return false;
}

echo "Data set: [" . implode(", ", $data) . "]<br><br>";

$target1 = 22;
$result1 = linearSearch($data, $target1);

if ($result1 !== false){
    echo "Found $target1 at index $result1<br>";
} else{
    echo "$target1 not found<br>";
}

$target2 = 99;
$result2 = linearSearch($data, $target2);

if ($result2 !== false){
    echo "Found $target2 at index $result2<br>";
} else{
    echo "$target2 not found<br>";
}


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Sort then Search
// ══════════════════════════════════════════════════════════════
// 1. Sort $data using your bubble sort from Exercise A
// 2. Run linearSearch() on the sorted array for value 47
// 3. In a comment, explain: after sorting, has the index of 47
//    changed compared to the original array? Why does this matter?

$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];
$target = 47;

$originalIndex = 7;

echo "<h2>D: Sort then Search</h2>";
echo "Original Index of $target: $originalIndex<br>";

$n = count($data);
for ($i = 0; $i < $n - 1; $i++){
    for ($j = 0; $j <$n - $i - 1; $j++){
        if ($data[$j] > $data[$j + 1]){
            $temp = $data[$j];
            $data[$j] = $data[$j + 1];
            $data[$j + 1] = $temp;
        }
    } 
}

echo "Sorted Array: [ " . implode(", ", $data) . "]<br>";

$newIndex = linearSearch($data, $target);

echo "New Index of $target: $newIndex<br><br>";

//The index of 47 changed compared to the original array. This matters because, the index, the value represents the location of the data, can change whenever you sort datasets.
//This is significant because whenever the index value changes for whatever reason, it becomes harder to locate the value associated with it, unless you use an associative array, which makes identification easier for developers.

?>