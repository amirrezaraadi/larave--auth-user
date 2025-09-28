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
                <!-- Left Panel - Hero Slider Section -->
                {{-- @include("User::Auth.slider") --}}

                <!-- Right Panel - Form Section -->
                <div class="lg:w-full p-6 lg:p-12 flex flex-col justify-center bg-gray-100 dark:bg-gray-900" dir="rtl">
                    <div class="max-w-md mx-auto w-full">
                        <!-- Header -->
                        <div class="mb-8">
                            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">  بازنشانی رمز عبور </h2>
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
                        <form action="{{ route('auth.forgot-password')  }}" method="post" class="space-y-5">
                            @csrf
                            <x-auth.text-form type="text" name="email_or_mobile" placeholder="ایمیل یا شماره موبایل"/>
                            <div class="my-5">
                                <a href="{{ route('auth.login')  }}"
                                   class="dark:text-gray-200 text-gray-900 hover:text-gray-500 ">
                                   بازگشت به صفحه ورود
                                </a>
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

