<?php
/**
 * ICS 2371 — Lab 5: Arrays and Array Operations
 * Task 4: Engineering Analysis Using Arrays & Loops [6 marks]
 *
 * @author     Kelvin Mwenda Mutwiri
 * @student    ENE212-0067/2023
 * @lab        Lab 5 of 14
 * @unit       ICS 2371
 * @date       23 April 2026
 */

$sensor_readings = [12.4, 8.7, 15.2, 19.8, 7.3, 14.6, 11.9, 16.3];
$sensor_labels   = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8"];
$max_safe_load   = 18.0; 

// STEP 1
$total = 0;
$max_val = $sensor_readings[0];
$min_val = $sensor_readings[0];
$max_label = $sensor_labels[0];
$min_label = $sensor_labels[0];
$num_sensors = count($sensor_readings);

for($i = 0; $i < $num_sensors; $i++) {
    $total += $sensor_readings[$i];
    
    if($sensor_readings[$i] > $max_val) {
        $max_val = $sensor_readings[$i];
        $max_label = $sensor_labels[$i];
    }
    
    if($sensor_readings[$i] < $min_val) {
        $min_val = $sensor_readings[$i];
        $min_label = $sensor_labels[$i];
    }
}

$mean = $total / $num_sensors;

echo "Mean: " . round($mean, 2) . "\n";
echo "Max reading: " . $max_val . " by " . $max_label . "\n";
echo "Min reading: " . $min_val . " by " . $min_label . "\n";
echo "Total sum: " . $total . "\n\n";

// STEP 2
$above_avg = [];
for($i = 0; $i < $num_sensors; $i++) {
    if($sensor_readings[$i] > $mean) {
        $above_avg[] = $sensor_labels[$i];
    }
}

echo count($above_avg) . " of 8 sensors recorded above-average load\n";
echo "Labels: " . implode(", ", $above_avg) . "\n\n";

// STEP 3
echo "Sensor \t Reading \t Status\n";
echo "---------------------------------\n";
for($i = 0; $i < $num_sensors; $i++) {
    $status = "SAFE";
    if($sensor_readings[$i] > $max_safe_load) {
        $status = "UNSAFE";
    }
    echo $sensor_labels[$i] . " \t " . $sensor_readings[$i] . "t \t\t " . $status . "\n";
}
echo "\n";

// STEP 4
for($i = 0; $i < $num_sensors - 1; $i++) {
    for($j = 0; $j < $num_sensors - $i - 1; $j++) {
        if($sensor_readings[$j] < $sensor_readings[$j+1]) {
            // swap reading
            $temp_r = $sensor_readings[$j];
            $sensor_readings[$j] = $sensor_readings[$j+1];
            $sensor_readings[$j+1] = $temp_r;
            
            // swap label
            $temp_l = $sensor_labels[$j];
            $sensor_labels[$j] = $sensor_labels[$j+1];
            $sensor_labels[$j+1] = $temp_l;
        }
    }
}

echo "Sorted Report:\n";
echo "Sensor \t Reading\n";
for($i = 0; $i < $num_sensors; $i++) {
    echo $sensor_labels[$i] . " \t " . $sensor_readings[$i] . "t\n";
}
?>