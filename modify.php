<?php
// Fix FindDonor.php
file_put_contents('app/Livewire/FindDonor.php', <<<PHP
<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Donor;

class FindDonor extends Component
{
    use WithPagination;

    public \$blood_type = '';
    public \$city = '';

    public function updating(\$property)
    {
        if (in_array(\$property, ['blood_type', 'city'])) {
            \$this->resetPage();
        }
    }

    public function render()
    {
        \$query = Donor::query()->where('availability', true);
        
        if (!empty(\$this->blood_type)) {
            \$query->where('blood_type', \$this->blood_type);
        }
        
        if (!empty(\$this->city)) {
            \$query->where('city', 'like', '%' . \$this->city . '%');
        }

        \$donors = \$query->orderBy('id', 'desc')->paginate(12);

        return view('livewire.find-donor', compact('donors'))
            ->layout('components.layouts.app');
    }
}
PHP
);

$donate = file_get_contents('resources/views/livewire/donate-form.blade.php');
$donate = preg_replace('/<form class="space-y-8">/', '<form wire:submit.prevent="save" class="space-y-8">', $donate);
$successMsg = '
@if ($successMessage)
<div class="mb-4 bg-secondary-container/30 text-secondary px-6 py-4 rounded-xl font-bold flex items-center gap-3">
    <span class="material-symbols-outlined">check_circle</span>
    {{ $successMessage }}
</div>
@endif
';
$donate = str_replace('<form wire:submit.prevent="save" ', $successMsg . '<form wire:submit.prevent="save" ', $donate);
$donate = preg_replace('/<input([^>]*?)placeholder="أدخل اسمك الرباعي"([^>]*?)>/', '<input$1wire:model="name" placeholder="أدخل اسمك الرباعي"$2>', $donate);
$donate = preg_replace('/<input([^>]*?)placeholder="77X XXX XXX"([^>]*?)>/', '<input$1wire:model="phone" placeholder="77X XXX XXX"$2>', $donate);
$donate = preg_replace('/<select([^>]*?)>/', '<select wire:model="city"$1>', $donate);

$bloodTypes = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
foreach ($bloodTypes as $bt) {
    $donate = preg_replace('/<input([^>]*?)name="blood_type"([^>]*?)type="radio"([^>]*?)>\s*<div([^>]*?)>' . preg_quote($bt) . '<\/div>/s', '<input$1wire:model="blood_type" value="' . $bt . '" name="blood_type"$2type="radio"$3> <div$4>' . $bt . '</div>', $donate);
}
$donate = str_replace('checked=""', '', $donate);
$donate = preg_replace('/<input([^>]*?)type="checkbox"([^>]*?)>/', '<input wire:model="availability" $1type="checkbox"$2>', $donate);
file_put_contents('resources/views/livewire/donate-form.blade.php', $donate);

// modify find-donor.blade.php
$find = file_get_contents('resources/views/livewire/find-donor.blade.php');
foreach ($bloodTypes as $bt) {
    if ($bt == 'A+') {
        $find = preg_replace('/<button class="w-14 h-14 rounded-xl flex items-center justify-center font-bold text-lg bg-primary text-on-primary ring-4 ring-primary\/10">A\+<\/button>/', '<button wire:click="$set(\'blood_type\', \'' . $bt . '\')" class="w-14 h-14 rounded-xl flex items-center justify-center font-bold text-lg transition-colors {{ $blood_type === \'' . $bt . '\' ? \'bg-primary text-on-primary ring-4 ring-primary/10\' : \'bg-surface-container-high hover:bg-surface-variant text-on-surface\' }}">' . $bt . '</button>', $find);
    } else {
        $find = preg_replace('/<button class="w-14 h-14 rounded-xl flex items-center justify-center font-bold text-lg bg-surface-container-high hover:bg-surface-variant transition-colors">' . preg_quote($bt) . '<\/button>/', '<button wire:click="$set(\'blood_type\', \'' . $bt . '\')" class="w-14 h-14 rounded-xl flex items-center justify-center font-bold text-lg transition-colors {{ $blood_type === \'' . $bt . '\' ? \'bg-primary text-on-primary ring-4 ring-primary/10\' : \'bg-surface-container-high hover:bg-surface-variant text-on-surface\' }}">' . $bt . '</button>', $find);
    }
}
$find = preg_replace('/<input([^>]*?)placeholder="مثلاً: صنعاء، تعز، عدن..."([^>]*?)>/', '<input wire:model.live.debounce.300ms="city"$1placeholder="مثلاً: صنعاء، تعز، عدن..."$2>', $find);

