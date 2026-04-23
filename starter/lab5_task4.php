<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 4: Engineering Analysis Using Arrays & Loops [6 marks]
 *
 * IMPORTANT: Pseudocode AND flowchart required in PDF report
 * before writing code.
 *
 * @author     [Collins Muchiri]
 * @student    [ENE212-0059/2023]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [23/04/2026]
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
$mean = 0;
$total = 0;
$max = $sensor_readings[0];
$max_label = $sensor_labels[0];
$min = $sensor_readings[0];
$min_label = $sensor_labels[0];

for ($i = 0; $i < count($sensor_readings); $i++) {
    $total += $sensor_readings[$i];
    if ($sensor_readings[$i] > $max) {
        $max = $sensor_readings[$i];
        $max_label = $sensor_labels[$i];
    }
    if ($sensor_readings[$i] < $min) {
        $min = $sensor_readings[$i];
        $min_label = $sensor_labels[$i];
    }
}
$mean = round($total / count($sensor_readings), 2);


// ── STEP 2: Above-average count ──────────────────────────────
// Count how many sensors recorded ABOVE the mean.
// Store their labels in an $above_avg array.
// Print: "X of 8 sensors recorded above-average load"
// Print the list of those sensor labels.

// TODO: Step 2 — your code here

$above_avg = [];
foreach ($sensor_readings as $index => $val) {
    if ($val > $mean) {
        $above_avg[] = $sensor_labels[$index];
    }
}
echo "Number of sensors recording above-average load: " . count($above_avg) . " of 8<br>";
echo "Sensors above average: " . implode(", ", $above_avg) . "<br>";

// ── STEP 3: Safety threshold check ───────────────────────────
// Check each sensor against $max_safe_load (18.0 tonnes)
// If reading > $max_safe_load: flag as "UNSAFE"
// Otherwise: "SAFE"
// Print a formatted safety report table:
//   Sensor | Reading | Status
//   S1     | 12.4t   | SAFE
//   S4     | 19.8t   | UNSAFE  ← flag clearly

// TODO: Step 3 — your code here
echo "<pre>";
echo "--- BRIDGE SAFETY REPORT ---<br>";
echo str_pad("Sensor", 8) . " | " . str_pad("Reading", 10) . " | Status<br>";
echo "------------------------------------<br>";
foreach ($sensor_readings as $index => $reading) {
    $status = ($reading > $max_safe_load) ? "UNSAFE" : "SAFE";
    echo str_pad($sensor_labels[$index], 8) . " | " . str_pad($reading . "t", 10) . " | $status<br>";
}
echo "</pre>";

// ── STEP 4: Sorted safety report ─────────────────────────────
// Sort the sensor readings in DESCENDING order using your
// bubble sort from Task 3 (copy the function here).
// Print the sorted readings alongside their original sensor labels.
// Note: you must track which label belongs to which reading
// as you sort — use a parallel array technique.

// TODO: Step 4 — your code here
$n = count($sensor_readings);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($sensor_readings[$j] < $sensor_readings[$j+1]) {
            $temp_r = $sensor_readings[$j];
            $sensor_readings[$j] = $sensor_readings[$j+1];
            $sensor_readings[$j+1] = $temp_r;
            
            $temp_l = $sensor_labels[$j];
            $sensor_labels[$j] = $sensor_labels[$j+1];
            $sensor_labels[$j+1] = $temp_l;
        }
    }
}
// FINAL SUMMARY OUTPUT
echo "<br>--- SUMMARY STATISTICS ---<br>";
echo "Total Load:    " . number_format($total, 2) . "t<br>";
echo "Mean Load:     " . number_format($mean, 2) . "t<br>";
echo "Highest Load:  " . $max . " (" . $max_label . ")<br>";
echo "Lowest Load:   " . $min . " (" . $min_label . ")<br>";
echo count($above_avg) . " of " . count($sensor_readings) . " sensors recorded above-average load.<br>";

echo "<br>--- SORTED LOADINGS (Highest First) ---<br>";
foreach ($sensor_readings as $i => $r) {
    echo $sensor_labels[$i] . ": " . $r . "t<br>";
}
echo "</pre>";
?>


// ── Required Test Data Sets — screenshot each ────────────────
// Set A (default above): expect S4 UNSAFE, mean ~13.28t
// Set B: [5.1, 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 5.8]
//        → all SAFE, mean 5.45t, above-avg = 4 sensors
// Set C: [20.1, 21.3, 19.9, 22.0, 18.5, 20.8, 19.2, 21.7]
//        → all UNSAFE (all exceed 18.0t)
