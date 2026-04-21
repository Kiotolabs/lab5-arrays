<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     [Kevin Mutua]
 * @student    [ENE212-0078/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [21st April 2026]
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
?>

// TODO: Exercise A — your code here
<?php
// Lab 5 Task 1: Indexed Array of Temperatures
// 1. Declare the indexed array

$temperatures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];

// 2. Print with print_r()
echo "--- print_r output ---<br>";
print_r($temperatures);
echo "<br><br>";

// 3. Access 3rd and 5th elements by index
// Indexing starts at 0, so 3rd element is [2] and 5th is [4]
echo "3rd element: " . $temperatures[2] . "<br>";
echo "5th element: " . $temperatures[4] . "<br><br>";

// 4. Traverse with for loop
echo "--- Traversal with for loop ---<br>";
for ($i = 0; $i < count($temperatures); $i++) {
    echo "Reading [$i]: " . $temperatures[$i] . "°C<br>";
}
echo "<br>";

// 5. Traverse with foreach loop
echo "--- Traversal with foreach loop ---<br>";
foreach ($temperatures as $index => $value) {
    echo "Reading [$index]: " . $value . "°C<br>";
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
// 1. Declare the associative array with your own details
$student = [
    "name"       => "Kevin Mutua",
    "reg_number" => "ENE212-0078/2023",
    "course"     => "Computer Engineering",
    "year"       => 3.2,
    "gpa"        => 3.8
];

// 2. Print with print_r()
echo "--- Student Record (print_r) ---<br>";
echo "<pre>"; // Using <pre> makes print_r output much easier to read in a browser
print_r($student);
echo "</pre><br>";

// 3. Traverse with foreach ($student as $key => $value)
echo "--- Detailed Student Profile ---<br>";
foreach ($student as $key => $value) {
    // ucwords() and str_replace() are just for making the keys look pretty (e.g., "Reg Number")
    $label = ucwords(str_replace("_", " ", $key));
    echo "<strong>$label:</strong> $value <br>";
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
// Initial array
$fruits = ["mango", "banana", "heart_avocado"];

echo "Initial count: " . count($fruits) . "<br>";
print_r($fruits);
echo "<hr>";

// 1. Add "pawpaw" using array_push()
array_push($fruits, "pawpaw");
echo "After array_push, count: " . count($fruits) . "<br>";
print_r($fruits);
echo "<hr>";

// 2. Add "guava" using [] syntax
// This is often preferred as it's slightly faster for adding a single element
$fruits[] = "guava";
echo "After [] syntax, count: " . count($fruits) . "<br>";
print_r($fruits);
echo "<hr>";

// 3. Remove last element with array_pop()
$removed = array_pop($fruits); 
echo "Removed: $removed. New count: " . count($fruits) . "<br>";
print_r($fruits);
echo "<hr>";

// 4. Remove "banana" with unset()
// banana is at index [1]
unset($fruits[1]);
echo "After unset(banana), count: " . count($fruits) . "<br>";
print_r($fruits);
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
// 1. Declare the nested associative array
$lab_results = [
    [
        "name" => "Alice Johnson",
        "cat_total" => 25,
        "exam" => 55
    ],
    [
        "name" => "Bob Smith",
        "cat_total" => 18,
        "exam" => 42
    ],
    [
        "name" => "Charlie Davis",
        "cat_total" => 28,
        "exam" => 60
    ]
];

// 2. Traverse with nested foreach
echo "<h2>Lab Results Summary</h2>";

foreach ($lab_results as $index => $student) {
    // Current student number (index + 1)
    echo "<strong>Student #" . ($index + 1) . " Details:</strong><br>";
    
    // Inner loop to print name, cat_total, and exam
    foreach ($student as $key => $value) {
        $label = ucwords(str_replace("_", " ", $key));
        echo "$label: $value <br>";
    }
    
    // Optional: Calculate and display total mark
    $total = $student['cat_total'] + $student['exam'];
    echo "<strong>Final Grade: $total</strong><br>";
    echo "---------------------------<br>";
}
?>