// Replace from <!-- Grid Results --> to <!-- More Results Placeholder -->
$findStart = strpos($find, '<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">');
$findEnd = strpos($find, '<!-- More Results Placeholder -->');

if ($findStart !== false && $findEnd !== false) {
    $loop = <<<HTML
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
    @forelse(\$donors as \$donor)
    <div class="group bg-surface-container-lowest rounded-xl p-6 transition-all hover:shadow-xl border border-transparent hover:border-outline-variant/10 relative">
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-surface-container-high overflow-hidden flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl text-zinc-400">person</span>
                </div>
                <div>
                    <h4 class="font-bold text-lg group-hover:text-primary transition-colors">{{ \$donor->name }}</h4>
                    <div class="flex items-center gap-1 text-on-surface-variant text-sm">
                        <span class="material-symbols-outlined text-sm" data-icon="location_on">location_on</span>
                        {{ \$donor->city }}
                    </div>
                </div>
            </div>
            <div class="bg-error-container text-on-error-container px-4 py-2 rounded-lg font-black text-xl">{{ \$donor->blood_type }}</div>
        </div>
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-surface-container-low p-3 rounded-lg text-center">
                <p class="text-[10px] text-on-surface-variant uppercase tracking-wider mb-1">مرات التبرع</p>
                <p class="font-bold">0 مرات</p>
            </div>
            <div class="bg-surface-container-low p-3 rounded-lg text-center">
                <p class="text-[10px] text-on-surface-variant uppercase tracking-wider mb-1">الحالة</p>
                <p class="font-bold text-secondary">{{ \$donor->availability ? 'متاح' : 'غير متاح' }}</p>
            </div>
        </div>
        <div class="flex gap-3">
            <a href="tel:{{ \$donor->phone }}" class="flex-1 py-3 bg-primary text-on-primary rounded-lg font-bold flex items-center justify-center gap-2 transition-all hover:opacity-90 active:scale-95 text-center">
                <span class="material-symbols-outlined text-lg" data-icon="call">call</span>
                اتصال سريع
            </a>
            <button class="w-12 h-12 flex items-center justify-center bg-surface-container-high text-on-surface rounded-lg hover:bg-surface-variant transition-colors">
                <span class="material-symbols-outlined" data-icon="share">share</span>
            </button>
        </div>
    </div>
    @empty
    <div class="col-span-full bg-surface-container-low border-2 border-dashed border-outline-variant/30 rounded-xl flex flex-col items-center justify-center p-8 text-center gap-4">
        <span class="material-symbols-outlined text-4xl text-on-surface-variant">person_off</span>
        <p class="text-on-surface-variant font-medium">عذراً، لا يوجد متبرعين متاحين حالياً لهذه الفصيلة أو المدينة.</p>
    </div>
    @endforelse
</div>
<div class="mt-8">
    {{ \$donors->links() }}
</div>
HTML;
    $find = substr_replace($find, $loop, $findStart, $findEnd - $findStart);
}
// Delete the "124 متبرع متاح" static count
$find = preg_replace('/<span class="text-sm font-normal text-on-surface-variant bg-surface-container-low px-3 py-1 rounded-full">\(.*?\)<\/span>/', '<span class="text-sm font-normal text-on-surface-variant bg-surface-container-low px-3 py-1 rounded-full">({{ $donors->total() }} متبرع متاح)</span>', $find);

file_put_contents('resources/views/livewire/find-donor.blade.php', $find);

echo "Done editing views.";
