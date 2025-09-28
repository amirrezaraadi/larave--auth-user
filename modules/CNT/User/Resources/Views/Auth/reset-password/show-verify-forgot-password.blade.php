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
        class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white overflow-hidden max-h-[700px] flex items-center justify-center p-4"
        dir="ltr">
        <div class="w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-800"
             x-data="accountForm()">
            <div class="flex flex-col lg:flex-row min-h-[500px]">

                <div class="lg:w-full p-6 lg:p-12 flex flex-col justify-center bg-gray-100 dark:bg-gray-900" dir="rtl">
                    <div class="max-w-md mx-auto w-full">
                        <!-- Header -->
                        <div class="mb-8">
                            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3"> بازنشانی رمز </h2>
                        </div>
                            @if(filter_var($type, FILTER_VALIDATE_EMAIL))
                                <p class="text-gray-600 dark:text-gray-300 items-center text-center">
                                    رمز عبور جدید به آدرس ایمیل
                                    <span
                                        class="text-blue-600 dark:text-blue-400 hover:text-purple-500 dark:hover:text-purple-300 transition-colors font-medium">
                                        {{ $type }}
                                    </span>
                                    ارسال شد. لطفاً با استفاده از رمز عبور جدید وارد حساب کاربری خود شوید.
                                </p>
                            @else
                                <p class="text-gray-600 dark:text-gray-300 items-center text-center">
                                    رمز عبور جدید به شماره تلفن همراه
                                    <span
                                        class="text-blue-600 dark:text-blue-400 hover:text-purple-500 dark:hover:text-purple-300 transition-colors font-medium">
                                        {{ $type }}
                                    </span>
                                    ارسال شد. لطفاً با استفاده از رمز عبور جدید وارد حساب کاربری خود شوید.
                                </p>
                            @endif
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection

