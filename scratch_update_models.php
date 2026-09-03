<?php

$models = [
    'Vendor', 'Service', 'ServiceMedia', 'Package', 'PackageItem', 
    'Portfolio', 'PortfolioMedia', 'Category', 'User'
];

foreach ($models as $modelName) {
    $path = "c:/laragon/www/Laravel/ans-wedding/app/Models/{$modelName}.php";
    if (!file_exists($path)) continue;

    $content = file_get_contents($path);
    
    // Check if HasFactory is already there
    if (strpos($content, 'HasFactory') !== false) {
        continue;
    }

    // Add import
    $content = preg_replace('/namespace App\\\\Models;\n/', "namespace App\\Models;\n\nuse Illuminate\\Database\\Eloquent\\Factories\\HasFactory;\n", $content);
    
    // Add trait inside class (after { )
    $content = preg_replace('/class '.$modelName.'( extends [a-zA-Z0-9_]+)?( implements [a-zA-Z0-9_]+)?\s*\{\s*/', "class $modelName$1$2\n{\n    use HasFactory;\n", $content);
    
    file_put_contents($path, $content);
    echo "Added HasFactory to {$modelName}.php\n";
}
