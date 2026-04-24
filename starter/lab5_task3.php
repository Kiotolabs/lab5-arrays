<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 3: Bubble Sort & Linear Search [7 marks]
 *
 * IMPORTANT: You must write pseudocode AND a flowchart for BOTH
 * the bubble sort and linear search in your PDF report BEFORE
 * writing any code below.
 *
 * @author     Robin Wanyonyi
 * @student    ENE212-0208/2023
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
//    in the worst case? Show your working.

// TODO: Exercise A — Bubble Sort — your code here
echo "EXERCISE A<br>";
// Implement with nested for loops — outer runs (n-1) times, inner compares adjacent pairs
// Swap using a $temp variable when left > right
// Print the array after each full outer pass to show progress
// Expected final result: [11, 12, 22, 25, 34, 38, 47, 55, 64, 90]

$n = count($data);

// Bubble sort implementation
for ($i = 0; $i < $n - 1; $i++) {
	for ($j = 0; $j < $n - 1 - $i; $j++) {
		if ($data[$j] > $data[$j + 1]) {
			$temp = $data[$j];
			$data[$j] = $data[$j + 1];
			$data[$j + 1] = $temp;
		}
	}
	// Print array after each outer pass
	echo "Pass " . ($i + 1) . ": " . implode(", ", $data) . "<br>";
}

// Answer: For n=10, the worst case number of comparisons is (n-1) + (n-2) + ... + 1 = n(n-1)/2 = 10*9/2 = 45 comparisons


// ══════════════════════════════════════════════════════════════
// EXERCISE B — Optimised Bubble Sort
// ══════════════════════════════════════════════════════════════
// Modify your bubble sort to use a $swapped flag.
// If no swaps occur in a full pass, the array is already sorted
// — break early. This is the optimised version.
// Test it on an already-sorted array and show it exits early.

// TODO: Exercise B — Optimised Bubble Sort — your code here
echo "<hr>";
echo "EXERCISE B<br>";
// Add a $swapped flag — if no swaps occur in a full pass, break early
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38]; // Reset data
$n = count($data);
$swapped = true;
for ($i = 0; $i < $n - 1 && $swapped; $i++) {
	$swapped = false;
	for ($j = 0; $j < $n - 1 - $i; $j++) {
		if ($data[$j] > $data[$j + 1]) {
			$temp = $data[$j];
			$data[$j] = $data[$j + 1];
			$data[$j + 1] = $temp;
			$swapped = true;
		}
	}
	echo "Pass " . ($i + 1) . ": " . implode(", ", $data) . "<br>";
}
// Test on an already-sorted array to show early exit works
 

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
echo "<hr>";
echo "EXERCISE C<br>";
function linearSearch(array $arr, $target) {
	for ($i = 0; $i < count($arr); $i++) {
		if ($arr[$i] === $target) {
			return $i;
		}
	}
	return false;
}
// Test: linearSearch($data, 22) → index 4  |  linearSearch($data, 99) → not found
$result1 = linearSearch($data, 22);
echo "linearSearch(\$data, 22): " . (is_int($result1) ? "Found at index " . $result1 : "Not Found") . "<br>";

$result2 = linearSearch($data, 99);
echo "linearSearch(\$data, 99): " . (is_int($result2) ? "Found at index " . $result2 : "Not Found") . "<br>";


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Sort then Search
// ══════════════════════════════════════════════════════════════
// 1. Sort $data using your bubble sort from Exercise A
// 2. Run linearSearch() on the sorted array for value 47
// 3. In a comment, explain: after sorting, has the index of 47
//    changed compared to the original array? Why does this matter?

// TODO: Exercise D — your code here
echo "<hr>";
echo "EXERCISE D<br>";
// Reset and sort $data with bubble sort
$data = [64, 34, 25, 12, 22, 11, 90, 47, 55, 38];
$n = count($data);

for ($i = 0; $i < $n - 1; $i++) {
	for ($j = 0; $j < $n - 1 - $i; $j++) {
		if ($data[$j] > $data[$j + 1]) {
			$temp = $data[$j];
			$data[$j] = $data[$j + 1];
			$data[$j + 1] = $temp;
		}
	}
}

// Search for 47 in sorted array
$index = linearSearch($data, 47);
echo "Value 47 found at index: " . (is_int($index) ? $index : "not found") . "<br>";
echo "Sorted array: " . implode(", ", $data) . "<br>";

/*
Answer: YES, the index of 47 HAS CHANGED after sorting.
- Original array: [64, 34, 25, 12, 22, 11, 90, 47, 55, 38] → 47 was at index 7
- Sorted array: [11, 12, 22, 25, 34, 38, 47, 55, 64, 90] → 47 is now at index 6

Why this matters:
1. The actual value doesn't change, but its POSITION changes when we sort.
2. If code relies on knowing where an element is (like using array indices),
   we must account for the fact that sorting rearranges positions.
3. This is why sorted arrays enable more efficient search algorithms—
   we know the relative order and can use binary search instead of linear search.
*/
?>