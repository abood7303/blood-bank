<x-layouts.app>
    <main class="mt-20">

        <!-- Hero Section -->
        <section class="mb-20 text-center md:text-right mr-10">
            <h1 class="font-headline text-5xl md:text-7xl font-extrabold text-on-surface tracking-tight mb-6">دعنا <span class="text-primary italic">نتواصل</span></h1>
            <p class="text-on-surface-variant text-lg md:text-xl max-w-2xl leading-relaxed">فريق نبض الحياة هنا للإجابة على تساؤلاتكم. سواء كنت متبرعاً، محتاجاً، أو شريكاً محتملاً، يسعدنا سماع صوتك.</p>
        </section>

        <!-- Main Content Bento Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Contact Info Column -->
            <div class="lg:col-span-4 space-y-8">
                <div class="bg-surface-container-low p-8 rounded-xl space-y-6">
                    <h3 class="font-headline text-2xl font-bold text-on-surface">معلومات التواصل</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 group">
                            <div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined">mail</span>
                            </div>
                            <div>
                                <p class="text-xs text-on-surface-variant font-semibold">بريدنا الإلكتروني</p>
                                <p class="font-medium text-on-surface">hello@vitalpulse.ye</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined">call</span>
                            </div>
                            <div>
                                <p class="text-xs text-on-surface-variant font-semibold">رقم التواصل</p>
                                <p class="font-medium text-on-surface" dir="ltr">+967 770 000 000</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <div class="w-12 h-12 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-sm group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined">location_on</span>
                            </div>
                            <div>
                                <p class="text-xs text-on-surface-variant font-semibold">المقر الرئيسي</p>
                                <p class="font-medium text-on-surface">شارع حدة، صنعاء، اليمن</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative overflow-hidden rounded-xl h-64 bg-surface-container-highest group">
                    <img alt="Map location" class="w-full h-full object-cover grayscale opacity-50 group-hover:grayscale-0 group-hover:scale-105 transition-all duration-700" data-alt="Minimalist abstract map of a city with elegant red markers indicating office location in a soft clean aesthetic" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBy0XnIR9Hj-HxdCwbJ8yV8eXu-7Wbhc5G6am_r5LxdDMmpz_-BIiXM70orGot-0yr0cZTzapRKm_X8ZxY5xQGUm8A19QgM86p1zYMnh3bF41HwNqtfsDwjRiJqb6WtzyT7M4-tATVIc-54YNa1blcmLGo_S48a4-A-oMXkMz24fkxKQVUS6VWWNpJpgxQnQrXdiOSpvyWSyAQM4Frp33dH32CT-H2O36DDvaDmhZKTRY9bYY3QifuhaAZwZ8u-yGoFWXj36FlxT4g" />
                    <div class="absolute inset-0 bg-gradient-to-t from-on-surface/40 to-transparent"></div>
                    <div class="absolute bottom-6 right-6">
                        <span class="px-4 py-2 bg-white rounded-full text-xs font-bold shadow-lg">تفضل بزيارتنا</span>
                    </div>
                </div>
            </div>

            <!-- Contact Form Column -->
            <div class="lg:col-span-8 bg-surface-container-lowest editorial-shadow rounded-xl p-8 md:p-12">
                @if(session('success'))
                <div class="mb-6 bg-secondary-container/30 text-secondary px-6 py-4 rounded-xl font-bold flex items-center gap-3">
                    <span class="material-symbols-outlined">check_circle</span>
                    {{ session('success') }}
                </div>
                @endif
                <form method="POST" action="{{ route('contact.submit') }}" class="space-y-8">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-on-surface-variant mr-1" for="name">الاسم الكامل</label>
                            <input class="w-full px-6 py-4 bg-surface-container-highest border-none rounded-lg focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all outline-none text-on-surface" id="name" name="name" required placeholder="أدخل اسمك هنا" type="text" />
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-on-surface-variant mr-1" for="email">البريد الإلكتروني</label>
                            <input class="w-full px-6 py-4 bg-surface-container-highest border-none rounded-lg focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all outline-none text-on-surface" id="email" name="email" required placeholder="example@vitalpulse.ye" type="email" />
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-on-surface-variant mr-1" for="subject">الموضوع</label>
                        <select class="w-full px-6 py-4 bg-surface-container-highest border-none rounded-lg focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all outline-none text-on-surface appearance-none" id="subject" name="subject">
                            <option>استفسار عام</option>
                            <option>طلب تبرع طارئ</option>
                            <option>تنسيق حملة تبرع</option>
                            <option>مشكلة تقنية</option>
                            <option>أخرى</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-on-surface-variant mr-1" for="message">رسالتك</label>
                        <textarea class="w-full px-6 py-4 bg-surface-container-highest border-none rounded-lg focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all outline-none text-on-surface resize-none" id="message" name="message" required placeholder="كيف يمكننا مساعدتك اليوم؟" rows="5"></textarea>
                    </div>
                    <div class="flex flex-col md:flex-row items-center justify-between gap-6 pt-4">
                        <p class="text-xs text-on-surface-variant max-w-xs text-center md:text-right">بالنقر على إرسال، فإنك توافق على سياسة الخصوصية الخاصة بنا وكيفية معالجة بياناتك.</p>
                        <button class="w-full md:w-auto px-12 py-4 bg-gradient-to-r from-primary to-primary-container text-on-primary font-bold rounded-lg shadow-xl hover:shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all" type="submit">
                            إرسال الرسالة
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- FAQ Teaser Section -->
        <section class="mt-24 bg-surface-container-low rounded-2xl p-12 text-center overflow-hidden relative">
            <div class="relative z-10">
                <h2 class="font-headline text-3xl font-bold text-on-surface mb-4">هل لديك أسئلة سريعة؟</h2>
                <p class="text-on-surface-variant mb-8 max-w-xl mx-auto">قد تجد إجابتك في قسم الأسئلة الشائعة حول شروط التبرع ومراكزنا.</p>
                <a class="inline-flex items-center gap-2 text-primary font-bold hover:underline underline-offset-8 transition-all" href="#">
                    تصفح الأسئلة الشائعة
                    <span class="material-symbols-outlined rotate-180">arrow_right_alt</span>
                </a>
            </div>
            <!-- Decorative Element -->
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-secondary/5 rounded-full blur-3xl"></div>
        </section>

    </main>
</x-layouts.app>