<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 1: Array Declaration, Initialisation & Traversal [6 marks]
 *
 * @author     [Joshua Mativo Maluki]
 * @student    [ENE212-0071/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [23/04/2026]
 */

echo "<h2>Task 1 — Array Declaration, Traversal & Modification</h2>";
echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE A — Indexed Array: Sensor Readings
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise A — Indexed Array: Sensor Readings</h3>";

$temperatures = [36.5, 37.1, 38.4, 36.9, 39.2, 37.8];

// 1. Print array with print_r()
echo "<strong>1. print_r() output:</strong><pre>";
print_r($temperatures);
echo "</pre>";

// 2. Access 3rd (index 2) and 5th (index 4) elements
echo "<strong>2. Direct access:</strong><br>";
echo "3rd element (index 2): " . $temperatures[2] . "°C<br>";
echo "5th element (index 4): " . $temperatures[4] . "°C<br><br>";

// 3. Traverse with for loop
echo "<strong>3. for loop traversal:</strong><br>";
for ($i = 0; $i < count($temperatures); $i++) {
    echo "Reading [$i]: " . $temperatures[$i] . "°C<br>";
}
echo "<br>";

// 4. Traverse with foreach — same format
echo "<strong>4. foreach traversal:</strong><br>";
foreach ($temperatures as $index => $value) {
    echo "Reading [$index]: {$value}°C<br>";
}

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE B — Associative Array: Student Record
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise B — Associative Array: Student Record</h3>";

$student = [
    "name"       => "[Your Full Name]",
    "reg_number" => "[Your Reg Number]",
    "course"     => "BSc. Electrical & Computer Engineering",
    "year"       => 3,
    "gpa"        => 3.6,
];

// 1. Print with print_r()
echo "<strong>1. print_r() output:</strong><pre>";
print_r($student);
echo "</pre>";

// 2. Access name and gpa individually
echo "<strong>2. Direct access:</strong><br>";
echo "Name: " . $student["name"] . "<br>";
echo "GPA:  " . $student["gpa"] . "<br><br>";

// 3. Traverse with foreach key => value
echo "<strong>3. foreach key => value traversal:</strong><br>";
foreach ($student as $key => $value) {
    echo "$key: $value<br>";
}

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE C — Array Modification
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise C — Array Modification</h3>";

$fruits = ["mango", "banana", "avocado"];
echo "Initial count: " . count($fruits) . "<br>";
echo "Initial array: " . implode(", ", $fruits) . "<br><br>";

// 1. Add "pawpaw" using array_push()
array_push($fruits, "pawpaw");
echo "<strong>After array_push('pawpaw'):</strong><br>";
echo "Count: " . count($fruits) . " | Array: " . implode(", ", $fruits) . "<br><br>";

// 2. Add "guava" using [] syntax
$fruits[] = "guava";
echo "<strong>After \$fruits[] = 'guava':</strong><br>";
echo "Count: " . count($fruits) . " | Array: " . implode(", ", $fruits) . "<br><br>";

// 3. Remove last element with array_pop()
$removed = array_pop($fruits);
echo "<strong>After array_pop() — removed: '$removed':</strong><br>";
echo "Count: " . count($fruits) . " | Array: " . implode(", ", $fruits) . "<br><br>";

// 4. Remove "banana" with unset()
// First find its key, then unset
foreach ($fruits as $key => $fruit) {
    if ($fruit === "banana") {
        unset($fruits[$key]);
        break;
    }
}
echo "<strong>After unset('banana'):</strong><br>";
echo "Count: " . count($fruits) . " | Array: " . implode(", ", $fruits) . "<br>";

echo "<hr>";

// ══════════════════════════════════════════════════════════════
// EXERCISE D — Nested Array
// ══════════════════════════════════════════════════════════════
echo "<h3>Exercise D — Nested Associative Array: Lab Results</h3>";

$lab_results = [
    ["name" => "Alice Mwangi",  "cat_total" => 28, "exam" => 52],
    ["name" => "Brian Otieno",  "cat_total" => 22, "exam" => 44],
    ["name" => "Carol Njeri",   "cat_total" => 35, "exam" => 58],
    ["name" => "David Kamau",   "cat_total" => 18, "exam" => 36],
];

echo "<strong>Formatted Lab Results:</strong><br>";
echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse;'>";
echo "<tr style='background:#1F3864;color:#fff;'>";
echo "<th>Name</th><th>CAT Total</th><th>Exam</th><th>Grand Total</th>";
echo "</tr>";

foreach ($lab_results as $student) {
    $total = $student["cat_total"] + $student["exam"];
    echo "<tr>";
    echo "<td>" . $student["name"] . "</td>";
    echo "<td>" . $student["cat_total"] . "</td>";
    echo "<td>" . $student["exam"] . "</td>";
    echo "<td><strong>$total</strong></td>";
    echo "</tr>";
}
echo "</table>";

echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
echo"<br>";
