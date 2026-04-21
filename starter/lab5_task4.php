<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 4: Engineering Analysis Using Arrays & Loops [6 marks]
 *
 * IMPORTANT: Pseudocode AND flowchart required in PDF report
 * before writing code.
 *
 * @author     [Your Full Name]
 * @student    [Your Reg Number, e.g. SCT212-XXXX/2024]
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       [Date completed]
 */

// ── Scenario: Bridge Load Sensor Analysis ────────────────────
// A bridge has 8 load sensors recording weight in tonnes.
// Analyse the readings to support a structural safety report.

$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0; // tonnes — safety threshold
?>

// ── STEP 1: Basic statistics ─────────────────────────────────
// Compute WITHOUT using array_sum(), max(), min() PHP functions
// Use loops only:
//   $mean   — average of all readings (2 decimal places)
//   $max    — highest reading + which sensor
//   $min    — lowest reading + which sensor
//   $total  — sum of all readings

// TODO: Step 1 — your code here
<?php
// Dataset
$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load = 18.0;

// STEP 1: Basic Statistics (Manual Loops)
$total = 0;
$max = $sensor_readings[0];
$max_sensor = $sensor_labels[0];
$min = $sensor_readings[0];
$min_sensor = $sensor_labels[0];

foreach ($sensor_readings as $index => $val) {
    $total += $val;
    if ($val > $max) {
        $max = $val;
        $max_sensor = $sensor_labels[$index];
    }
    if ($val < $min) {
        $min = $val;
        $min_sensor = $sensor_labels[$index];
    }
}
$mean = $total / count($sensor_readings);

echo "<h2>Bridge Safety Analysis</h2>";
echo "Total Load: $total t | Mean Load: " . number_format($mean, 2) . " t<br>";
echo "Max Reading: $max t ($max_sensor) | Min Reading: $min t ($min_sensor)<br><hr>";
?>

// ── STEP 2: Above-average count ──────────────────────────────
// Count how many sensors recorded ABOVE the mean.
// Store their labels in an $above_avg array.
// Print: "X of 8 sensors recorded above-average load"
// Print the list of those sensor labels.

// TODO: Step 2 — your code here
<?php
// STEP 2: Above-average count
$above_avg = [];
foreach ($sensor_readings as $index => $val) {
    if ($val > $mean) {
        $above_avg[] = $sensor_labels[$index];
    }
}
echo count($above_avg) . " of " . count($sensor_readings) . " sensors recorded above-average load.<br><br>";
?>

// ── STEP 3: Safety threshold check ───────────────────────────
// Check each sensor against $max_safe_load (18.0 tonnes)
// If reading > $max_safe_load: flag as "UNSAFE"
// Otherwise: "SAFE"
// Print a formatted safety report table:
//   Sensor | Reading | Status
//   S1     | 12.4t   | SAFE
//   S4     | 19.8t   | UNSAFE  ← flag clearly

// TODO: Step 3 — your code here
<?php
// STEP 3: Safety Threshold Table
echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>
        <tr><th>Sensor</th><th>Reading</th><th>Status</th></tr>";

foreach ($sensor_readings as $index => $val) {
    $status = ($val > $max_safe_load) ? "<span style='color:red;'>UNSAFE</span>" : "SAFE";
    echo "<tr><td>{$sensor_labels[$index]}</td><td>$val t</td><td>$status</td></tr>";
}
echo "</table><hr>";
?>

// ── STEP 4: Sorted safety report ─────────────────────────────
// Sort the sensor readings in DESCENDING order using your
// bubble sort from Task 3 (copy the function here).
// Print the sorted readings alongside their original sensor labels.
// Note: you must track which label belongs to which reading
// as you sort — use a parallel array technique.

// TODO: Step 4 — your code here
<?php
// STEP 4: Sorted Safety Report (Parallel Bubble Sort - Descending)
$n = count($sensor_readings);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        // Sort descending (<)
        if ($sensor_readings[$j] < $sensor_readings[$j + 1]) {
            // Swap Readings
            $temp_r = $sensor_readings[$j];
            $sensor_readings[$j] = $sensor_readings[$j + 1];
            $sensor_readings[$j + 1] = $temp_r;
            
            // IMPORTANT: Swap Labels parallel to the readings
            $temp_l = $sensor_labels[$j];
            $sensor_labels[$j] = $sensor_labels[$j + 1];
            $sensor_labels[$j + 1] = $temp_l;
        }
    }
}

echo "<h3>Sorted Load Report (Highest to Lowest)</h3>";
echo "<ul>";
foreach ($sensor_readings as $index => $val) {
    echo "<li>{$sensor_labels[$index]}: $val tonnes</li>";
}
echo "</ul>";
?>

// ── Required Test Data Sets — screenshot each ────────────────
// Set A (default above): expect S4 UNSAFE, mean ~13.28t
// Set B: [5.1, 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 5.8]
//        → all SAFE, mean 5.45t, above-avg = 4 sensors
// Set C: [20.1, 21.3, 19.9, 22.0, 18.5, 20.8, 19.2, 21.7]
//        → all UNSAFE (all exceed 18.0t)




