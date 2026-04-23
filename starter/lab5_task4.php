<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 4: Engineering Analysis Using Arrays & Loops [6 marks]
 *
 * IMPORTANT: Pseudocode AND flowchart required in PDF report
 * before writing code.
 *
 * @author     Kelvin Mwenda Mutwiri
 * @student    ENE212-0067/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23 April 2026
 */

// ── Scenario: Bridge Load Sensor Analysis ────────────────────
$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0; // tonnes — safety threshold


// ── STEP 1: Basic statistics ─────────────────────────────────
echo "--- STEP 1: Basic Statistics ---\n";

$total = 0;
// Initialize max and min with the first element's values
$max_reading = $sensor_readings[0];
$max_sensor  = $sensor_labels[0];
$min_reading = $sensor_readings[0];
$min_sensor  = $sensor_labels[0];

$n = count($sensor_readings);

for ($i = 0; $i < $n; $i++) {
    $current_reading = $sensor_readings[$i];
    $current_label = $sensor_labels[$i];

    // 1. Sum total
    $total += $current_reading;

    // 2. Check for new maximum
    if ($current_reading > $max_reading) {
        $max_reading = $current_reading;
        $max_sensor = $current_label;
    }

    // 3. Check for new minimum
    if ($current_reading < $min_reading) {
        $min_reading = $current_reading;
        $min_sensor = $current_label;
    }
}

$mean = $total / $n;

echo "Total Load: " . $total . "t\n";
echo "Mean Load: " . number_format($mean, 2) . "t\n";
echo "Highest Reading: " . $max_reading . "t (Recorded by " . $max_sensor . ")\n";
echo "Lowest Reading: " . $min_reading . "t (Recorded by " . $min_sensor . ")\n\n";


// ── STEP 2: Above-average count ──────────────────────────────
echo "--- STEP 2: Above-Average Count ---\n";

$above_avg = [];

for ($i = 0; $i < $n; $i++) {
    if ($sensor_readings[$i] > $mean) {
        $above_avg[] = $sensor_labels[$i]; // Same as array_push
    }
}

$above_avg_count = count($above_avg);
echo "$above_avg_count of $n sensors recorded above-average load.\n";
echo "Sensors: " . implode(", ", $above_avg) . "\n\n";


// ── STEP 3: Safety threshold check ───────────────────────────
echo "--- STEP 3: Safety Threshold Check ---\n";
echo str_pad("Sensor", 8) . " | " . str_pad("Reading", 8) . " | Status\n";
echo str_repeat("-", 30) . "\n";

for ($i = 0; $i < $n; $i++) {
    $status = ($sensor_readings[$i] > $max_safe_load) ? "UNSAFE" : "SAFE";
    
    // Formatting the output into clean columns
    $sensor_col = str_pad($sensor_labels[$i], 8);
    $reading_col = str_pad($sensor_readings[$i] . "t", 8);
    
    echo "$sensor_col | $reading_col | $status\n";
}
echo "\n";


// ── STEP 4: Sorted safety report ─────────────────────────────
echo "--- STEP 4: Sorted Safety Report (Descending) ---\n";

// Copy arrays so we don't mess up the originals if we needed them later
$sorted_readings = $sensor_readings;
$sorted_labels   = $sensor_labels;

// Bubble Sort (Descending) with Parallel Arrays
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - 1 - $i; $j++) {
        // Change > to < for descending order
        if ($sorted_readings[$j] < $sorted_readings[$j + 1]) {
            // 1. Swap readings
            $temp_reading = $sorted_readings[$j];
            $sorted_readings[$j] = $sorted_readings[$j + 1];
            $sorted_readings[$j + 1] = $temp_reading;
            
            // 2. Swap labels at the exact same indices to keep them in sync
            $temp_label = $sorted_labels[$j];
            $sorted_labels[$j] = $sorted_labels[$j + 1];
            $sorted_labels[$j + 1] = $temp_label;
        }
    }
}

// Print the sorted parallel arrays
echo str_pad("Sensor", 8) . " | Reading\n";
echo str_repeat("-", 19) . "\n";
for ($i = 0; $i < $n; $i++) {
    $sensor_col = str_pad($sorted_labels[$i], 8);
    $reading_col = $sorted_readings[$i] . "t";
    echo "$sensor_col | $reading_col\n";
}

?>