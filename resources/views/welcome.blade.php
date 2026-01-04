<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XYZ School & College - স্বাগতম</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Noto Sans Bengali', sans-serif;
        }
        .slide {
            display: none;
            animation: fadeIn 0.5s;
        }
        .slide.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes scroll {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
        .ticker {
            display: inline-block;
            white-space: nowrap;
            animation: scroll 20s linear infinite;
        }
    </style>
</head>
<body class="bg-white">

    <!-- Top Info Bar -->
    <div class="bg-[#006A4E] text-white py-2 px-4 text-xs">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center gap-4">
            <div class="flex-1 overflow-hidden">
                <div class="ticker">
                    <span>মাধ্যমিক শিক্ষা বোর্ড জামালপুরের অধীনস্থ প্রতিষ্ঠান এবং একটি বেসরকারি শিক্ষা প্রতিষ্ঠান।</span>
                    <span class="mx-4">★</span>
                    <span>২০২৬ সালের এসএসসি পরীক্ষার্থীদের জন্য বিশেষ নোটিশ।</span>
                    <span class="mx-4">★</span>
                    <span>নতুন শিক্ষাবর্ষে ভর্তি চলছে।</span>
                    <span class="mx-4">★</span>
                </div>
            </div>
            <div class="flex-shrink-0 flex items-center gap-4">
                <span>EIIN No: <strong>123354</strong></span>
                <span>School code: <strong>123456</strong></span>
                <span>Reg. No: <strong>12334455617</strong></span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <!-- Main Header -->
            <div class="flex justify-between items-center">
                <!-- Logo and Name -->
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('Alphainno LMS.png') }}" alt="Alpha LMS" class="h-12 w-auto object-contain cursor-pointer hover:opacity-80 transition">
                    </a>
                </div>

                <!-- Navigation -->
                <nav class="hidden md:flex items-center gap-6">
                    <a href="{{ url('/') }}" class="bg-[#006A4E] text-white px-4 py-2 rounded-md text-sm font-medium">প্রচ্ছদ</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">পরিচিতি</a>
                    <a href="{{ route('courses') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">কোর্স</a>
                    <a href="{{ route('teachers') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">শিক্ষক</a>
                    <a href="{{ route('students') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">শিক্ষার্থী</a>
                    <a href="{{ route('results') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">পরীক্ষার ফলাফল</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">যোগাযোগ</a>
                </nav>

                <!-- Login/Dashboard Button -->
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-[#006A4E] text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-[#005a42] transition">
                        View Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-[#006A4E] text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-[#005a42] transition">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Slider -->
    <section class="relative">
        <div class="relative h-[420px] md:h-[520px] overflow-hidden">
            <!-- Slide 1 -->
            <div class="slide active absolute inset-0 w-full h-full">
                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=1920" alt="Students" class="w-full h-full object-cover brightness-75">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                    <div class="text-center text-white">
                        <h2 class="text-4xl md:text-5xl font-bold mb-2">স্বাগতম এক্সওয়াইজেডস স্কুল এন্ড</h2>
                        <h3 class="text-3xl md:text-4xl font-bold">কলেজে এর পক্ষ থেকে!</h3>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="slide absolute inset-0 w-full h-full">
                <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?w=1920" alt="Campus" class="w-full h-full object-cover brightness-75">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                    <div class="text-center text-white">
                        <h2 class="text-4xl md:text-5xl font-bold mb-2">শিক্ষার আলোয় আলোকিত</h2>
                        <h3 class="text-3xl md:text-4xl font-bold">ভবিষ্যৎ প্রজন্ম</h3>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="slide absolute inset-0 w-full h-full">
                <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=1920" alt="Learning" class="w-full h-full object-cover brightness-75">
                <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                    <div class="text-center text-white">
                        <h2 class="text-4xl md:text-5xl font-bold mb-2">মানসম্মত শিক্ষা</h2>
                        <h3 class="text-3xl md:text-4xl font-bold">আধুনিক শিক্ষা ব্যবস্থা</h3>
                    </div>
                </div>
            </div>

            <!-- Bottom Navigation -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-3">
                <!-- Previous Button -->
                <button onclick="prevSlide()" class="bg-white bg-opacity-50 hover:bg-opacity-75 rounded-full p-2 transition">
                    <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                
                <!-- Dots -->
                <div class="flex gap-2">
                    <button onclick="goToSlide(0)" class="dot w-3 h-3 rounded-full bg-white"></button>
                    <button onclick="goToSlide(1)" class="dot w-3 h-3 rounded-full bg-white bg-opacity-50"></button>
                    <button onclick="goToSlide(2)" class="dot w-3 h-3 rounded-full bg-white bg-opacity-50"></button>
                </div>
                
                <!-- Next Button -->
                <button onclick="nextSlide()" class="bg-white bg-opacity-50 hover:bg-opacity-75 rounded-full p-2 transition">
                    <svg class="w-5 h-5 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>
    </section>
    <!-- Banner Section -->
    <section class="py-16 bg-gradient-to-br from-blue-50 to-purple-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="grid md:grid-cols-2 gap-8 items-center">
                    <!-- Left Side - Image -->
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800" alt="Learning Banner" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent to-white/30"></div>
                    </div>

                    <!-- Right Side - Content -->
                    <div class="p-8 md:p-12">
                        <div class="mb-6">
                            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                                Alphainno<span class="text-[#006A4E]">এর সাথেই শিখাছে</span>
                            </h2>
                            <h3 class="text-2xl md:text-3xl font-bold text-[#006A4E] mb-4">
                                সবাই, জিতছে সবাই
                            </h3>
                        </div>

                        <p class="text-gray-700 leading-relaxed mb-6">
                            এখন তুমি যেখানেই থাকো, ম্যাচার কথা না কিছু! কারণ সবাই শিখাছে আর জিতছে দেশের সবচেয়ে বিশ্বস্ত ডিজিটাল লার্নিং প্ল্যাটফর্ম শিখোতে। কিন্তু কীভাবে? জানতে পারো ডিজিটটি দেখে চক্ষু টোকপূর্ব কাত থেকেই জেনে নাও!
                        </p>

                        <a href="{{ route('courses') }}" class="inline-block bg-[#4F46E5] hover:bg-[#4338CA] text-white font-semibold px-8 py-3 rounded-lg transition-all shadow-lg hover:shadow-xl">
                            আমাদের সম্পর্কে জেনে নাও
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Slider Section -->
    <section class="py-16 bg-gradient-to-br from-orange-50 via-pink-50 to-purple-100">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">জনপ্রিয় কোর্সসমূহ</h2>
                <p class="text-gray-600 text-lg">আমাদের সবচেয়ে জনপ্রিয় এবং চাহিদা সম্পন্ন কোর্সগুলি দেখুন</p>
            </div>

            <!-- Slider Container -->
            <div class="relative">
                <!-- Previous Button -->
                <button onclick="slideCourses('prev')" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 z-10 bg-white rounded-full p-3 shadow-lg hover:bg-gray-50 transition-all">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- Courses Slider -->
                <div id="coursesSlider" class="flex gap-6 overflow-x-auto scroll-smooth scrollbar-hide pb-4" style="scrollbar-width: none; -ms-overflow-style: none;">
                    <!-- Course 1 -->
                    <div class="flex-shrink-0 w-72 bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all transform hover:-translate-y-1">
                        <div class="relative h-48 bg-gradient-to-br from-blue-200 to-blue-300">
                            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400" alt="Course" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-8 h-8 text-blue-600 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-xs font-semibold">
                                এসএসসি
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-orange-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">SSC পদার্থবিজ্ঞান</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900">১.১ - সংখ্যার প্রেরিতবিদ্যা</h4>
                        </div>
                    </div>

                    <!-- Course 2 -->
                    <div class="flex-shrink-0 w-72 bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all transform hover:-translate-y-1">
                        <div class="relative h-48 bg-gradient-to-br from-teal-200 to-teal-300">
                            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=400" alt="Course" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-8 h-8 text-purple-600 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-xs font-semibold">
                                এইচএসসি
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-purple-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">HSC উচ্চতর গণিত পত্র</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900">২.১ - ভেক্টরের পরিচয় ও প্রকারভেদ</h4>
                        </div>
                    </div>

                    <!-- Course 3 -->
                    <div class="flex-shrink-0 w-72 bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all transform hover:-translate-y-1">
                        <div class="relative h-48 bg-gradient-to-br from-blue-300 to-blue-400">
                            <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=400" alt="Course" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-8 h-8 text-blue-600 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-xs font-semibold">
                                এসএসসি
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">SSC পদার্থবিজ্ঞান</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900">৮.১ - আলোর প্রকৃতি</h4>
                        </div>
                    </div>

                    <!-- Course 4 -->
                    <div class="flex-shrink-0 w-72 bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all transform hover:-translate-y-1">
                        <div class="relative h-48 bg-gradient-to-br from-cyan-200 to-cyan-300">
                            <img src="https://images.unsplash.com/photo-1551818255-e6e10975bc17?w=400" alt="Course" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-8 h-8 text-cyan-600 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-xs font-semibold">
                                এসএসসি
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-cyan-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">SSC রসায়ন</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900">১.১ - জীবাশ্ম জ্বালানি</h4>
                        </div>
                    </div>

                    <!-- Course 5 -->
                    <div class="flex-shrink-0 w-72 bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all transform hover:-translate-y-1">
                        <div class="relative h-48 bg-gradient-to-br from-green-200 to-green-300">
                            <img src="https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?w=400" alt="Course" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black bg-opacity-20 flex items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-8 h-8 text-green-600 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-xs font-semibold">
                                এইচএসসি
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">HSC জীববিজ্ঞান</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900">২.৮ - কোষ বিভাজন</h4>
                        </div>
                    </div>
                </div>

                <!-- Next Button -->
                <button onclick="slideCourses('next')" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 z-10 bg-white rounded-full p-3 shadow-lg hover:bg-gray-50 transition-all">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>

            <!-- View All Button -->
            <div class="text-center mt-8">
                <a href="{{ route('courses') }}" class="inline-flex items-center gap-2 bg-[#006A4E] hover:bg-[#005a42] text-white font-semibold px-8 py-3 rounded-lg transition-all shadow-lg">
                    <span>সকল কোর্স দেখুন</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <style>
        #coursesSlider::-webkit-scrollbar {
            display: none;
        }
    </style>

    <script>
        function slideCourses(direction) {
            const slider = document.getElementById('coursesSlider');
            const scrollAmount = 300;
            
            if (direction === 'next') {
                slider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
            } else {
                slider.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            }
        }
    </script>
    <!-- About & Notice Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8 items-stretch">
                <!-- Left: School Image & About -->
                <div class="md:col-span-2 bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
                    <div class="grid md:grid-cols-2 gap-6 p-6 flex-1">
                        <!-- Image -->
                        <div>
                            <img src="https://images.unsplash.com/photo-1562774053-701939374585?w=600" alt="School Building" class="w-full h-full object-cover rounded-lg">
                        </div>

                        <!-- Content -->
                        <div class="flex flex-col">
                            <div class="flex-1">
                                <h2 class="text-2xl font-bold text-gray-800 mb-4">প্রতিষ্ঠান সম্পর্কে</h2>
                                <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                                    এক্সওয়াইজেডস স্কুল এন্ড কলেজ বাংলাদেশের একটি অগ্রগামী শিক্ষা প্রতিষ্ঠান যা পরিচালিত হয় কেন্দ্রীয় শিক্ষা মন্ত্রণালয় কর্তৃক অনুমোদিত নানা পদ্ধতি ও আধুনিক শিক্ষা কার্যক্রম দ্বারা।
                                </p>
                                <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                                    প্রতিষ্ঠানটি ১৯৮৮ সালে প্রতিষ্ঠিত হয়। আমাদের লক্ষ্য মানসম্মত শিক্ষা প্রদান করা যাতে প্রতিটি শিক্ষার্থী সর্বোচ্চ পর্যায়ে পৌঁছাতে পারে। আমরা শিক্ষার্থীদের শারীরিক, মানসিক ও নৈতিক বিকাশে সহায়তা করে থাকি।
                                </p>
                                <p class="text-gray-600 leading-relaxed mb-4 text-sm">
                                    প্রতিটি শিক্ষার্থীর জন্য একটি সুন্দর ভবিষ্যৎ গড়ে তুলতে আমরা প্রতিশ্রুতিবদ্ধ। আমাদের দক্ষ শিক্ষক মন্ডলী ও আধুনিক শিক্ষা উপকরণ শিক্ষার্থীদের জন্য একটি সুন্দর ভবিষ্যৎ নিশ্চিত করতে কাজ করে যাচ্ছে।
                                </p>
                            </div>
                            <a href="#" class="block w-full text-center bg-[#006A4E] text-white px-6 py-2 rounded-md text-sm font-medium hover:bg-[#005a42] transition mt-4">
                                বিস্তারিত পড়ুন
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: Notice Board -->
                <div class="bg-white rounded-lg shadow-md p-6 flex flex-col">
                    <div class="flex items-center gap-2 mb-4">
                        <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"/>
                        </svg>
                        <h3 class="text-xl font-bold text-gray-800">নোটিশ বোর্ড</h3>
                    </div>

                    <div class="space-y-4 flex-1">
                        <!-- Notice 1 -->
                        <a href="#" class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition group">
                            <div class="flex-shrink-0 w-8 h-8 bg-red-100 rounded-full flex items-center justify-center text-red-600 font-bold">
                                1
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700 group-hover:text-[#006A4E]">বাংলাদেশের সকল শিক্ষা প্রতিষ্ঠানে ১লা মার্চ থেকে শুরু হবে নতুন...</p>
                                <button class="mt-1 text-xs text-[#006A4E] font-medium">বিস্তারিত</button>
                            </div>
                        </a>

                        <!-- Notice 2 -->
                        <a href="#" class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition group">
                            <div class="flex-shrink-0 w-8 h-8 bg-red-100 rounded-full flex items-center justify-center text-red-600 font-bold">
                                2
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700 group-hover:text-[#006A4E]">২০২৬ সালের এসএসসি পরীক্ষার্থীদের</p>
                                <button class="mt-1 text-xs text-[#006A4E] font-medium">বিস্তারিত</button>
                            </div>
                        </a>

                        <!-- Notice 3 -->
                        <a href="#" class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition group">
                            <div class="flex-shrink-0 w-8 h-8 bg-red-100 rounded-full flex items-center justify-center text-red-600 font-bold">
                                3
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700 group-hover:text-[#006A4E]">২০২৬ সালে ৬ষ্ঠ থেকে ১০ম শ্রেণীতে ভর্তির জন্য</p>
                                <button class="mt-1 text-xs text-[#006A4E] font-medium">বিস্তারিত</button>
                            </div>
                        </a>

                        <!-- Notice 4 -->
                        <a href="#" class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition group">
                            <div class="flex-shrink-0 w-8 h-8 bg-red-100 rounded-full flex items-center justify-center text-red-600 font-bold">
                                4
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700 group-hover:text-[#006A4E]">পরবর্তী মাসিক পরীক্ষার সময় সূচী।</p>
                                <button class="mt-1 text-xs text-[#006A4E] font-medium">বিস্তারিত</button>
                            </div>
                        </a>

                        <!-- Notice 5 -->
                        <a href="#" class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition group">
                            <div class="flex-shrink-0 w-8 h-8 bg-red-100 rounded-full flex items-center justify-center text-red-600 font-bold">
                                5
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700 group-hover:text-[#006A4E]">আগামী ২৫শে জানুয়ারী থেকে শুরু হবে বার্ষিক ক্রীড়া...</p>
                                <button class="mt-1 text-xs text-[#006A4E] font-medium">বিস্তারিত</button>
                            </div>
                        </a>
                    </div>

                    <div class="mt-4 text-center">
                        <a href="#" class="inline-flex items-center gap-1 text-[#006A4E] text-sm font-medium hover:underline">
                            <span>সকল নোটিশ</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-gray-800" style="background-color: #e9e9e9;">
        <!-- Main Footer Content -->
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- About Section -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('Alphainno LMS.png') }}" alt="Alpha LMS" class="h-10 w-auto object-contain">
                    </div>
                    <p class="text-[#006A4E] text-sm leading-relaxed mb-4">
                        এক্সওয়াইজেডস স্কুল এন্ড কলেজ - মানসম্মত শিক্ষা এবং নৈতিক মূল্যবোধ সৃষ্টিতে আমরা প্রতিশ্রুতিবদ্ধ।
                    </p>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-[#006A4E] hover:bg-[#004d38] rounded-full flex items-center justify-center transition-all text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-[#006A4E] hover:bg-[#004d38] rounded-full flex items-center justify-center transition-all text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-[#006A4E] hover:bg-[#004d38] rounded-full flex items-center justify-center transition-all text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm4.441 16.892c-2.102.144-6.784.144-8.883 0C5.282 16.736 5.017 15.622 5 12c.017-3.629.285-4.736 2.558-4.892 2.099-.144 6.782-.144 8.883 0C18.718 7.264 18.982 8.378 19 12c-.018 3.629-.285 4.736-2.559 4.892zM10 9.658l4.917 2.338L10 14.342V9.658z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-[#006A4E] hover:bg-[#004d38] rounded-full flex items-center justify-center transition-all text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4 text-[#006A4E]">দ্রুত লিংক</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ url('/') }}" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                প্রচ্ছদ
                            </a>
                        </li>
                        <li>
                            <a href="#about" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                পরিচিতি
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('courses') }}" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                কোর্স
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                শিক্ষক
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                শিক্ষার্থী
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Important Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4 text-[#006A4E]">গুরুত্বপূর্ণ লিংক</h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="#" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                ভর্তি তথ্য
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                পরীক্ষার ফলাফল
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                একাডেমিক ক্যালেন্ডার
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                নোটিশ বোর্ড
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                লগইন
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-bold mb-4 text-[#006A4E]">যোগাযোগ</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#006A4E] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <div>
                                <p class="text-[#006A4E] text-sm">জামালপুর সদর, জামালপুর</p>
                                <p class="text-[#006A4E] text-sm">বাংলাদেশ - ২০০০</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#006A4E] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <div>
                                <p class="text-[#006A4E] text-sm">info@xyzschool.edu.bd</p>
                                <p class="text-[#006A4E] text-sm">admin@xyzschool.edu.bd</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#006A4E] mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <div>
                                <p class="text-[#006A4E] text-sm">+880 1XXX-XXXXXX</p>
                                <p class="text-[#006A4E] text-sm">+880 1XXX-XXXXXX</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="border-t border-[#006A4E]">
            <div class="max-w-7xl mx-auto px-4 py-6">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-[#006A4E] text-sm text-center md:text-left">
                        © ২০২৬ এক্সওয়াইজেডস স্কুল এন্ড কলেজ। সর্বস্বত্ব সংরক্ষিত।
                    </p>
                    <div class="flex gap-6 text-sm">
                        <a href="#" class="text-[#006A4E] hover:text-[#004d38] transition-colors">গোপনীয়তা নীতি</a>
                        <a href="#" class="text-[#006A4E] hover:text-[#004d38] transition-colors">শর্তাবলী</a>
                        <a href="#" class="text-[#006A4E] hover:text-[#004d38] transition-colors">সাহায্য</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Slider Scripts -->
    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                dots[i].classList.remove('bg-white');
                dots[i].classList.add('bg-opacity-50');
            });
            
            slides[index].classList.add('active');
            dots[index].classList.add('bg-white');
            dots[index].classList.remove('bg-opacity-50');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        }

        function goToSlide(index) {
            currentSlide = index;
            showSlide(currentSlide);
        }

        // Auto slide every 5 seconds
        setInterval(nextSlide, 5000);
    </script>

</body>
</html>