<div>
    <main class="mt-20">
        <!-- Hero Header -->
        <header class="mb-12 space-y-4 mr-10">
            <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-on-surface leading-tight">ابحث عن <span class="text-primary">أمل جديد</span></h1>
            <p class="text-on-surface-variant text-lg max-w-2xl leading-relaxed">منصة "نبض الحياة" تربطك بآلاف المتبرعين المسجلين في جميع أنحاء اليمن. اختر فصيلة الدم والمدينة لبدء البحث.</p>
        </header>

        <!-- Search & Filter Interface -->
        <section class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-16">
            <div class="lg:col-span-3 bg-surface-container-lowest p-8 rounded-xl shadow-sm border border-outline-variant/10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="space-y-3">
                        <label class="block text-sm font-semibold text-on-surface-variant">فصيلة الدم المطلوبة</label>
                        <div class="flex flex-wrap gap-3">
                            @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $type)
                            <button wire:click="$set('blood_type', '{{ $type }}')" class="w-14 h-14 rounded-xl flex items-center justify-center font-bold text-lg transition-colors {{ $blood_type === $type ? 'bg-primary text-on-primary ring-4 ring-primary/10' : 'bg-surface-container-high hover:bg-surface-variant text-on-surface' }}">{{ $type }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-on-surface-variant">المحافظة</label>
                            <div class="relative">
                                <select wire:model.live="city" class="w-full px-4 py-3.5 bg-surface-container-highest rounded-xl border-none focus:ring-2 focus:ring-primary/20 appearance-none outline-none {{ $isNearMe ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $isNearMe ? 'disabled' : '' }}>
                                    <option value="">كل المحافظات</option>
                                    @foreach(array_keys(App\Data\YemenGeography::get()) as $gov)
                                        <option value="{{ $gov }}">{{ $gov }}</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant/50">expand_more</span>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-on-surface-variant">المديرية</label>
                            <div class="relative">
                                <select wire:model.live="district" class="w-full px-4 py-3.5 bg-surface-container-highest rounded-xl border-none focus:ring-2 focus:ring-primary/20 appearance-none outline-none {{ $isNearMe || empty($city) ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $isNearMe || empty($city) ? 'disabled' : '' }}>
                                    <option value="">كل المديريات</option>
                                    @foreach(App\Data\YemenGeography::get()[$city] ?? [] as $dist)
                                        <option value="{{ $dist }}">{{ $dist }}</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant/50">expand_more</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2 pt-4 border-t border-outline-variant/10 mt-6">
                    <span class="material-symbols-outlined text-secondary">verified_user</span>
                    <p class="text-xs text-on-surface-variant">يتم التحقق من جميع المتبرعين من خلال رقم الهاتف والبطاقة الشخصية.</p>
                </div>
            </div>

            <div class="bg-primary-container p-8 rounded-xl flex flex-col justify-between text-on-primary-container relative overflow-hidden">
                <div class="z-10">
                    <h3 class="text-xl font-bold mb-2">بحث ذكي</h3>
                    @if($isNearMe)
                    <p class="text-sm opacity-90 mb-6 bg-white/20 p-2 rounded flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">my_location</span>
                        جاري عرض الأقرب لموقعك
                    </p>
                    <button wire:click="$set('isNearMe', false)" class="w-full py-4 bg-white text-primary font-bold rounded-xl z-10 hover:shadow-lg transition-all scale-95 active:scale-90 flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">restart_alt</span>
                        إلغاء والبحث اليدوي
                    </button>
                    @else
                    <p class="text-sm opacity-80 mb-6">اكتشف المتبرعين الأقرب لموقعك الحالي لمزيد من السرعة في إنقاذ الأرواح.</p>
                    <button onclick="getSmartLocation()" id="smart-btn" class="w-full py-4 bg-on-primary-container text-primary font-bold rounded-xl z-10 hover:shadow-lg transition-all scale-95 active:scale-90 flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">explore</span>
                        تفعيل البحث القريب
                    </button>
                    @endif
                </div>
                <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-primary/20 rounded-full blur-2xl"></div>
            </div>
        </section>

        <!-- Results Section -->
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold flex items-center gap-3 mr-10">
                نتائج البحث 
                <span class="text-sm font-normal text-on-surface-variant bg-surface-container-low px-3 py-1 rounded-full">({{ $donors->total() }} متبرع متاح)</span>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 mb-12">
            @forelse($donors as $donor)
            <div class="group bg-surface-container-lowest rounded-xl p-6 transition-all hover:shadow-xl border border-transparent hover:border-outline-variant/10 relative">
                <div class="flex items-start justify-between mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-surface-container-high overflow-hidden flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl text-zinc-400">person</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg group-hover:text-primary transition-colors">{{ $donor->name }}</h4>
                            <div class="flex items-center gap-1 text-on-surface-variant text-sm">
                                <span class="material-symbols-outlined text-sm">location_on</span>
                                {{ $donor->city }} - {{ $donor->district }}
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <div class="bg-error-container text-on-error-container px-4 py-2 rounded-lg font-black text-xl">{{ $donor->blood_type }}</div>
                        @if(isset($donor->distance))
                        <span class="text-[10px] font-bold text-secondary bg-secondary/10 px-2 py-0.5 rounded">
                            يبعد {{ round($donor->distance, 1) }} كم
                        </span>
                        @endif
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-surface-container-low p-3 rounded-lg text-center">
                        <p class="text-[10px] text-on-surface-variant uppercase tracking-wider mb-1">مرات التبرع</p>
                        <p class="font-bold">0 مرات</p>
                    </div>
                    <div class="bg-surface-container-low p-3 rounded-lg text-center">
                        <p class="text-[10px] text-on-surface-variant uppercase tracking-wider mb-1">الحالة</p>
                        <p class="font-bold text-secondary">{{ $donor->availability ? 'متاح' : 'غير متاح' }}</p>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="tel:{{ $donor->phone }}" class="flex-1 py-3 bg-surface-container-high text-primary rounded-xl font-bold flex items-center justify-center gap-2 transition-all hover:bg-primary/10 active:scale-95 text-center border border-primary/20">
                        <span class="material-symbols-outlined text-lg">call</span>
                        اتصال
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $donor->phone) }}?text={{ urlencode('السلام عليكم، تواصلت معك عبر منصة نبض الحياة بخصوص طلب تبرع بالدم لفصيلة ' . $donor->blood_type) }}" 
                       target="_blank"
                       class="flex-1 py-3 bg-[#25D366] text-white rounded-xl font-bold flex items-center justify-center gap-2 transition-all hover:opacity-90 active:scale-95 text-center">
                        واتساب
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-surface-container-low border-2 border-dashed border-outline-variant/30 rounded-xl flex flex-col items-center justify-center p-8 text-center gap-4">
                <span class="material-symbols-outlined text-4xl text-on-surface-variant">person_off</span>
                <p class="text-on-surface-variant font-medium">عذراً، لا يوجد متبرعين متاحين حالياً.</p>
            </div>
            @endforelse
        </div>

        <div class="mb-16">
            {{ $donors->links() }}
        </div>

        <!-- Map Integration Section -->
        <div class="mt-20">
            <h3 class="text-2xl font-bold mb-6 flex items-center gap-2 mr-10">
                <span class="material-symbols-outlined text-primary">map</span>
                توزيع المتبرعين على الخريطة
            </h3>
            <div id="donors-map" class="w-full h-[500px] rounded-2xl shadow-inner border border-outline-variant/20 z-10" wire:ignore></div>
        </div>

        <script>
            function getSmartLocation() {
                const btn = document.getElementById('smart-btn');
                btn.innerHTML = 'جاري تحديد موقعك...';
                btn.disabled = true;
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            @this.setLocation(position.coords.latitude, position.coords.longitude);
                            btn.innerHTML = '✅ تم تفعيل الموقع';
                            btn.classList.add('bg-secondary', 'text-white');
                        },
                        (error) => {
                            alert('يرجى تفعيل الـ GPS في متصفحك.');
                            btn.innerHTML = 'خطأ في تحديد الموقع';
                            btn.disabled = false;
                        }
                    );
                }
            }

            document.addEventListener('livewire:navigated', initMap);
            document.addEventListener('DOMContentLoaded', initMap);

            function initMap() {
                const mapContainer = document.getElementById('donors-map');
                if (!mapContainer || mapContainer._leaflet_id) return;
                const map = L.map('donors-map').setView([15.3694, 44.1910], 6);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

                const donors = {!! json_encode($donors->items()) !!};
                const markers = [];
                donors.forEach(donor => {
                    if (donor.latitude && donor.longitude) {
                        const marker = L.marker([donor.latitude, donor.longitude])
                            .addTo(map)
                            .bindPopup(`<b>${donor.name}</b><br>${donor.blood_type}<br><a href="tel:${donor.phone}">اتصال</a>`);
                        markers.push(marker);
                    }
                });
                if (markers.length > 0) {
                    const group = new L.featureGroup(markers);
                    map.fitBounds(group.getBounds().pad(0.1));
                }
            }
        </script>
    </main>
</div>