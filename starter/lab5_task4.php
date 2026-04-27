<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 4: Engineering Analysis Using Arrays & Loops [6 marks]
 *
 * @author     Declan Munene
 * @student    ENE212-0061/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       April 27, 2026
 */

// ── Scenario: Bridge Load Sensor Analysis ────────────────────
$sensor_readings = [20.1, 21.3, 19.9, 22.0, 18.5, 20.8, 19.2, 21.7];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0; 

// ── STEP 1: Basic statistics ─────────────────────────────────
$total = 0;
$count = count($sensor_readings);
$max = $sensor_readings[0];
$min = $sensor_readings[0];
$max_sensor = $sensor_labels[0];
$min_sensor = $sensor_labels[0];

for ($i = 0; $i < $count; $i++) {
    $current = $sensor_readings[$i];
    $total += $current;

    if ($current > $max) {
        $max = $current;
        $max_sensor = $sensor_labels[$i];
    }
    if ($current < $min) {
        $min = $current;
        $min_sensor = $sensor_labels[$i];
    }
}

$mean = $total / $count;

echo "--- STEP 1: Statistics ---\n";
echo "Total Load: " . $total . "t\n";
echo "Mean Load: " . number_format($mean, 2) . "t\n";
echo "Highest: " . $max . "t ($max_sensor)\n";
echo "Lowest: " . $min . "t ($min_sensor)\n\n";

// ── STEP 2: Above-average count ──────────────────────────────
$above_avg = [];
foreach ($sensor_readings as $index => $reading) {
    if ($reading > $mean) {
        $above_avg[] = $sensor_labels[$index];
    }
}

echo "--- STEP 2: Above-Average Count ---\n";
echo count($above_avg) . " of 8 sensors recorded above-average load.\n";
echo "Sensors: " . implode(", ", $above_avg) . "\n\n";

// ── STEP 3: Safety threshold check ───────────────────────────
echo "--- STEP 3: Safety Threshold Report ---\n";
echo str_pad("Sensor", 8) . " | " . str_pad("Reading", 8) . " | Status\n";
echo str_repeat("-", 30) . "\n";

for ($i = 0; $i < $count; $i++) {
    $status = ($sensor_readings[$i] > $max_safe_load) ? "UNSAFE" : "SAFE";
    echo str_pad($sensor_labels[$i], 8) . " | " . str_pad($sensor_readings[$i] . "t", 8) . " | $status\n";
}
echo "\n";

// ── STEP 4: Sorted safety report (Parallel Bubble Sort) ──────
// We implement descending bubble sort while swapping both arrays
for ($i = 0; $i < $count - 1; $i++) {
    for ($j = 0; $j < $count - $i - 1; $j++) {
        if ($sensor_readings[$j] < $sensor_readings[$j + 1]) {
            // Swap values in readings array
            $temp_val = $sensor_readings[$j];
            $sensor_readings[$j] = $sensor_readings[$j + 1];
            $sensor_readings[$j + 1] = $temp_val;

            // Swap values in labels array simultaneously
            $temp_lab = $sensor_labels[$j];
            $sensor_labels[$j] = $sensor_labels[$j + 1];
            $sensor_labels[$j + 1] = $temp_lab;
        }
    }
}

echo "--- STEP 4: Sorted Safety Report (Descending) ---\n";
echo str_pad("Sensor", 8) . " | " . str_pad("Reading", 10) . " | Status\n";
echo str_repeat("-", 32) . "\n";

for ($i = 0; $i < $count; $i++) {
    $status = ($sensor_readings[$i] > $max_safe_load) ? "UNSAFE" : "SAFE";
    echo str_pad($sensor_labels[$i], 8) . " | " . str_pad($sensor_readings[$i] . "t", 10) . " | $status\n";
}
?>