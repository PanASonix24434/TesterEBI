<?php
// =============================
// 🔧 Database Configuration
// =============================
$host     = "localhost";
$username = "root";
$password = "";
$database = "elesen_v2"; // Change to your DB

// =============================
// 🚀 Connect to MySQL
// =============================
$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// ===================================
// 📌 Export Logic (When Form Submitted)
// ===================================


// ===================================
// 📋 Get Tables List
// ===================================
$tables = $conn->query("SHOW TABLES");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Export Database Table</title>
</head>
<body>
    <h2>📤 Export Specific Table to SQL</h2>

    <form method="post" action="{{ route('pptpu.export2') }}">
        @csrf
        <label><strong>Select Table:</strong></label>
        <select name="table" required>
            <option value="">-- Choose Table --</option>
            <?php while ($table = $tables->fetch_array()) { ?>
                <option value="<?= $table[0]; ?>"><?= $table[0]; ?></option>
            <?php } ?>
        </select>

        <button type="submit" name="export">Export</button>
    </form>
</body>
</html>
