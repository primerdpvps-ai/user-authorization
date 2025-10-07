// Example integration code
$timeData = [
    'user_id' => $userId,
    'date' => '2024-01-15',
    'hours_worked' => 8.5
];

// Insert into time_logs table
$db->query("INSERT INTO time_logs (user_id, date, hours_worked) VALUES (:user_id, :date, :hours)");