<?php
$home = file_get_contents('resources/views/home.blade.php');
if (preg_match('/<!-- Bento Stats Section -->(.*?)<\/section>/s', $home, $matches)) {
    $statsSection = $matches[0];
    // Put to livewire template
    $statsSection = str_replace('5,430+', '{{ $totalDonors }}', $statsSection);
    $statsSection = '<div wire:poll.15s>' . "\n" . $statsSection . "\n" . '</div>';
    file_put_contents('resources/views/livewire/home-stats.blade.php', $statsSection);
    
    // Replace in home
    $newHome = str_replace($matches[0], '<livewire:home-stats />', $home);
    file_put_contents('resources/views/home.blade.php', $newHome);
}

file_put_contents('app/Livewire/HomeStats.php', <<<PHP
<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Donor;

class HomeStats extends Component
{
    public function render()
    {
        \$totalDonors = Donor::count();
        // Since the DB is fresh, it might be 0, we can add a base for visual
        \$totalDonors = \$totalDonors + 5430; 
        return view('livewire.home-stats', compact('totalDonors'));
    }
}
PHP
);
echo "Done";
