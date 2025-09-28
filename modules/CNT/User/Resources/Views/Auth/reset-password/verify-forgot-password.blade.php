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

                <div class="lg:w-full p-6 lg:p-12 flex flex-col justify-center bg-gray-100 dark:bg-gray-900" dir="rtl">
                    <div class="max-w-md mx-auto w-full">
                        <!-- Header -->
                        <div class="mb-8">
                            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">احراز هویت </h2>
                        </div>
                        @if(filter_var($type, FILTER_VALIDATE_EMAIL))
                            <p class="text-gray-600 dark:text-gray-300 items-center  text-center">
                                کد تأیید به ایمیل <span class="text-blue-600 dark:text-blue-400 hover:text-purple-500 dark:hover:text-purple-300
                                        transition-colors font-medium">{{ $type }}</span> ارسال شد.
                            </p>
                        @else
                            <p class="text-gray-600 dark:text-gray-300 items-center  text-center">
                                کد تأیید به شماره موبایل <span class="text-blue-600 dark:text-blue-400 hover:text-purple-500 dark:hover:text-purple-300
                                        transition-colors font-medium">{{ $type }}</span> ارسال شد.
                            </p>
                        @endif
                        <form action="{{ route('auth.verify',$key)  }}" method="post"
                              class="space-y-2  dark:hover:text-sky-300 hover:text-sky-500">
                            @csrf
                            <x-auth.text-form type="text" name="code" placeholder="123456" autofocus/>
                            <x-auth.text-form type="hidden" name="key" placeholder="key" value="{{ $key  }}"/>
                            <div class="my-5">
                                <button type="button"
                                        onclick="document.getElementById('resendForm').submit()"
                                        class="text-blue-600 hover:text-blue-800">
                                    ارسال دوباره کد
                                </button>
                            </div>
                            <div class="flex items-start space-x-3 my-5">
                                <x-icons.check/>
                                <div class="text-gray-500 dark:text-gray-400 leading-relaxed">
                                    ورود/ثبت‌نام شما به معنای پذیرش
                                    <a href="{{ route('front.rules-and-regulations')  }}"
                                       class="text-blue-600 dark:text-blue-400 hover:text-purple-500 dark:hover:text-purple-300
                                        transition-colors font-medium">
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
                                <span class="dark:text-white text-gray-700 ">ادامه دادن</span>
                            </button>
                        </form>
                        <form id="resendForm" action="{{ route('auth.resend-code') }}" method="post" class="hidden">
                            @csrf
                            <input type="hidden" name="email_or_mobile" value="{{ $type }}">
                            <input type="hidden" name="key" value="{{ $key }}">
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection

