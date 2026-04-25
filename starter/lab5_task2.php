<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 2: Built-in Array Functions [6 marks]
 *
 * @author     Kimari Nevis Muchiri
 * @student    ENE212-0081/2022
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23/04/2026
 */

// Working dataset — use this array for ALL exercises below
$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Counting & Summing
// ══════════════════════════════════════════════════════════════
// Use count() to print total number of scores
// Use array_sum() to print total marks
// Compute and print average (to 2 decimal places)

echo "<h2>A: Counting and Summing Exercise</h2>";
echo "<hr>";

$n_counts = count($scores);
echo "The number of scores is $n_counts";
echo "<br>";
$t_scores = array_sum($scores);
echo "The sum of all $n_counts scores is $t_scores";
echo "<br>";

$avg = $t_scores/$n_counts;
echo "The average of all $n_counts scores is " . number_format($avg,2);
// ══════════════════════════════════════════════════════════════
// EXERCISE B — Sorting
// ══════════════════════════════════════════════════════════════
// 1. Sort $scores ascending using sort() — print result
// 2. Sort $scores descending using rsort() — print result
// 3. Sort $scores ascending again and use array_reverse()
//    to get descending — print result
// Note: explain in a comment why sort() modifies the original array
echo "<h2>B: Sorting</h2>";
echo "<hr>";

//Sorting in ascending order
sort($scores);
foreach($scores as $v){
    echo "$v<br>";
}
//Sorting in descending order
echo "<br>In Reverse order:<br>";
rsort($scores);
foreach($scores as $v){
    echo "$v<br>";
}

//Resorting to ascending order
sort($scores);
echo "<br>";
echo "Reverting back to ascending order: <br>";
foreach($scores as $v){
    echo "$v<br>";
}
//Final sorting in descending order
echo "<br>";
echo "Final sort in descending order: <br>";
$reversed = array_reverse($scores);
foreach($reversed as $l){
    echo "$l<br>";
}

//sort modified the original array because when php was was designed, arrays were heavy structures, such that, creating a duplicate of the orignial would use extra memory and make the program run slower. Therefore, sort(), rsort() were made to modify the original array so as to avoid these negatives.

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Searching
// ══════════════════════════════════════════════════════════════
// 1. Use in_array() to check if 88 exists — print true/false
// 2. Use in_array() to check if 100 exists — print true/false
// 3. Use array_search() to find the index of 91 — print it
// 4. Use array_search() on a value that doesn't exist —
//    show how to handle the false return value safely

echo "<h2>C: Searching</h2>";
echo "<hr>";

$is_present = in_array(88, $scores);
echo "Is 88 present in the scores? ";
var_dump($is_present);

$is_present100 = in_array(100, $scores);
// echo "$is_present100<br>";
echo "<br>Is 100 present in the scores? ";
var_dump($is_present100);
echo "<br>";
$pos = array_search(91, $scores);
echo "$pos<br>";

$delib = array_search(12, $scores);
echo $delib;
if ($delib === false){
    echo "Not found";
} else{
    echo "Found at index $delib";
}

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Transformation Functions
// ══════════════════════════════════════════════════════════════
// Use the original $scores array (re-declare if needed)
// 1. array_unique() — remove duplicates, print result
// 2. array_slice($scores, 2, 5) — print the slice and
//    explain what the parameters mean in a comment
// 3. implode(", ", $scores) — print as comma-separated string
// 4. array_reverse() — print reversed array

echo "<h2>D: Transformation functions</h2>";
echo "<hr>";

$scores = [72, 45, 88, 91, 63, 77, 55, 88, 49, 95, 63, 70];

$dup_free = array_unique($scores);
foreach($dup_free as $v){
    echo "$v<br>";
}
echo "There are  ". count($dup_free) . " items in the array<br>";

$slice = array_slice($scores,2, 5);
foreach($slice as $i){
    echo "$i<br>";
}

echo "<br>";
//The parameters of array_slice(), include, $array, which refers to the array which we are slicing, $offset refers to the index in the array at which slicing will begin, and $length refers to the total number of values that will be output as a result of the slice function, in this case, 5 values are given as the output.

$imploded = implode(", ", $scores);
echo $imploded;

$reversed_2 = array_reverse($scores);
echo "<br>";
echo "Reversed scores is given by: <br>";
foreach($reversed_2 as $r){
    echo "$r<br>";
}