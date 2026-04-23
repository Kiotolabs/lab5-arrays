<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 3: Bubble Sort & Linear Search [7 marks]
 *
 * @author     Kelvin Mwenda Mutwiri
 * @student    ENE212-0067/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23 April 2026
 */

$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];

// EXERCISE A
$arr1 = $data;
$n = count($arr1);

for($i = 0; $i < $n - 1; $i++) {
    for($j = 0; $j < $n - $i - 1; $j++) {
        if($arr1[$j] > $arr1[$j+1]) {
            $temp = $arr1[$j];
            $arr1[$j] = $arr1[$j+1];
            $arr1[$j+1] = $temp;
        }
    }
    echo "Pass " . ($i+1) . ": " . implode(", ", $arr1) . "\n";
}

// Q: How many comparisons does bubble sort make for n=10 elements in the worst case? Show your working.
// A: The formula is n(n-1)/2. For 10 elements: 10 * 9 / 2 = 90 / 2 = 45 comparisons.

// EXERCISE B
$arr2 = [1, 2, 3, 4, 5];
$len = count($arr2);

for($i = 0; $i < $len - 1; $i++) {
    $swapped = false;
    for($j = 0; $j < $len - $i - 1; $j++) {
        if($arr2[$j] > $arr2[$j+1]) {
            $temp = $arr2[$j];
            $arr2[$j] = $arr2[$j+1];
            $arr2[$j+1] = $temp;
            $swapped = true;
        }
    }
    if($swapped == false) {
        echo "Array is sorted. Exiting early on pass " . ($i+1) . "\n";
        break;
    }
}

// EXERCISE C
function linearSearch(array $arr, $target) {
    for($i = 0; $i < count($arr); $i++) {
        if($arr[$i] == $target) {
            return $i;
        }
    }
    return false;
}

$find_22 = linearSearch($data, 22);
if($find_22 !== false) {
    echo "Found 22 at index $find_22\n";
} else {
    echo "22 not found\n";
}

$find_99 = linearSearch($data, 99);
if($find_99 !== false) {
    echo "Found 99 at index $find_99\n";
} else {
    echo "99 not found\n";
}

// EXERCISE D
$find_47 = linearSearch($arr1, 47);
echo "Found 47 at index $find_47 in the sorted array\n";

// In the original array, 47 was at index 7. After sorting it is at index 6. 
// This matters because if you have parallel arrays, sorting only one of them will mess up the matching indexes.
?>