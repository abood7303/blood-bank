<x-layouts.app>
    <main class="">

        <!-- Hero Section -->
        <section class="relative min-h-[870px] flex overflow-hidden bg-surface">
            <div class="absolute inset-0 z-0 opacity-10 pointer-events-none">
                <div class="absolute top-20 left-10 w-64 h-64 bg-primary rounded-full blur-[120px]"></div>
                <div class="absolute bottom-20 right-10 w-96 h-96 bg-secondary rounded-full blur-[150px]"></div>
            </div>
            <div class="container mx-auto px-6 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 text-right">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-error-container text-on-error-container text-xs font-bold mb-6">
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">emergency_home</span>
                        حالة طارئة: مطلوب متبرعين فصيلة O- في صنعاء
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-extrabold text-on-surface leading-tight mb-6">
                        تبرع بالدم <br />
                        <span class="text-primary bg-clip-text">وأنقذ حياة</span>
                    </h1>
                    <p class="text-xl text-on-surface-variant max-w-2xl mb-10 leading-relaxed">
                        منصة نبض الحياة هي المبادرة الرقمية الأولى في اليمن لربط المتبرعين بالمحتاجين. خطوة بسيطة منك قد تكون الأمل الأخير لغيرك.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('donate') }}" class="bg-gradient-to-br from-primary to-primary-container text-on-primary text-lg px-10 py-4 rounded-xl font-bold shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all flex items-center gap-3">
                            <span class="material-symbols-outlined">favorite</span>
                            سجل كمتبرع الآن
                        </a>
                        <a href="{{ route('find-donor') }}" class="bg-surface-container-high text-primary text-lg px-10 py-4 rounded-xl font-bold hover:bg-surface-container-highest transition-all flex items-center gap-3">
                            <span class="material-symbols-outlined">search</span>
                            ابحث عن متبرع
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 relative">
                    <div class="relative w-full aspect-square rounded-[3rem] overflow-hidden shadow-2xl rotate-3 hover:rotate-0 transition-transform duration-500">
                        <img class="w-full h-full object-cover" data-alt="Modern healthcare interior with soft lighting, clinical equipment, and a warm compassionate atmosphere for blood donation services" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDh-9WEhG__oAqIZ9HfepAK6n-fkZXDggUMyqgPWcUtnFB3HTk1Yhc7FWBu4-k9xji0XZNC7j7ktYZZ2kbdzeDwXamZETo3KWDTjQW97Kjo8q6Qk5toUMNmCqugwoPSwte4Zg-MhBPgOhaEY1Ye5x3EGMyon0jNkWacgyOboRarHbfMx9S9fhrFXMdDeAxiNX_34djQx6t29cVUWDSEQCPFGNf5gkg28V7O4L0-hsMJO6ThnYPkZ_hYA4piFhMVrS2AqLaHYNpebdo" />
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/40 to-transparent"></div>
                    </div>
                    <!-- Floating Stat Card -->
                    <div class="absolute -bottom-6 -right-6 bg-surface-container-lowest p-6 rounded-2xl shadow-xl flex items-center gap-4 border border-outline-variant/10">
                        <div class="w-12 h-12 bg-secondary/10 text-secondary rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">ecg_heart</span>
                        </div>
                        <div>
                            <p class="text-sm text-on-surface-variant">تم إنقاذ أكثر من</p>
                            <p class="text-2xl font-bold text-on-surface">1,240 حياة</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <livewire:home-stats />

        <!-- Information/Features Section -->
        <section class="py-24 bg-surface">
            <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <div class="order-2 lg:order-1">
                    <div class="grid grid-cols-1 gap-12">
                        <div class="flex gap-6 items-start">
                            <div class="w-14 h-14 shrink-0 bg-primary-container/20 text-primary rounded-2xl flex items-center justify-center">
                                <span class="material-symbols-outlined">speed</span>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">سرعة الاستجابة</h4>
                                <p class="text-on-surface-variant">نظام تنبيهات ذكي يرسل طلبات الاستغاثة للمتبرعين القريبين جغرافياً من الحالة فوراً.</p>
                            </div>
                        </div>
                        <div class="flex gap-6 items-start">
                            <div class="w-14 h-14 shrink-0 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center">
                                <span class="material-symbols-outlined">security</span>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">خصوصية تامة</h4>
                                <p class="text-on-surface-variant">بياناتك الشخصية في أمان. نحن نقوم بدور الوسيط الآمن بينك وبين من يحتاج المساعدة.</p>
                            </div>
                        </div>
                        <div class="flex gap-6 items-start">
                            <div class="w-14 h-14 shrink-0 bg-tertiary/10 text-tertiary rounded-2xl flex items-center justify-center">
                                <span class="material-symbols-outlined">history_edu</span>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold mb-2">سجل تبرعاتك</h4>
                                <p class="text-on-surface-variant">تابع تاريخ تبرعاتك واحصل على شارات تقديرية ومواعيد تذكير للتبرع القادم.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <h2 class="text-4xl font-bold mb-6 leading-tight">لماذا منصة نبض الحياة؟</h2>
                    <p class="text-on-surface-variant text-lg mb-8">
                        في ظل الظروف الراهنة التي يمر بها اليمن، يصبح الحصول على متبرع بالدم في الوقت المناسب تحدياً كبيراً. هدفنا هو إلغاء هذا التحدي عبر التكنولوجيا.
                    </p>
                    <div class="bg-surface-container-low p-8 rounded-3xl border-r-4 border-primary">
                        <p class="italic text-lg text-on-surface leading-relaxed">
                            "التبرع بالدم ليس مجرد إجراء طبي، بل هو أرقى أنواع التكافل الاجتماعي الذي يتميز به الشعب اليمني."
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-24 container mx-auto px-6">
            <div class="bg-zinc-900 rounded-[3rem] p-12 lg:p-20 relative overflow-hidden text-center text-white">
                <div class="absolute inset-0 opacity-20">
                    <img class="w-full h-full object-cover grayscale" data-alt="Abstract medical background with red and white lighting and microscopic patterns, representing life and vitality" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC6SnqVy9BLmYWHnojUH7Lx5j5p-LX8TQtAUzAgiEk0uJLdWkvnFP-laIJHJW6SzoCs3V2foAlLZZ6bdmC997lBiIzq3jsPDEUlkmnM6gmcYOVB44hGs5d5kquRZ5PZ56FEJ8WVLH9ALWsU2FdqRraHk9fSD1vpTOPDbssM0TVLwhodna0464hzhUBGsNEIx9B5FFsF9WtvfC2pxFOEK5q-YCsPrFh5wHC54J2WJIud5sHCpG0T1mcF-GhOw0LbVvVQv9Z9NfpNAM0" />
                </div>
                <div class="relative z-10">
                    <h2 class="text-4xl lg:text-5xl font-extrabold mb-8">هل أنت مستعد لتكون بطلاً؟</h2>
                    <p class="text-xl opacity-80 max-w-2xl mx-auto mb-12">
                        انضم إلى آلاف المتبرعين في اليمن وكن سبباً في حياة شخص آخر اليوم. التسجيل لن يستغرق أكثر من دقيقتين.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-6 justify-center">
                        <a href="{{ route('donate') }}" class="bg-primary text-white text-lg px-12 py-5 rounded-xl font-bold hover:brightness-125 transition-all shadow-2xl">
                            سجل الآن كمتبرع
                        </a>
                        <a href="{{ route('contact') }}" class="bg-white/10 backdrop-blur-md text-white border border-white/20 text-lg px-12 py-5 rounded-xl font-bold hover:bg-white/20 transition-all">
                            تواصل مع الدعم
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>
</x-layouts.app>