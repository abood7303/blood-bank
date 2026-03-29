<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Donor;

class FindDonor extends Component
{
    use WithPagination;

    public $blood_type = '';
    public $city = '';
    public $district = '';
    public $userLat;
    public $userLng;
    public $isNearMe = false;

    public function updating($property)
    {
        if (in_array($property, ['blood_type', 'city', 'district', 'isNearMe'])) {
            if ($property === 'city') $this->district = '';
            $this->resetPage();
        }
    }

    public function setLocation($lat, $lng)
    {
        $this->userLat = $lat;
        $this->userLng = $lng;
        $this->isNearMe = true;
        // Clear manual filters when near me is active
        $this->city = '';
        $this->district = '';
        $this->resetPage();
    }

    public function render()
    {
        $query = Donor::query()->where('availability', true);
        
        if (!empty($this->blood_type)) {
            $query->where('blood_type', $this->blood_type);
        }
        
        if (!empty($this->city) && !$this->isNearMe) {
            $query->where('city', $this->city);
        }

        if (!empty($this->district) && !$this->isNearMe) {
            $query->where('district', $this->district);
        }

        if ($this->isNearMe && $this->userLat && $this->userLng) {
            // Haversine Formula to find donors within 50km range and ordered by distance
            $query->selectRaw("*, (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance", [$this->userLat, $this->userLng, $this->userLat])
                  ->having('distance', '<=', 50) // Only show donors within 50km
                  ->orderBy('distance', 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $donors = $query->paginate(12);

        return view('livewire.find-donor', compact('donors'))
            ->layout('components.layouts.app');
    }
}