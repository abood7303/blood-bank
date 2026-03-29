<div wire:poll.15s>
    <!-- Bento Stats Section -->
    <section class="py-24 bg-surface-container-low">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold mb-4">أرقام تصنع الفرق</h2>
                <p class="text-on-surface-variant max-w-xl mx-auto">نحن نؤمن بأن كل قطرة دم هي قصة نجاح جديدة. تتبع معنا الأثر الذي نحدثه سوياً في مجتمعنا اليمني.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Total Donors Card -->
                <div class="md:col-span-2 bg-surface-container-lowest p-8 rounded-3xl flex flex-col justify-between hover:shadow-lg transition-all border border-transparent hover:border-outline-variant/20">
                    <span class="material-symbols-outlined text-4xl text-primary mb-6">group</span>
                    <div>
                        <p class="text-5xl font-extrabold mb-2">{{ $totalDonors }}</p>
                        <p class="text-lg text-on-surface-variant font-medium">متبرع مسجل</p>
                    </div>
                </div>

                <!-- Active Requests Card -->
                <div class="bg-primary text-on-primary p-8 rounded-3xl flex flex-col justify-between hover:scale-[1.02] transition-all">
                    <span class="material-symbols-outlined text-4xl mb-6">medical_services</span>
                    <div>
                        <p class="text-4xl font-bold mb-2">890</p>
                        <p class="opacity-80">طلب نشط حالياً</p>
                    </div>
                </div>

                <!-- Free Forever Card -->
                <div class="bg-secondary text-on-secondary p-8 rounded-3xl flex flex-col justify-between hover:scale-[1.02] transition-all">
                    <span class="material-symbols-outlined text-4xl mb-6">verified_user</span>
                    <div>
                        <p class="text-4xl font-bold mb-2">100%</p>
                        <p class="opacity-80">مجاني للأبد</p>
                    </div>
                </div>

                <!-- Coverage Info Card -->
                <div class="md:col-span-4 bg-surface-container-lowest p-10 rounded-3xl flex flex-col md:flex-row items-center justify-between gap-8 border border-outline-variant/10">
                    <div class="max-w-md">
                        <h3 class="text-2xl font-bold mb-3">تغطية شاملة لجميع المحافظات</h3>
                        <p class="text-on-surface-variant">نعمل في صنعاء، عدن، تعز، وجميع المدن اليمنية لضمان وصول المساعدة في أسرع وقت ممكن.</p>
                    </div>
                    <div class="flex -space-x-4 rtl:space-x-reverse">
                        <img class="w-14 h-14 rounded-full border-4 border-surface-container-lowest object-cover" data-alt="Portrait of a smiling young Yemeni man representing a donor profile" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAM9WD2-rufNoUKYjaEkvgCBX5ARfLrNMgltvGk4R1xFIXtyeTt_dKrcNrcNny5dsy3SEVF_skiy7tDUId6WDGlnuBNEjvj11B_7dXKEHP89Zd2es7CIUKzAxqg4l5Tb5l-7w1SO_rRcdKy9uGP44Lq2LjXeGtYuAQudUcGrVjvwu1rTYafYKt5-_NNYdKXMRtMiwNr9lXZbw_klQYOpgNZQ6euR1pITYy2mDBz_OyBw837oP9QDDI0aofaw0Pe2zVgpDvzKzhd0Mc" />
                        <img class="w-14 h-14 rounded-full border-4 border-surface-container-lowest object-cover" data-alt="Portrait of a smiling young Yemeni woman representing a healthcare volunteer" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAg0xceGF-vlCxPmtTo5JK5Pcmvgc04R7B4hq_PF0k3tA0O9pqTiTss_EOpercHQvBp3pul3VghinEy1H42O20wz6V0X_QO2rYmK3LVxKY9a_MlyuBm7N0AOjvpP3u1_JbOBhHSVOyWF2_X2VSfoJ-lCF7FjVeO35xejY66dcPwHtsB64b0cOHJ6aJYFDbEtv4eDREgVDZUJyaDtPGNus6gbCVYMeZVI2oHRsJPFl3OptzRhFAi8p1BeQ1KDjVWG05_sRkqkfsou2I" />
                        <img class="w-14 h-14 rounded-full border-4 border-surface-container-lowest object-cover" data-alt="Portrait of an elderly man with a kind expression representing the community" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCBzl2Yxlnr1ucU38AKyaNSlQquEC9aZqMR6r6G0qMQ-0OYDXrvx6cJGx2UUbht9yMEFHr6tsxUbz33wdUV2-1EFJ2Vuu-vvtuLmn_zzLJ_4-6PTIew-sAVXMSHK95gkgPrn_y0CgqDRBxfl8-5M-FzyXoSyUxNtG1K1lS1x3nROvkgmu3tAfqeiFMztElSeeo-xF2nCXCk5cCXINj3mSM_4lojrglkUsbVPVnSErR5fjEBx9GpJ5IoWqYgbVymFJ9P58muGzDmywM" />
                        <div class="w-14 h-14 rounded-full border-4 border-surface-container-lowest bg-primary-container text-on-primary-container flex items-center justify-center font-bold text-sm">+2k</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>