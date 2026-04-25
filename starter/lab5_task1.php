<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     KIRAGU EPHY NJOKA
 * @student    ENE212-0061/2022
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       25-04-2026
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
<?php
// A1: Declare indexed array
$temperatures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];

// A2: Print with print_r()
echo "A2: print_r(\$temperatures)\n";
print_r($temperatures);
echo "\n";

// A3: Access 3rd (index 2) and 5th (index 4) elements
echo "A3: 3rd element = " . $temperatures[2] . "°C\n";
echo "    5th element = " . $temperatures[4] . "°C\n\n";

// A4: Traverse with for loop
echo "A4: Traversal with for loop:\n";
for ($i = 0; $i < count($temperatures); $i++) {
    echo "Reading [$i]: " . $temperatures[$i] . "°C\n";
}
echo "\n";

// A5: Traverse with foreach loop
echo "A5: Traversal with foreach loop:\n";
foreach ($temperatures as $index => $temp) {
    echo "Reading [$index]: $temp°C\n";
}
?>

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
<?php
// B1: Declare associative array with your own details
$student = [
    "name"        => "John Otieno",          // replace with your name
    "reg_number"  => "SCT221-0456/2022",    // replace with your registration number
    "course"      => "Computer Science",
    "year"        => 2,
    "gpa"         => 3.78
];

// B2: Print with print_r()
echo "B2: print_r(\$student)\n";
print_r($student);
echo "\n";

// B3: Traverse with foreach and print each key-value pair
echo "B3: Traversal with foreach:\n";
foreach ($student as $key => $value) {
    echo "$key: $value\n";
}
?>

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
<?php
// C1: Start with initial array
$fruits = ["mango", "banana", "avocado"];

// Helper function to print count and array
function show($arr, $label) {
    echo "$label => count = " . count($arr) . " -> ";
    print_r($arr);
}

echo "C1: Initial array:\n";
show($fruits, "start");
echo "\n";

// C2: Add "pawpaw" using array_push()
array_push($fruits, "pawpaw");
show($fruits, "after array_push(pawpaw)");
echo "\n";

// C3: Add "guava" using [] syntax
$fruits[] = "guava";
show($fruits, "after [] syntax (guava)");
echo "\n";

// C4: Remove last element with array_pop()
$removed = array_pop($fruits);
show($fruits, "after array_pop() (removed: $removed)");
echo "\n";

// C5: Remove "banana" with unset()
unset($fruits[1]);          // removes element at index 1 (banana)
// Reindex if desired (optional, but keeps keys sequential)
$fruits = array_values($fruits);
show($fruits, "after unset(banana) and reindex");
?>

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Nested Array
// ══════════════════════════════════════════════════════════════
// Declare a nested associative array $lab_results with
// at least 3 students, each having: name, cat_total, exam
// Traverse with nested foreach and print a formatted
// result for each student showing name and total marks.

// TODO: Exercise D — your code here
<?php
// Declare nested associative array with at least 3 students
$lab_results = [
    [
        "name"      => "Alice Wanjiku",
        "cat_total" => 18,
        "exam"      => 65
    ],
    [
        "name"      => "Brian Kipruto",
        "cat_total" => 20,
        "exam"      => 72
    ],
    [
        "name"      => "Cynthia Atieno",
        "cat_total" => 15,
        "exam"      => 58
    ]
];

// Traverse with nested foreach and print formatted result
echo "D: Student Lab Results\n";
echo "----------------------\n";
foreach ($lab_results as $student) {
    // Optionally compute total score
    $total = $student["cat_total"] + $student["exam"];
    echo "Name: " . $student["name"] . "\n";
    echo "  CAT total : " . $student["cat_total"] . "\n";
    echo "  Exam score: " . $student["exam"] . "\n";
    echo "  Total     : $total\n\n";
}
?>
