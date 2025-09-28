<div class="lg:w-1/2 relative overflow-hidden">
    <!-- Slides -->
    <div class="relative h-full">
        <!-- Slide 1 -->
        <div :class="currentSlide === 0 ? 'active' : (currentSlide > 0 ? 'prev' : 'next')"
             class="slide absolute inset-0 slider-bg-1 flex flex-col justify-between p-8 lg:p-12 text-white">
            <div class="flex items-center space-x-2">
                <div
                    class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <span class="text-white font-bold text-xl">A</span>
                </div>
                <span class="text-white font-semibold text-2xl">آنالوگ</span>
            </div>

            <div class="space-y-6">
                <h1 class="text-4xl lg:text-5xl font-bold leading-tight">
                    Capturing Moments<br>
                    <span class="text-purple-200">Creating Memories</span>
                </h1>
                <p class="text-purple-100 text-lg lg:text-xl opacity-90 max-w-md">
                    Join our community and start your creative journey with thousands of creators
                    worldwide
                </p>
            </div>
        </div>

        <!-- Slide 2 -->
        <div :class="currentSlide === 1 ? 'active' : (currentSlide > 1 ? 'prev' : 'next')"
             class="slide absolute inset-0 slider-bg-2 flex flex-col justify-between p-8 lg:p-12 text-white">
            <div class="flex items-center space-x-2">
                <div
                    class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <span class="text-white font-bold text-xl">A</span>
                </div>
                <span class="text-white font-semibold text-2xl">آنالوگ</span>
            </div>

            <div class="space-y-6">
                <h1 class="text-4xl lg:text-5xl font-bold leading-tight">
                    Share Your<br>
                    <span class="text-pink-200">Creative Vision</span>
                </h1>
                <p class="text-pink-100 text-lg lg:text-xl opacity-90 max-w-md">
                    Connect with like-minded individuals and showcase your artistic talents to the world
                </p>
            </div>
        </div>

        <!-- Slide 3 -->
        <div :class="currentSlide === 2 ? 'active' : (currentSlide > 2 ? 'prev' : 'next')"
             class="slide absolute inset-0 slider-bg-3 flex flex-col justify-between p-8 lg:p-12 text-white">
            <div class="flex items-center space-x-2">
                <div
                    class="w-10 h-10 bg-white bg-opacity-20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <span class="text-white font-bold text-xl">A</span>
                </div>
                <span class="text-white font-semibold text-2xl">آنالوگ</span>
            </div>

            <div class="space-y-6">
                <h1 class="text-4xl lg:text-5xl font-bold leading-tight">
                    Build Your<br>
                    <span class="text-blue-200">Digital Portfolio</span>
                </h1>
                <p class="text-blue-100 text-lg lg:text-xl opacity-90 max-w-md">
                    Professional tools and features to help you grow your brand and reach new audiences
                </p>
            </div>
        </div>
    </div>

    <!-- Slider Controls -->
    <div class="absolute bottom-8 left-8 lg:left-12 flex items-center space-x-4">
        <!-- Indicators -->
        <div class="flex space-x-2">
            <template x-for="(slide, index) in slides" :key="index">
                <button
                    @click="goToSlide(index)"
                    :class="currentSlide === index ? 'bg-white' : 'bg-white bg-opacity-40'"
                    class="w-3 h-3 rounded-full transition-all duration-300 hover:bg-opacity-70"
                ></button>
            </template>
        </div>

        <!-- Navigation buttons -->
        <div class="flex space-x-2">
            <button @click="prevSlide()"
                    class="w-10 h-10 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-full flex items-center justify-center transition-all duration-200 backdrop-blur-sm">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button @click="nextSlide()"
                    class="w-10 h-10 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-full flex items-center justify-center transition-all duration-200 backdrop-blur-sm">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>
    </div>
</div>
