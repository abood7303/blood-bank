<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Donor;

class DonateForm extends Component
{
    public $name;
    public $blood_type = 'A+';
    public $city = 'صنعاء';
    public $district = 'أمانة العاصمة';
    public $phone;
    public $latitude;
    public $longitude;
    public $availability = true;
    public $successMessage = '';

    protected $rules = [
        'name' => 'required|min:3',
        'blood_type' => 'required',
        'city' => 'required',
        'district' => 'required',
        'phone' => 'required|min:9',
        'latitude' => 'nullable|numeric',
        'longitude' => 'nullable|numeric',
        'availability' => 'boolean',
    ];

    public function save()
    {
        $this->validate();

        Donor::create([
            'name' => $this->name,
            'blood_type' => $this->blood_type,
            'city' => $this->city,
            'district' => $this->district,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'phone' => $this->phone,
            'availability' => $this->availability,
        ]);

        $this->successMessage = 'تم تسجيلك كمتبرع بنجاح! شكراً لعطائك.';
        $this->reset(['name', 'phone']);
    }

    public function render()
    {
        return view('livewire.donate-form');
    }
}
