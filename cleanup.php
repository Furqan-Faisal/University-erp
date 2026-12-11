<?php

function process_file($filepath) {
    $content = file_get_contents($filepath);
    $original = $content;
    
    // Remove includes
    $content = preg_replace('/@include\(\'dashboard\.partials\.navbar\'\)\s*/', '', $content);
    $content = preg_replace('/@include\(\'dashboard\.partials\.sidebar\'\)\s*/', '', $content);
    
    // Check if wrappers exist
    if (strpos($content, '<div class="d-flex w-100">') !== false) {
        $content = preg_replace('/<div class="d-flex w-100">/', '', $content, 1);
        $content = preg_replace('/<!-- Main Content -->\s*/', '', $content);
        $content = preg_replace('/<div class="content-area[^>]*>\s*/', '', $content, 1);
        
        // Remove exactly two closing </div> tags before @endsection
        $idx = strrpos($content, '@endsection');
        if ($idx !== false) {
            $before_end = substr($content, 0, $idx);
            $after_end = substr($content, $idx);
            
            for ($i = 0; $i < 2; $i++) {
                $last_div = strrpos($before_end, '</div>');
                if ($last_div !== false) {
                    $before_end = substr_replace($before_end, '', $last_div, 6);
                }
            }
            
            $content = $before_end . $after_end;
        }
    }
    
    if ($content !== $original) {
        file_put_contents($filepath, $content);
        echo "Updated $filepath\n";
    }
}

$views_dir = 'e:/Project_ERP/erp/resources/views';

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($views_dir));

foreach ($iterator as $file) {
    if ($file->isDir()) continue;
    
    $pathname = $file->getPathname();
    $normalized = str_replace('\\', '/', $pathname);
    
    if (strpos($normalized, '/partials/') !== false || strpos($normalized, '/layouts/') !== false || strpos($normalized, '/auth/') !== false) {
        continue;
    }
    
    if (substr($pathname, -10) === '.blade.php') {
        process_file($pathname);
    }
}
