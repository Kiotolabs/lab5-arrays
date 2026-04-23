<?php

/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 4: Engineering Analysis Using Arrays & Loops [6 marks]
 *
 * IMPORTANT: Pseudocode AND flowchart required in PDF report
 * before writing code.
 *
 * @author     David Kimutai
 * @student    ENE212-0062/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23/04/2026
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


$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0;

// Initialize variables
$total = 0;
$count = 0;

// Initialize max/min with the first element of the array
$max = $sensor_readings[0];
$max_sensor = $sensor_labels[0];

$min = $sensor_readings[0];
$min_sensor = $sensor_labels[0];

// ── STEP 1: Process statistics using a single loop ──────────
foreach ($sensor_readings as $index => $reading) {
    // 1. Accumulate Total
    $total += $reading;

    // 2. Track Count for Mean
    $count++;

    // 3. Find Maximum
    if ($reading > $max) {
        $max = $reading;
        $max_sensor = $sensor_labels[$index];
    }

    // 4. Find Minimum
    if ($reading < $min) {
        $min = $reading;
        $min_sensor = $sensor_labels[$index];
    }
}

// Compute Mean
$mean = $total / $count;

// ── OUTPUT RESULTS ───────────────────────────────────────────
echo "--- Sensor Statistics ---\n";
echo "Total Sum:     " . $total . " tonnes\n";
echo "Mean Reading:  " . number_format($mean, 2) . " tonnes\n";
echo "Highest Load:  " . $max . " tonnes (Sensor: " . $max_sensor . ")\n";
echo "Lowest Load:   " . $min . " tonnes (Sensor: " . $min_sensor . ")\n";




// ── STEP 2: Above-average count ──────────────────────────────
// Count how many sensors recorded ABOVE the mean.
// Store their labels in an $above_avg array.
// Print: "X of 8 sensors recorded above-average load"
// Print the list of those sensor labels.


$above_avg = [];

foreach ($sensor_readings as $index => $reading) {
    if ($reading > $mean) {
        // Add the corresponding label to our results array
        $above_avg[] = $sensor_labels[$index];
    }
}

// Get the count of sensors found
$count_above = count($above_avg);
$total_sensors = count($sensor_readings);

// ── OUTPUT RESULTS ───────────────────────────────────────────
echo "--- Average Analysis ---\n";
echo "$count_above of $total_sensors sensors recorded above-average load.\n";

if ($count_above > 0) {
    echo "Sensors: " . implode(", ", $above_avg) . "\n";
}




// ── STEP 3: Safety threshold check ───────────────────────────
// Check each sensor against $max_safe_load (18.0 tonnes)
// If reading > $max_safe_load: flag as "UNSAFE"
// Otherwise: "SAFE"
// Print a formatted safety report table:
//   Sensor | Reading | Status
//   S1     | 12.4t   | SAFE
//   S4     | 19.8t   | UNSAFE  ← flag clearly



echo "--- SAFETY REPORT ---\n";
// Table Header
echo str_pad("Sensor", 8) . " | " . str_pad("Reading", 8) . " | Status\n";
echo str_repeat("-", 30) . "\n";

foreach ($sensor_readings as $index => $reading) {
    $label = $sensor_labels[$index];

    // Determine Safety Status
    if ($reading > $max_safe_load) {
        $status = "UNSAFE  <-- ALERT";
    } else {
        $status = "SAFE";
    }

    // Print formatted row
    // str_pad ensures the columns stay aligned regardless of label/number length
    echo str_pad($label, 8) . " | " . str_pad($reading . "t", 8) . " | " . $status . "\n";
}

echo str_repeat("-", 30) . "\n";



// ── STEP 4: Sorted safety report ─────────────────────────────
// Sort the sensor readings in DESCENDING order using your
// bubble sort from Task 3 (copy the function here).
// Print the sorted readings alongside their original sensor labels.
// Note: you must track which label belongs to which reading
// as you sort — use a parallel array technique.


$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];

/**
 * Bubble Sort (Descending) for Parallel Arrays
 */
function parallelBubbleSort(&$readings, &$labels)
{
    $n = count($readings);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            // Check for DESCENDING order (left < right)
            if ($readings[$j] < $readings[$j + 1]) {

                // 1. Swap the readings
                $tempVal = $readings[$j];
                $readings[$j] = $readings[$j + 1];
                $readings[$j + 1] = $tempVal;

                // 2. IMPORTANT: Swap the labels at the same time
                $tempLabel = $labels[$j];
                $labels[$j] = $labels[$j + 1];
                $labels[$j + 1] = $tempLabel;
            }
        }
    }
}

// Execute the sort
parallelBubbleSort($sensor_readings, $sensor_labels);

// Print the sorted safety report
echo "--- SORTED SENSOR REPORT (DESCENDING) ---\n";
echo str_pad("Sensor", 8) . " | Reading\n";
echo str_repeat("-", 20) . "\n";

foreach ($sensor_readings as $index => $reading) {
    echo str_pad($sensor_labels[$index], 8) . " | " . $reading . "t\n";
}




// ── Required Test Data Sets — screenshot each ────────────────
// Set A (default above): expect S4 UNSAFE, mean ~13.28t
// Set B: [5.1, 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 5.8]
//        → all SAFE, mean 5.45t, above-avg = 4 sensors
// Set C: [20.1, 21.3, 19.9, 22.0, 18.5, 20.8, 19.2, 21.7]
//        → all UNSAFE (all exceed 18.0t)
