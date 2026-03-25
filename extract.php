<?php
$regularFiles = [
    'home.html' => 'resources/views/home.blade.php',
    'about.html' => 'resources/views/about.blade.php',
    'contact.html' => 'resources/views/contact.blade.php',
];
$livewireFiles = [
    'donate.html' => 'resources/views/livewire/donate-form.blade.php',
    'find_donor.html' => 'resources/views/livewire/find-donor.blade.php',
];

foreach ($regularFiles as $htmlFile => $bladeFile) {
    if (file_exists($htmlFile)) {
        $html = file_get_contents($htmlFile);
        if (preg_match('/<main[^>]*>(.*?)<\/main>/s', $html, $matches)) {
            $content = "<x-layouts.app>\n<main class=\"mt-20\">\n" . $matches[1] . "\n</main>\n</x-layouts.app>";
            file_put_contents($bladeFile, $content);
            echo "Extracted main from $htmlFile to $bladeFile\n";
        }
    }
}
foreach ($livewireFiles as $htmlFile => $bladeFile) {
    if (file_exists($htmlFile)) {
        $html = file_get_contents($htmlFile);
        if (preg_match('/<main[^>]*>(.*?)<\/main>/s', $html, $matches)) {
            $content = "<div>\n<main class=\"mt-20\">\n" . $matches[1] . "\n</main>\n</div>"; // Livewire needs a single root element
            file_put_contents($bladeFile, $content);
            echo "Extracted main from $htmlFile to $bladeFile\n";
        }
    }
}
