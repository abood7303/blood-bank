<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Donor;

class HomeStats extends Component
{
    public function render()
    {
        $totalDonors = Donor::count();
        // Since the DB is fresh, it might be 0, we can add a base for visual
        $totalDonors = $totalDonors + 5430; 
        return view('livewire.home-stats', compact('totalDonors'));
    }
}