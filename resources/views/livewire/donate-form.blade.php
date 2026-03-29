<div>
    <main class="mt-20">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <!-- Hero / Intro Section -->
            <div class="lg:col-span-5 space-y-8 mr-10">
                <div class="space-y-4">
                    <span class="inline-block px-4 py-1.5 bg-error-container text-on-error-container rounded-full text-sm font-bold tracking-wide">انقذ حياة اليوم</span>
                    <h1 class="text-5xl md:text-6xl font-extrabold text-on-surface leading-[1.1] tracking-tight">
                        كن نبضاً <span class="text-primary italic">للحياة</span> في مجتمعك
                    </h1>
                    <p class="text-on-surface-variant text-lg leading-relaxed max-w-md">
                        تسجيلك كمتبرع بالدم يمنح الأمل لآلاف المرضى. عملية بسيطة، أثر عظيم، ومكافأة لا تقدر بثمن.
                    </p>
                </div>
                <!-- Bento Info Cards -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-6 bg-surface-container-low rounded-xl border-none">
                        <span class="material-symbols-outlined text-primary text-3xl mb-3" data-icon="volunteer_activism">volunteer_activism</span>
                        <h3 class="font-bold text-lg mb-1">متبرع نشط</h3>
                        <p class="text-sm text-on-surface-variant">+15,400 متطوع في اليمن</p>
                    </div>
                    <div class="p-6 bg-secondary-container/30 rounded-xl border-none">
                        <span class="material-symbols-outlined text-secondary text-3xl mb-3" data-icon="speed">speed</span>
                        <h3 class="font-bold text-lg mb-1">استجابة سريعة</h3>
                        <p class="text-sm text-on-surface-variant">ربط مباشر مع الحالات الطارئة</p>
                    </div>
                </div>
                <div class="rounded-2xl overflow-hidden shadow-2xl shadow-primary/10">
                    <img class="w-full h-64 object-cover" data-alt="warm portrait of a smiling young person in a casual setting, soft natural sunlight, feeling of hope and community service" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwF1uO1K1hDvjCm9NhgDn_OB9Dnw0tjrdR3tccKvSm8oQiObhRZA9yaWZrovON8Sekuf9jETiXf90s1d3Y1-qI1pte-98YX5Ivg08P5FRbQOQwy63NHIHFfAo23lIbizCy7JYbdnmqwQmRowmF41Ui3Ar7_Ba6cxEeTPsUIP3W67qkFWBiVxLjPdE0gR93exQMf37vuDpSWCf5F9vWK85PPpLVEdg7pl_9QABVUEPma1tPc3dwZjtSxz_8NY5S5_HhPeHe1LhlnN8" />
                </div>
            </div>

            <!-- Registration Form Card -->
            <div class="lg:col-span-7">
                <div class="bg-surface-container-lowest p-8 md:p-12 rounded-[2rem] shadow-sm border border-outline-variant/10 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-2 h-full bg-primary"></div>
                    <div class="mb-10">
                        <h2 class="text-3xl font-bold mb-2">تسجيل متبرع جديد</h2>
                        <p class="text-on-surface-variant">يرجى إكمال البيانات التالية بدقة لنتمكن من التواصل معك عند الحاجة.</p>
                    </div>

                    @if ($successMessage)
                    <div class="mb-4 bg-secondary-container/30 text-secondary px-6 py-4 rounded-xl font-bold flex items-center gap-3">
                        <span class="material-symbols-outlined">check_circle</span>
                        {{ $successMessage }}
                    </div>
                    @endif

                    <form wire:submit.prevent="save" class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name Field -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-on-surface-variant px-1">الاسم الكامل</label>
                                <div class="relative">
                                    <input class="w-full px-5 py-4 bg-surface-container-highest border-none rounded-xl focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all outline-none @error('name') ring-2 ring-error/50 @enderror" wire:model="name" placeholder="أدخل اسمك الرباعي" type="text" />
                                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/50" data-icon="person">person</span>
                                </div>
                                @error('name') <p class="mt-1 text-xs text-error font-medium px-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Phone Number -->
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-on-surface-variant px-1">رقم الهاتف</label>
                                <div class="relative">
                                    <input class="w-full px-5 py-4 bg-surface-container-highest border-none rounded-xl focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all outline-none text-left dir-ltr @error('phone') ring-2 ring-error/50 @enderror" wire:model="phone" placeholder="77X XXX XXX" type="tel" />
                                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/50" data-icon="call">call</span>
                                </div>
                                @error('phone') <p class="mt-1 text-xs text-error font-medium px-1 text-right">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Blood Type Selector -->
                        <div class="space-y-4">
                            <label class="block text-sm font-bold text-on-surface-variant px-1">فصيلة الدم</label>
                            <div class="grid grid-cols-4 sm:grid-cols-8 gap-3">
                                @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $type)
                                <label class="cursor-pointer group">
                                    <input class="hidden peer" wire:model="blood_type" value="{{ $type }}" name="blood_type" type="radio" />
                                    <div class="h-14 flex items-center justify-center bg-surface-container-high rounded-xl text-lg font-bold peer-checked:bg-primary peer-checked:text-on-primary group-hover:bg-surface-variant transition-all">
                                        {{ $type }}
                                    </div>
                                </label>
                                @endforeach
                            </div>
                            @error('blood_type') <p class="mt-2 text-xs text-error font-medium px-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Location Selection -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-on-surface-variant px-1">المحافظة</label>
                                <div class="relative">
                                    <select wire:model.live="city" class="w-full px-5 py-4 bg-surface-container-highest border-none rounded-xl appearance-none focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all outline-none">
                                        @foreach(array_keys(App\Data\YemenGeography::get()) as $gov)
                                        <option value="{{ $gov }}">{{ $gov }}</option>
                                        @endforeach
                                    </select>
                                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant/50">expand_more</span>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-on-surface-variant px-1">المديرية</label>
                                <div class="relative">
                                    <select wire:model="district" class="w-full px-5 py-4 bg-surface-container-highest border-none rounded-xl appearance-none focus:bg-white focus:ring-2 focus:ring-primary/20 transition-all outline-none">
                                        @foreach(App\Data\YemenGeography::get()[$city] ?? [] as $dist)
                                        <option value="{{ $dist }}">{{ $dist }}</option>
                                        @endforeach
                                    </select>
                                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant/50">expand_more</span>
                                </div>
                            </div>
                        </div>

                        <!-- Availability Toggle -->
                        <div class="p-6 bg-surface-container-low rounded-2xl flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-secondary/10 rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined text-secondary" data-icon="event_available">event_available</span>
                                </div>
                                <div>
                                    <h4 class="font-bold">متاح للتبرع الآن</h4>
                                    <p class="text-xs text-on-surface-variant">سيظهر اسمك في نتائج البحث العاجلة</p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input wire:model="availability" class="sr-only peer" type="checkbox" value="" />
                                <div class="w-14 h-7 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:right-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-secondary"></div>
                            </label>
                        </div>

                        <!-- Form Submission -->
                        <div class="pt-4 overflow-hidden">
                            <input type="hidden" wire:model="latitude" id="lat">
                            <input type="hidden" wire:model="longitude" id="lng">

                            <div id="location-status" class="text-xs text-center mb-4 text-on-surface-variant hidden"></div>

                            <button type="button" onclick="getLocation()" id="location-btn" class="w-full mb-4 py-3 border-2 border-dashed border-primary/30 text-primary rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-primary/5 transition-all">
                                <span class="material-symbols-outlined">my_location</span>
                                تحديد موقعي التلقائي (اختياري)
                            </button>

                            <button class="w-full py-5 bg-gradient-to-r from-primary to-primary-container text-on-primary text-xl font-extrabold rounded-2xl shadow-2xl shadow-primary/30 transform hover:-translate-y-0.5 active:scale-95 transition-all" type="submit">
                                تأكيد تسجيل المتبرع
                            </button>
                            <p class="text-center text-xs text-on-surface-variant mt-6 px-4">
                                بالنقر على تأكيد، فإنك توافق على سياسة الخصوصية وشروط الاستخدام الخاصة بمنصة نبض الحياة.
                            </p>
                        </div>

                        <script>
                            function getLocation() {
                                const btn = document.getElementById('location-btn');
                                const status = document.getElementById('location-status');

                                status.classList.remove('hidden', 'text-secondary', 'text-error');
                                status.textContent = "جاري تفعيل الـ GPS وتحديد الموقع...";
                                btn.disabled = true;
                                btn.innerHTML = '<span class="material-symbols-outlined animate-spin">sync</span> جاري التحديد...';

                                const options = {
                                    enableHighAccuracy: true,
                                    timeout: 8000,
                                    maximumAge: 0
                                };

                                if (navigator.geolocation) {
                                    navigator.geolocation.getCurrentPosition(
                                        (position) => {
                                            const lat = position.coords.latitude;
                                            const lng = position.coords.longitude;

                                            @this.set('latitude', lat);
                                            @this.set('longitude', lng);

                                            status.textContent = "✅ تم تحديد موقعك بنجاح";
                                            status.classList.add('text-secondary');
                                            btn.classList.add('bg-secondary/10', 'border-secondary/30', 'text-secondary');
                                            btn.classList.remove('text-primary', 'border-primary/30');
                                            btn.innerHTML = '<span class="material-symbols-outlined">check_circle</span> تم تحديد الموقع بنجاح';
                                            btn.disabled = true;
                                            btn.style.cursor = "default";
                                        },
                                        (error) => {
                                            let errorMsg = "❌ تعذر الحصول على الموقع.";
                                            if (error.code === 1) errorMsg = "❌ يرجى السماح للمتصفح بالوصول للموقع (Permission Denied).";
                                            else if (error.code === 2) errorMsg = "❌ تعذر تحديد الموقع، تأكد من تشغيل الـ GPS.";
                                            else if (error.code === 3) errorMsg = "❌ انتهى الوقت، يرجى المحاولة مرة أخرى.";

                                            status.textContent = errorMsg;
                                            status.classList.add('text-error');
                                            btn.disabled = false;
                                            btn.innerHTML = '<span class="material-symbols-outlined">my_location</span> حاول مرة أخرى';
                                        },
                                        options
                                    );
                                } else {
                                    status.textContent = "المتصفح لا يدعم تحديد الموقع";
                                    btn.disabled = false;
                                }
                            }
                        </script>
                    </form>
                </div>
            </div>
        </div>

    </main>
</div>