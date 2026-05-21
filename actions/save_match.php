<?php
include "../config/db.php";

// Get ALL form values with proper validation
$fields = [
    'match_id', 'match_date', 'series_name', 'match_number',
    'team1', 'team1_short', 'team2', 'team2_short',
    'venue', 'city', 'country',
    'toss_winner', 'toss_decision',
    'umpire1', 'umpire2', 'tv_umpire', 'referee',
    'team1_score', 'team1_wickets', 'team1_overs',
    'team2_score', 'team2_wickets', 'team2_overs',
    'target', 'result', 'win_margin',
    'man_of_the_match', 'man_of_the_series',
    'total_six', 'total_four', 'total_runs', 'extras',
    'match_notes'
];

// Initialize values array
$values = [];

foreach ($fields as $field) {
    if (isset($_POST[$field])) {
        // Convert numeric fields to integers
        if (in_array($field, ['team1_score', 'team1_wickets', 'team2_score', 'team2_wickets', 
                             'target', 'total_six', 'total_four', 'total_runs', 'extras'])) {
            $values[$field] = (int)$_POST[$field];
        } else {
            $values[$field] = $_POST[$field];
        }
    } else {
        $values[$field] = '';
    }
}

// Prepare SQL - ALL 33 fields
$sql = "INSERT INTO matches (
    match_id, match_date, series_name, match_number,
    team1, team1_short, team2, team2_short,
    venue, city, country,
    toss_winner, toss_decision,
    umpire1, umpire2, tv_umpire, referee,
    team1_score, team1_wickets, team1_overs,
    team2_score, team2_wickets, team2_overs,
    target, result, win_margin,
    man_of_the_match, man_of_the_series,
    total_six, total_four, total_runs, extras,
    match_notes
) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 
    ?, ?, ?
)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}

// Create type string and bind parameters
$types = '';
$params = [];

foreach ($fields as $field) {
    if (in_array($field, ['team1_score', 'team1_wickets', 'team2_score', 'team2_wickets', 
                         'target', 'total_six', 'total_four', 'total_runs', 'extras'])) {
        $types .= 'i'; // integer
        $params[] = &$values[$field];
    } else {
        $types .= 's'; // string
        $params[] = &$values[$field];
    }
}

// Add the types as first parameter
array_unshift($params, $types);

// Bind parameters using call_user_func_array for dynamic binding
call_user_func_array([$stmt, 'bind_param'], $params);

if ($stmt->execute()) {
    header("Location: ../pages/dashboard.php");
    exit();
} else {
    echo "<h2>Error Saving Match</h2>";
    echo "MySQL Error: " . $stmt->error . "<br>";
    echo "Type String: " . $types . " (Length: " . strlen($types) . ")<br>";
    echo "Field Count: " . count($fields) . "<br>";
    echo "<a href='../pages/add_match.php'>Go Back to Form</a>";
    echo "<h3>Debug Data:</h3>";
    echo "<pre>";
    print_r($values);
    echo "</pre>";
}

$stmt->close();
$conn->close();
?>