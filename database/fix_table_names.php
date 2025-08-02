<?php
/**
 * Fix Table Names
 * Update all references from 'users' to 'User' in PHP files
 */

echo "🔧 Fixing table name references...\n\n";

$files = [
    'public/appointments.php',
    'public/admin/dashboard.php',
    'public/customer/dashboard.php',
    'public/doctor/dashboard.php',
    'public/pharmacist/dashboard.php',
    'public/therapist/dashboard.php'
];

$replacements = [
    'FROM users' => 'FROM `User`',
    'JOIN users' => 'JOIN `User`',
    'UPDATE users' => 'UPDATE `User`',
    'INSERT INTO users' => 'INSERT INTO `User`',
    'DELETE FROM users' => 'DELETE FROM `User`',
    'WHERE role =' => 'JOIN Role r ON u.role_id = r.role_id WHERE r.role_name ='
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "📝 Processing: $file\n";
        $content = file_get_contents($file);
        $originalContent = $content;
        
        foreach ($replacements as $search => $replace) {
            $content = str_replace($search, $replace, $content);
        }
        
        if ($content !== $originalContent) {
            file_put_contents($file, $content);
            echo "✅ Updated: $file\n";
        } else {
            echo "ℹ️  No changes needed: $file\n";
        }
    } else {
        echo "⚠️  File not found: $file\n";
    }
}

echo "\n🎉 Table name fixes completed!\n";
echo "🌐 Test admin dashboard at: http://localhost:8000/admin/dashboard.php\n";
?> 