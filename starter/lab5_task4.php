<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 4: Engineering Analysis Using Arrays & Loops [6 marks]
 *
 * IMPORTANT: Pseudocode AND flowchart required in PDF report
 * before writing code.
 *
 * @author     Kimari Nevis Muchiri
 * @student    ENE212-0081/2022
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       24/04/2026
 */

// ── Scenario: Bridge Load Sensor Analysis ────────────────────
// A bridge has 8 load sensors recording weight in tonnes.
// Analyse the readings to support a structural safety report.

$sensor_readings = [20.1, 21.3, 19.9, 22.0, 18.5, 20.8, 19.2, 21.7];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0; // tonnes — safety threshold

// ── STEP 1: Basic statistics ─────────────────────────────────
// Compute WITHOUT using array_sum(), max(), min() PHP functions
// Use loops only:
//   $mean   — average of all readings (2 decimal places)
//   $max    — highest reading + which sensor
//   $min    — lowest reading + which sensor
//   $total  — sum of all readings

$n = 8; // Hardcoded length for "lazy" efficiency

$total = 0;
$max_val = $sensor_readings[0];
$min_val = $sensor_readings[0];
$max_sensor = $sensor_labels[0];
$min_sensor = $sensor_labels[0];

echo "<h2>A: Basic statistics</h2>";
echo "<hr>";

for ($i = 0; $i < $n; $i++) {
    $total += $sensor_readings[$i];
    if ($sensor_readings[$i] > $max_val){
         $max_val = $sensor_readings[$i]; $max_sensor = $sensor_labels[$i];
        }
    if ($sensor_readings[$i] < $min_val){
         $min_val = $sensor_readings[$i]; $min_sensor = $sensor_labels[$i];
         }
}

$mean = $total / $n;
echo "Total: $total | Mean: $mean | Max: $max_val ($max_sensor) | Min: $min_val ($min_sensor)<br><br>";


$above_avg_labels = [];
$count = 0;
echo "Sensor | Reading | Status<br>-------------------------<br>";
for ($i = 0; $i < $n; $i++) {
    if ($sensor_readings[$i] > $mean){
         $above_avg_labels[] = $sensor_labels[$i]; $count++;
        }
    $status = ($sensor_readings[$i] > $max_safe_load) ? "UNSAFE" : "SAFE";
    echo "$sensor_labels[$i] | $sensor_readings[$i] | $status<br>";
}
echo "<br>$count sensors above mean: " . implode(", ", $above_avg_labels) . "<br><hr>";


for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($sensor_readings[$j] < $sensor_readings[$j + 1]) {
            $temp_read = $sensor_readings[$j];
            $sensor_readings[$j] = $sensor_readings[$j + 1];
            $sensor_readings[$j + 1] = $temp_read;
            $temp_lab = $sensor_labels[$j];
            $sensor_labels[$j] = $sensor_labels[$j + 1];
            $sensor_labels[$j + 1] = $temp_lab;
        }
    }
}

echo "Sorted Safety Report:<br>";
for ($i = 0; $i < $n; $i++) echo "$sensor_labels[$i]: $sensor_readings[$i] tonnes<br>";



// ── STEP 2: Above-average count ──────────────────────────────
// Count how many sensors recorded ABOVE the mean.
// Store their labels in an $above_avg array.
// Print: "X of 8 sensors recorded above-average load"
// Print the list of those sensor labels.


echo "<hr>";
$total = 0;
for ($i = 0; $i < 8; $i++) {
    $total += $sensor_readings[$i];
}
$mean = $total / 8;

$above_avg = []; 
$count = 0;      

for ($i = 0; $i < 8; $i++) {
    
    if ($sensor_readings[$i] > $mean) {
        $above_avg[] = $sensor_labels[$i]; 
        $count++;                          
    }
}

echo "$count of 8 sensors recorded above-average load<br>";

echo "Labels: " . implode(", ", $above_avg);
echo "<br>";
echo "<hr>";



// ── STEP 3: Safety threshold check ───────────────────────────
// Check each sensor against $max_safe_load (18.0 tonnes)
// If reading > $max_safe_load: flag as "UNSAFE"
// Otherwise: "SAFE"
// Print a formatted safety report table:
//   Sensor | Reading | Status
//   S1     | 12.4t   | SAFE
//   S4     | 19.8t   | UNSAFE  ← flag clearly

echo "Sensor | Reading | Status<br>";
echo "--------------------------<br>";

for ($i = 0; $i < 8; $i++) {
    if ($sensor_readings[$i] > $max_safe_load) {
        $status = "UNSAFE <-------"; 
    } else {
        $status = "SAFE";
    }

    echo "$sensor_labels[$i] | {$sensor_readings[$i]}t | $status<br>";
}


// ── STEP 4: Sorted safety report ─────────────────────────────
// Sort the sensor readings in DESCENDING order using your
// bubble sort from Task 3 (copy the function here).
// Print the sorted readings alongside their original sensor labels.
// Note: you must track which label belongs to which reading
// as you sort — use a parallel array technique.

echo "<h2>Sorted Safety Report (Descending)</h2>";
echo "<hr>";

for ($i = 0; $i < 8 - 1; $i++) {
    for ($j = 0; $j < 8 - $i - 1; $j++) {
        
        if ($sensor_readings[$j] < $sensor_readings[$j + 1]) {
            
            $temp_read = $sensor_readings[$j];
            $sensor_readings[$j] = $sensor_readings[$j + 1];
            $sensor_readings[$j + 1] = $temp_read;

            $temp_label = $sensor_labels[$j];
            $sensor_labels[$j] = $sensor_labels[$j + 1];
            $sensor_labels[$j + 1] = $temp_label;
        }
    }
}

echo "Sorted Readings:<br>";
for ($i = 0; $i < 8; $i++) {
    echo "$sensor_labels[$i]: {$sensor_readings[$i]}t<br>";
}

// ── Required Test Data Sets — screenshot each ────────────────
// Set A (default above): expect S4 UNSAFE, mean ~13.28t
// Set B: [5.1, 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 5.8]
//        → all SAFE, mean 5.45t, above-avg = 4 sensors
// Set C: [20.1, 21.3, 19.9, 22.0, 18.5, 20.8, 19.2, 21.7]
//        → all UNSAFE (all exceed 18.0t)

