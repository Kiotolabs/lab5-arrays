<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 4: Engineering Analysis Using Arrays & Loops [6 marks]
 *
 * IMPORTANT: Pseudocode AND flowchart required in PDF report
 * before writing code.
 *
 * @author     Robin Wanyonyi
 * @student    ENE212-0208/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       24/04/2026
 */

// ── Scenario: Bridge Load Sensor Analysis ────────────────────
// A bridge has 8 load sensors recording weight in tonnes.
// Analyse the readings to support a structural safety report.

$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0; // tonnes — safety threshold

// ── STEP 1: Basic statistics ─────────────────────────────────
// Compute WITHOUT using array_sum(), max(), min() PHP functions
// Use loops only:
//   $mean   — average of all readings (2 decimal places)
//   $max    — highest reading + which sensor
//   $min    — lowest reading + which sensor
//   $total  — sum of all readings

// TODO: Step 1 — your code here


// ── STEP 2: Above-average count ──────────────────────────────
// Count how many sensors recorded ABOVE the mean.
// Store their labels in an $above_avg array.
// Print: "X of 8 sensors recorded above-average load"
// Print the list of those sensor labels.

// TODO: Step 2 — your code here


// ── STEP 3: Safety threshold check ───────────────────────────
// Check each sensor against $max_safe_load (18.0 tonnes)
// If reading > $max_safe_load: flag as "UNSAFE"
// Otherwise: "SAFE"
// Print a formatted safety report table:
//   Sensor | Reading | Status
//   S1     | 12.4t   | SAFE
//   S4     | 19.8t   | UNSAFE  ← flag clearly

// TODO: Step 3 — your code here


// ── STEP 4: Sorted safety report ─────────────────────────────
// Sort the sensor readings in DESCENDING order using your
// bubble sort from Task 3 (copy the function here).
// Print the sorted readings alongside their original sensor labels.
// Note: you must track which label belongs to which reading
// as you sort — use a parallel array technique.

// TODO: Step 4 — your code here


// ── Required Test Data Sets — screenshot each ────────────────
// Set A (default above): expect S4 UNSAFE, mean ~13.28t
// Set B: [5.1, 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 5.8]
//        → all SAFE, mean 5.45t, above-avg = 4 sensors
// Set C: [20.1, 21.3, 19.9, 22.0, 18.5, 20.8, 19.2, 21.7]
//        → all UNSAFE (all exceed 18.0t)

// Required Test Data Sets
$test_sets = [
	"A" => [
		"readings" => [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3],
		"labels" => ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"],
		"expected" => "S4 UNSAFE, mean ≈13.28t"
	],
	"B" => [
		"readings" => [5.1, 5.3, 5.5, 5.8],
		"labels" => ["S1", "S2", "S3", "S4"],
		"expected" => "All SAFE, mean 5.45t, 4 above-avg"
	],
	"C" => [
		"readings" => [20.1, 21.3, 19.9, 22.0, 18.5, 20.8, 19.2, 21.7],
		"labels" => ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"],
		"expected" => "All UNSAFE"
	]
];

echo "<table border='1' style='width: 100%; border-collapse: collapse;'>";
echo "<tr style='background-color: #333; color: white;'><th>Set</th><th>Readings</th><th>Expected</th></tr>";

foreach ($test_sets as $set_name => $set_data) {
	echo "<tr>";
	echo "<td><strong>" . $set_name . "</strong></td>";
	echo "<td>" . implode(", ", $set_data["readings"]) . "</td>";
	echo "<td>" . $set_data["expected"] . "</td>";
	echo "</tr>";
}
echo "</table>";

echo "<hr><br>";

$max_safe_load = 18.0;

foreach ($test_sets as $set_name => $set_data) {
	$sensor_readings = $set_data["readings"];
	$sensor_labels = $set_data["labels"];

	echo "SET $set_name<br>";
	echo "Readings: " . implode(", ", $sensor_readings) . "<br>";

	echo "<br>STEP 1<br>";
	// Compute $mean, $max (+ which sensor), $min (+ which sensor), $total
	$sum = array_sum($sensor_readings);
	$mean = $sum / count($sensor_readings);
	$max = max($sensor_readings);
	$max_sensor = array_search($max, $sensor_readings);
	$min = min($sensor_readings);
	$min_sensor = array_search($min, $sensor_readings);
	$total = $sum;

	echo "Mean: " . round($mean, 2) . "<br>";
	echo "Max: " . $max . " (" . $sensor_labels[$max_sensor] . ")<br>";
	echo "Min: " . $min . " (" . $sensor_labels[$min_sensor] . ")<br>";
	echo "Total: " . $total . "<br>";

	echo "<br>STEP 2<br>";
	$above_avg = [];
	foreach ($sensor_readings as $index => $reading) {
		if ($reading > $mean) {
			$above_avg[] = $sensor_labels[$index];
		}
	}
	echo count($above_avg) . " of " . count($sensor_readings) . " sensors recorded above-average load<br>";

	echo "<br>STEP 3<br>";
	// Check each sensor against 18.0 — flag as SAFE or UNSAFE
	// Print a formatted table: Sensor | Reading | Status
	echo "<table border='1'>";
	echo "<tr><th>Sensor</th><th>Reading</th><th>Status</th></tr>";
	$unsafe_count = 0;
	foreach ($sensor_readings as $index => $reading) {
		$status = ($reading <= $max_safe_load) ? "SAFE" : "UNSAFE";
		if ($status === "UNSAFE") {
			$unsafe_count++;
		}
		echo "<tr><td>" . $sensor_labels[$index] . "</td><td>" . $reading . "</td><td>" . $status . "</td></tr>";
	}
	echo "</table>";
	echo $unsafe_count . " UNSAFE<br>";

	echo "<br>STEP 4<br>";
	// Sort readings descending using your bubble sort from Task 3
	// Track sensor labels alongside readings using a parallel array
	$readings = $sensor_readings;
	$labels = $sensor_labels;
	$n = count($readings);

	for ($i = 0; $i < $n - 1; $i++) {
		for ($j = 0; $j < $n - 1 - $i; $j++) {
			if ($readings[$j] < $readings[$j + 1]) {
				$temp = $readings[$j];
				$readings[$j] = $readings[$j + 1];
				$readings[$j + 1] = $temp;

				$temp_label = $labels[$j];
				$labels[$j] = $labels[$j + 1];
				$labels[$j + 1] = $temp_label;
			}
		}
	}

	echo "Sorted readings (descending): " . implode(", ", $readings) . "<br>";
	echo "Corresponding sensor labels: " . implode(", ", $labels) . "<br>";

	echo "<hr><br>";
}