<?php
/**
 * Script untuk generate password hash
 * Jalankan file ini di browser, copy hash yang dihasilkan,
 * lalu update ke database
 */

echo "<h2>Password Hash Generator</h2>";

$passwords = [
    'admin123' => password_hash('admin123', PASSWORD_DEFAULT),
    'staff123' => password_hash('staff123', PASSWORD_DEFAULT)
];

echo "<h3>Hash untuk password:</h3>";
foreach ($passwords as $plain => $hash) {
    echo "<p><strong>$plain:</strong><br>$hash</p>";
}

echo "<hr>";
echo "<h3>SQL Update Query:</h3>";
echo "<pre>";
echo "UPDATE users SET password = '" . $passwords['admin123'] . "' WHERE username = 'admin';\n";
echo "UPDATE users SET password = '" . $passwords['staff123'] . "' WHERE username = 'staff1';\n";
echo "UPDATE users SET password = '" . $passwords['staff123'] . "' WHERE username = 'staff2';\n";
echo "</pre>";
?>