<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     Kimari Nevis Muchiri
 * @student    ENE212-0081/2022
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23/04/2026
 */

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Indexed Array: Sensor Readings
// ══════════════════════════════════════════════════════════════
// Declare an indexed array $temperatures with 6 float values:
// 36.5, 37.1, 38.4, 36.9, 39.2, 37.8
// 1. Print the array using print_r()
// 2. Access and print the 3rd and 5th elements by index
// 3. Traverse using a for loop — print each value with its index:
//    "Reading [0]: 36.5°C"
// 4. Traverse using foreach — same output format


$temperatures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];
print_r($temperatures);
echo "<br>";
echo "$temperatures[2]";
echo "<br>";
echo "$temperatures[4]";
echo "<hr>";

//Using for loop
for ($i = 0; $i < count($temperatures); $i++){
    echo "Reading [" . $i . "]: $temperatures[$i]°C<br>";
};

echo "<hr>";
//Using Foreach
$temps = [36.5 => 0, 37.1 => 1, 38.4 => 2, 36.9 => 3, 39.2 => 4, 37.7 =>5];
foreach($temperatures as $index => $val){
    echo "Reading [". $index . "]: $val °C<br>";
}

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Associative Array: Student Record
// ══════════════════════════════════════════════════════════════
// Declare an associative array $student with keys:
// "name", "reg_number", "course", "year", "gpa"
// Use your own details as values.
// 1. Print the full array with print_r()
// 2. Access and print name and gpa individually
// 3. Traverse with foreach (key => value) and print:
//    "name: Jane Wanjiku"
//    "reg_number: SCT212-0001/2024"  etc.

$student = ["name" => "Nevis", "reg_number" => "ENE212-0081/2022", "course" => "ECE", "year" => "2023", "gpa" => "4.0"];
echo "<br>";
print_r($student);


echo "<br>$student[name]<br>";
echo "$student[gpa]<br>";

foreach ($student as $k => $v){
    echo "$k: $v<br>";
}


// ══════════════════════════════════════════════════════════════
// EXERCISE C — Array Modification
// ══════════════════════════════════════════════════════════════
// Start with: $fruits = ["mango", "banana", "avocado"];
// 1. Add "pawpaw" using array_push()
// 2. Add "guava" using the [] syntax
// 3. Print the array after each addition
// 4. Remove the last element using array_pop() — print result
// 5. Remove "banana" using unset() — print result
// 6. Print count() before and after each modification

echo "<hr>";
$fruits = ["mango", "banana", "avocado"];
array_push($fruits, "pawpaw");
print_r($fruits);
echo "<p>The size of the array is: "  . count($fruits) . "</p>";
echo "<br>";
$fruits[] = "guava";

print_r($fruits);
echo "<p>The size of the array is: "  . count($fruits) . "</p>";

array_pop($fruits);
echo "<br>";
print_r($fruits);
echo "<p>The size of the array is: "  . count($fruits) . "</p>";

unset($fruits[1]);
echo "<br>";
print_r($fruits);
echo "<p>The size of the array is: "  . count($fruits) . "</p>";



// ══════════════════════════════════════════════════════════════
// EXERCISE D — Nested Array
// ══════════════════════════════════════════════════════════════
// Declare a nested associative array $lab_results with
// at least 3 students, each having: name, cat_total, exam
// Traverse with nested foreach and print a formatted
// result for each student showing name and total marks.

$lab_results = ["student_1" => [
                    "name" => "Sheila", 
                    "cat_total" => "11",
                    "exam" => "31",
                ],
                "student_2" => [
                    "name" => "Jill",
                    "cat_total" => "8",
                    "exam" => "27",
                ],
                "student_3" => [
                    "name" => "Julie",
                    "cat_total" => "13",
                    "exam" => "39", 
                ],
                "student_4" => [
                    "name" => "Ginny",
                    "cat_total" => "23",
                    "exam" => "48",
                ]
];

foreach ($lab_results as $student => $details){
    echo "<h3>$student</h3>";
    // echo "<hr>";
    foreach ($details as $k => $v){
        echo "$k: $v<br>";
    }
    echo "<hr>";
}


?>