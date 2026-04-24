<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     Robin Wanyonyi
 * @student    ENE212-0208/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       24/04/2026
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

// TODO: Exercise A — your code here
echo "EXERCISE A<br>";
$tempetures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];
print_r($tempetures ) . "<br>";
// Access 3rd and 5th elements by index
echo "<hr>";
echo "3rd element: " . $tempetures[2] . "°C<br>";
echo "5th element: " . $tempetures[4] . "°C<br>";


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

// TODO: Exercise B — your code here
echo "<hr>";
echo "EXERCISE B<br>";
// Declare $student with keys: name, reg_number, course, year, gpa
$student = [
    "name" => "Robin Wanyonyi",
    "reg_number" => "ENE212-0208/2023",
    "course" => "Computer Science",
    "year" => 3,
    "gpa" => 3.8
];
print_r($student);
echo "<hr>";
// Traverse with foreach ($student as $key => $value) and print each pair
foreach ($student as $key => $value) {
    echo "$key: $value<br>";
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

// TODO: Exercise C — your code here
echo "<hr>";   
echo "EXERCISE C<br>";
$fruits = ["mango", "banana", "avocado"];
echo "Initial array: ";
print_r($fruits);
echo "Count before modification: " . count($fruits) . "<br>";

// Add "pawpaw" using array_push() — print array
array_push($fruits, "pawpaw");
echo "After adding pawpaw: ";
print_r($fruits);
echo "Count after modification: " . count($fruits) . "<br>";

// Add "guava" using [] syntax — print array
$fruits[] = "guava";
echo "After adding guava: ";
print_r($fruits);
echo "Count after modification: " . count($fruits) . "<br>";

// Remove last element with array_pop() — print result
array_pop($fruits);
echo "After removing last element: ";
print_r($fruits);
echo "Count after modification: " . count($fruits) . "<br>";

// Remove "banana" with unset() — print result
unset($fruits[1]);
echo "After removing banana: ";
print_r($fruits);
echo "Count after modification: " . count($fruits) . "<br>";


// ══════════════════════════════════════════════════════════════
// EXERCISE D — Nested Array
// ══════════════════════════════════════════════════════════════
// Declare a nested associative array $lab_results with
// at least 3 students, each having: name, cat_total, exam
// Traverse with nested foreach and print a formatted
// result for each student showing name and total marks.

// TODO: Exercise D — your code here
echo "<hr>";    
echo "EXERCISE D<br>";
// Declare a nested associative array $lab_results with at least 3 students, each having: name, cat_total, exam
$lab_results = [
    [
        "name" => "Alice Johnson",
        "cat_total" => 85,
        "exam" => 92
    ],
    [
        "name" => "Bob Smith",
        "cat_total" => 78,
        "exam" => 88
    ],
    [
        "name" => "Charlie Brown",
        "cat_total" => 90,
        "exam" => 95
    ]
];

// Traverse with nested foreach and print a formatted result for each student
foreach ($lab_results as $student) {
    echo "<p><strong>{$student['name']}</strong><br>";
    echo "CAT Total: {$student['cat_total']}<br>";
    echo "Exam: {$student['exam']}</p>";
}
?>