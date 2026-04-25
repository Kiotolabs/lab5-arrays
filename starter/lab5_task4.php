<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 4: Engineering Analysis Using Arrays & Loops [6 marks]
 *
 * IMPORTANT: Pseudocode AND flowchart required in PDF report
 * before writing code.
 *
 * @author     KIRAGU EPHY NJOKA
 * @student    ENE212-0061/2022
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       25-04-2026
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
<?php
// Step 1: Basic statistics – no array_sum(), max(), min()
$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0; // not used in this step, but kept for consistency

$n = count($sensor_readings);
$total = 0;
$max = $sensor_readings[0];
$min = $sensor_readings[0];
$max_index = 0;
$min_index = 0;

// Loop through readings to compute total, max, min
for ($i = 0; $i < $n; $i++) {
    $total += $sensor_readings[$i];
    if ($sensor_readings[$i] > $max) {
        $max = $sensor_readings[$i];
        $max_index = $i;
    }
    if ($sensor_readings[$i] < $min) {
        $min = $sensor_readings[$i];
        $min_index = $i;
    }
}

$mean = $total / $n;

echo "Total: $total tonnes\n";
printf("Mean: %.2f tonnes\n", $mean);
echo "Maximum: $max tonnes at sensor {$sensor_labels[$max_index]}\n";
echo "Minimum: $min tonnes at sensor {$sensor_labels[$min_index]}\n";
?>

// ── STEP 2: Above-average count ──────────────────────────────
// Count how many sensors recorded ABOVE the mean.
// Store their labels in an $above_avg array.
// Print: "X of 8 sensors recorded above-average load"
// Print the list of those sensor labels.

// TODO: Step 2 — your code here
<?php
// Step 2: Above-average count (reuses computed mean)
$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0;

// Compute total, mean (loops only)
$total = 0;
$n = count($sensor_readings);
for ($i = 0; $i < $n; $i++) {
    $total += $sensor_readings[$i];
}
$mean = $total / $n;

// Count above average and collect labels
$above_avg = [];
for ($i = 0; $i < $n; $i++) {
    if ($sensor_readings[$i] > $mean) {
        $above_avg[] = $sensor_labels[$i];
    }
}

$count = count($above_avg);
echo "$count of 8 sensors recorded above-average load\n";
echo "Sensors above average: " . implode(", ", $above_avg) . "\n";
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
// Step 3: Safety threshold check – print table
$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0;

echo "Sensor | Reading (t) | Status\n";
echo "-------|-------------|--------\n";
for ($i = 0; $i < count($sensor_readings); $i++) {
    $reading = $sensor_readings[$i];
    $status = ($reading > $max_safe_load) ? "UNSAFE" : "SAFE";
    printf("%-6s | %-11.1f | %s\n", $sensor_labels[$i], $reading, $status);
}
?>

// ── STEP 4: Sorted safety report ─────────────────────────────
// Sort the sensor readings in DESCENDING order using your
// bubble sort from Task 3 (copy the function here).
// Print the sorted readings alongside their original sensor labels.
// Note: you must track which label belongs to which reading
// as you sort — use a parallel array technique.

// TODO: Step 4 — your code here
<?php
// Step 4: Sorted safety report – bubble sort descending, tracking labels
$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0;

// Copy arrays to avoid modifying originals
$sorted_readings = $sensor_readings;
$sorted_labels   = $sensor_labels;
$n = count($sorted_readings);

// Bubble sort descending (largest first) using $temp swaps on both arrays
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - 1 - $i; $j++) {
        if ($sorted_readings[$j] < $sorted_readings[$j + 1]) {
            // Swap readings
            $temp_read = $sorted_readings[$j];
            $sorted_readings[$j] = $sorted_readings[$j + 1];
            $sorted_readings[$j + 1] = $temp_read;
            // Swap labels correspondingly
            $temp_label = $sorted_labels[$j];
            $sorted_labels[$j] = $sorted_labels[$j + 1];
            $sorted_labels[$j + 1] = $temp_label;
        }
    }
}

// Output the sorted safety report
echo "Sorted safety report (descending load):\n";
echo "Sensor | Reading (t) | Status\n";
echo "-------|-------------|--------\n";
for ($i = 0; $i < $n; $i++) {
    $reading = $sorted_readings[$i];
    $status = ($reading > $max_safe_load) ? "UNSAFE" : "SAFE";
    printf("%-6s | %-11.1f | %s\n", $sorted_labels[$i], $reading, $status);
}
?>

// ── Required Test Data Sets — screenshot each ────────────────
// Set A (default above): expect S4 UNSAFE, mean ~13.28t
// Set B: [5.1, 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 5.8]
//        → all SAFE, mean 5.45t, above-avg = 4 sensors
// Set C: [20.1, 21.3, 19.9, 22.0, 18.5, 20.8, 19.2, 21.7]
//        → all UNSAFE (all exceed 18.0t)
