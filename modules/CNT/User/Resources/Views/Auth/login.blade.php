@extends('Front::Layouts.main')
@section('link')
    <script src="https://cdn.tailwindcss.com"></script>
@endsection

@section('css')
    <style>
        .slider-bg-1 {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.8), rgba(99, 102, 241, 0.8)),
            url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><polygon fill="%234C1D95" points="0,600 300,200 600,350 900,150 1200,400 1200,600"/><polygon fill="%236366F1" points="0,600 200,300 500,450 800,250 1200,450 1200,600"/></svg>');
            background-size: cover;
            background-position: center;
        }

        .slider-bg-2 {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.8), rgba(168, 85, 247, 0.8)),
            url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><polygon fill="%23BE185D" points="0,600 400,150 700,300 1000,100 1200,350 1200,600"/><polygon fill="%23A855F7" points="0,600 250,250 550,400 850,180 1200,420 1200,600"/></svg>');
            background-size: cover;
            background-position: center;
        }

        .slider-bg-3 {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.8), rgba(16, 185, 129, 0.8)),
            url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><polygon fill="%23059669" points="0,600 350,180 650,320 950,120 1200,380 1200,600"/><polygon fill="%232563EB" points="0,600 180,280 480,430 780,210 1200,460 1200,600"/></svg>');
            background-size: cover;
            background-position: center;
        }

        .slide {
            transition: transform 0.5s ease-in-out, opacity 0.5s ease-in-out;
        }

        .slide.active {
            opacity: 1;
            transform: translateX(0);
        }

        .slide.prev {
            opacity: 0;
            transform: translateX(-100%);
        }

        .slide.next {
            opacity: 0;
            transform: translateX(100%);
        }
    </style>
@endsection

@section('front-main')
    <section
        class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white overflow-hidden min-h-[810px] flex items-center justify-center p-4"
        dir="ltr">
        <div class="w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-800"
             x-data="accountForm()">
            <div class="flex flex-col lg:flex-row min-h-[700px]">
              <!-- Right Panel - Form Section -->
                <div class="lg:w-full p-6 lg:p-12 flex flex-col justify-center bg-gray-100 dark:bg-gray-900" dir="rtl">
                    <div class="max-w-md mx-auto w-full">
                        <!-- Header -->
                        <div class="mb-8">
                            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3"> ورود کاربران </h2>
                            <p class="text-gray-500 dark:text-gray-400 text-lg">

                                <a href="{{ route('auth.show-register')  }}"
                                   class="text-blue-600 dark:text-blue-400 hover:text-purple-500 dark:hover:text-purple-300
                                   transition-colors font-medium">
                                    <span class="mx-1 font-bold text-sm">
                                         ثبت‌نام نکرده‌اید؟
                                     </span>
                                </a>

                            </p>
                        </div>

                        <!-- Form -->
                        <form action="{{ route('auth.login')  }}" method="post" class="space-y-5">
                            @csrf
                            <x-auth.text-form type="text" name="email_or_mobile" placeholder="ایمیل یا شماره موبایل"/>
                            <x-auth.text-form type="password" name="password" placeholder="رمز"/>
                            <div class="my-5">
                                <a href="{{ route('auth.show-forget-password')  }}"
                                   class="dark:text-gray-200 text-gray-900 hover:text-gray-500 ">
                                    رمز عبور را فراموش کرده‌ام !
                                </a>
                            </div>
                            <div class="flex items-start space-x-3">
                                <x-icons.check/>
                                <div class="text-gray-500 dark:text-gray-400 leading-relaxed">
                                    ورود/ثبت‌نام شما به معنای پذیرش
                                    <a href="{{ route('front.rules-and-regulations')  }}"
                                       class="text-blue-600 dark:text-blue-400 hover:text-purple-500 dark:hover:text-purple-300 transition-colors font-medium">
                                        <span class="mx-1 font-bold text-lg">قوانین</span>
                                    </a>
                                    میباشد
                                </div>
                            </div>

                            <button
                                type="submit"
                                :disabled="isLoading"
                                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-purple-700 hover:to-purple-800 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold py-4 px-6 rounded-xl transition-all duration-200 flex items-center justify-center space-x-2 text-lg shadow-lg hover:shadow-xl"
                            >
                            <span x-show="isLoading" class="animate-spin">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </span>
                                <span x-text="isLoading ? 'ادامه ...' : 'ادامه'"></span>
                            </button>

                            <div class="relative my-8">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-300 dark:border-gray-700"></div>
                                </div>
                                <div class="relative flex justify-center text-sm">
                                    <span
                                        class="px-4 bg-white dark:bg-gray-900 text-gray-500 dark:text-gray-400 text-lg">or</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Social Buttons -->
                                <button type="button"
                                        class="flex items-center justify-center px-6 py-4 border border-gray-300 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-800 transition-all duration-200 font-medium">
                                    <svg class="w-6 h-6 mr-3" viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                              d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                        <path fill="currentColor"
                                              d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                        <path fill="currentColor"
                                              d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                        <path fill="currentColor"
                                              d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                    </svg>
                                    <span>Google</span>
                                </button>
                                <button type="button"
                                        class="flex items-center justify-center px-6 py-4 border border-gray-300 dark:border-gray-700 rounded-xl text-gray-900 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-800 transition-all duration-200 font-medium">
                                    <img src="{{ asset('icons/github-mark.png') }}" class="w-6 h-6 mr-3 dark:hidden"
                                         alt="GitHub">
                                    <img src="{{ asset('icons/github-mark-white.png') }}"
                                         class="w-6 h-6 mr-3 hidden dark:block" alt="GitHub">
                                    <span>GitHub</span>
                                </button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function accountForm() {
                return {
                    showPassword: false,
                    isLoading: false,
                    currentSlide: 0,
                    slides: ['slide1', 'slide2', 'slide3'],
                    autoSlideInterval: null,

                    init() {
                        this.startAutoSlide();
                    },

                    startAutoSlide() {
                        this.autoSlideInterval = setInterval(() => {
                            this.nextSlide();
                        }, 5000);
                    },

                    stopAutoSlide() {
                        if (this.autoSlideInterval) {
                            clearInterval(this.autoSlideInterval);
                        }
                    },

                    goToSlide(index) {
                        this.currentSlide = index;
                        this.stopAutoSlide();
                        setTimeout(() => this.startAutoSlide(), 1000);
                    },

                    nextSlide() {
                        this.currentSlide = (this.currentSlide + 1) % this.slides.length;
                    },

                    prevSlide() {
                        this.currentSlide = this.currentSlide === 0 ? this.slides.length - 1 : this.currentSlide - 1;
                    },

                    submitForm() {
                        this.isLoading = true;
                        setTimeout(() => {
                            alert('Account created successfully! (Demo)');
                            this.isLoading = false;
                        }, 2000);
                    }
                }
            }
        </script>
    </section>
@endsection

