<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     Declan Munene
 * @student    ENE212-0061/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       April 27, 2026
 */

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Indexed Array: Sensor Readings
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE A ---\n";

$temperatures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];

// 1. Print using print_r()
print_r($temperatures);

// 2. Access 3rd (index 2) and 5th (index 4) elements
echo "3rd element: " . $temperatures[2] . "°C\n";
echo "5th element: " . $temperatures[4] . "°C\n\n";

// 3. Traverse with for loop
echo "For Loop Traversal:\n";
for ($i = 0; $i < count($temperatures); $i++) {
    echo "Reading [$i]: " . $temperatures[$i] . "°C\n";
}

// 4. Traverse with foreach
echo "\nForeach Traversal:\n";
foreach ($temperatures as $index => $value) {
    echo "Reading [$index]: " . $value . "°C\n";
}
echo "\n";

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Associative Array: Student Record
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE B ---\n";

$student = [
    "name"       => "Alex Kariuki",
    "reg_number" => "SCT212-0542/2024",
    "course"     => "BSc. Computer Science",
    "year"       => 2,
    "gpa"        => 3.8
];

// 1. Print full array
print_r($student);

// 2. Access individually
echo "Name: " . $student['name'] . "\n";
echo "GPA: " . $student['gpa'] . "\n\n";

// 3. Traverse with foreach
foreach ($student as $key => $value) {
    echo "$key: $value\n";
}
echo "\n";

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Array Modification
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE C ---\n";

$fruits = ["mango", "banana", "avocado"];
echo "Initial count: " . count($fruits) . "\n";

// 1. Add "pawpaw" with array_push()
array_push($fruits, "pawpaw");
echo "After array_push (count " . count($fruits) . "):\n";
print_r($fruits);

// 2. Add "guava" with [] syntax
$fruits[] = "guava";
echo "After [] syntax (count " . count($fruits) . "):\n";
print_r($fruits);

// 4. Remove last element with array_pop()
array_pop($fruits);
echo "After array_pop (count " . count($fruits) . "):\n";
print_r($fruits);

// 5. Remove "banana" with unset()
unset($fruits[1]);
echo "After unset banana (count " . count($fruits) . "):\n";
print_r($fruits);
echo "\n";

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Nested Array
// ══════════════════════════════════════════════════════════════
echo "--- EXERCISE D ---\n";

$lab_results = [
    ["name" => "Alice Wanjiku", "cat_total" => 25, "exam" => 60],
    ["name" => "Brian Otieno",  "cat_total" => 22, "exam" => 55],
    ["name" => "Catherine Mutua", "cat_total" => 28, "exam" => 65]
];

foreach ($lab_results as $student_record) {
    $total_marks = 0;
    $current_name = "";
    
    foreach ($student_record as $key => $value) {
        if ($key == "name") {
            $current_name = $value;
        } else {
            $total_marks += $value;
        }
    }
    echo "Student: $current_name | Total Marks: $total_marks\n";
}
?>