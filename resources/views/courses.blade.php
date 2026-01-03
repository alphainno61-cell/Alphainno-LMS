<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>কোর্সসমূহ - XYZ School & College</title>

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
        /* Hide courses after the 4th one */
        .course-card:nth-child(n+5) {
            display: none !important;
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Top Info Bar -->
    <div class="bg-[#006A4E] text-white py-2 px-4 text-xs">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center gap-4">
            <div class="flex-1">
                <span>মাধ্যমিক শিক্ষা বোর্ড জামালপুরের অধীনস্থ প্রতিষ্ঠান</span>
            </div>
            <div class="flex-shrink-0 flex items-center gap-4">
                <span>EIIN No: <strong>123354</strong></span>
                <span>School code: <strong>123456</strong></span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('Alphainno LMS.png') }}" alt="Alpha LMS" class="h-12 w-auto object-contain cursor-pointer hover:opacity-80 transition">
                    </a>
                </div>

                <nav class="hidden md:flex items-center gap-6">
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">প্রচ্ছদ</a>
                    <a href="{{ url('/') }}#about" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">পরিচিতি</a>
                    <a href="{{ url('/courses') }}" class="bg-[#006A4E] text-white px-4 py-2 rounded-md text-sm font-medium">কোর্স</a>
                    <a href="#" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">শিক্ষক</a>
                    <a href="#" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">শিক্ষার্থী</a>
                    <a href="#" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">পরীক্ষার ফলাফল</a>
                    <a href="#" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">যোগাযোগ</a>
                </nav>

                <a href="{{ route('login') }}" class="bg-[#10B981] text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-[#059669] transition">
                    Login
                </a>
            </div>
        </div>
    </header>

    <!-- Page Header -->
    <section class="bg-gradient-to-r from-[#006A4E] to-emerald-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">আমাদের কোর্সসমূহ</h1>
            <p class="text-lg text-emerald-100 max-w-2xl mx-auto">হাজারো কোর্স থেকে আপনার জন্য উপযুক্ত কোর্স খুঁজে নিন এবং আপনার দক্ষতা বৃদ্ধি করুন</p>
        </div>
    </section>

    <!-- Search and Filter Section -->
    <section class="py-8 bg-white border-b">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl shadow-lg p-6">
                <div class="space-y-4">
                    <!-- Search Input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               id="courseSearch"
                               placeholder="কোর্সের নাম, বিষয়, বা শিক্ষকের নাম লিখুন..." 
                               class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#006A4E] focus:ring-2 focus:ring-emerald-100 outline-none transition-all">
                    </div>

                    <!-- Filters -->
                    <div class="grid md:grid-cols-4 gap-4">
                        <div>
                            <select id="categoryFilter" class="w-full px-4 py-3 border-2 border-[#006A4E] rounded-xl focus:ring-2 focus:ring-emerald-100 outline-none text-sm font-medium">
                                <option value="">সকল বিষয়</option>
                                <option value="programming">প্রোগ্রামিং</option>
                                <option value="math">গণিত</option>
                                <option value="science">বিজ্ঞান</option>
                                <option value="language">ভাষা</option>
                                <option value="ict">আইসিটি</option>
                            </select>
                        </div>
                        <div>
                            <select id="levelFilter" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#006A4E] focus:ring-2 focus:ring-emerald-100 outline-none text-sm">
                                <option value="">সকল লেভেল</option>
                                <option value="beginner">শুরুর স্তর</option>
                                <option value="intermediate">মধ্যম স্তর</option>
                                <option value="advanced">উচ্চ স্তর</option>
                            </select>
                        </div>
                        <div>
                            <select id="priceFilter" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#006A4E] focus:ring-2 focus:ring-emerald-100 outline-none text-sm">
                                <option value="">সকল কোর্স</option>
                                <option value="free">বিনামূল্যে</option>
                                <option value="paid">পেইড</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="searchCourses()" class="flex-1 bg-[#006A4E] hover:bg-emerald-700 text-white font-semibold py-3 px-6 rounded-xl transition-all flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                খুঁজুন
                            </button>
                            <button onclick="resetFilters()" class="px-4 py-3 border-2 border-gray-300 hover:border-gray-400 rounded-xl transition-all">
                                রিসেট
                            </button>
                        </div>
                    </div>

                    <!-- Popular Searches -->
                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-600 mb-2">জনপ্রিয় অনুসন্ধান:</p>
                        <div class="flex flex-wrap gap-2">
                            <button onclick="quickSearch('ওয়েব ডেভেলপমেন্ট')" class="px-4 py-1.5 bg-emerald-100 text-[#006A4E] rounded-full text-sm hover:bg-emerald-200 transition-colors">ওয়েব ডেভেলপমেন্ট</button>
                            <button onclick="quickSearch('পাইথন')" class="px-4 py-1.5 bg-emerald-100 text-[#006A4E] rounded-full text-sm hover:bg-emerald-200 transition-colors">পাইথন</button>
                            <button onclick="quickSearch('গ্রাফিক ডিজাইন')" class="px-4 py-1.5 bg-emerald-100 text-[#006A4E] rounded-full text-sm hover:bg-emerald-200 transition-colors">গ্রাফিক ডিজাইন</button>
                            <button onclick="quickSearch('ডিজিটাল মার্কেটিং')" class="px-4 py-1.5 bg-emerald-100 text-[#006A4E] rounded-full text-sm hover:bg-emerald-200 transition-colors">ডিজিটাল মার্কেটিং</button>
                            <button onclick="quickSearch('ডেটা সায়েন্স')" class="px-4 py-1.5 bg-emerald-100 text-[#006A4E] rounded-full text-sm hover:bg-emerald-200 transition-colors">ডেটা সায়েন্স</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Grid -->
    <section class="py-12 bg-gradient-to-br from-purple-50 via-pink-50 to-orange-50">
        <div class="max-w-7xl mx-auto px-4">
            <!-- All Courses Tab -->
            <div id="content-all">
                <div class="grid grid-cols-4 gap-6">
                    <!-- Course 1 -->
                    <div class="course-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all" 
                         data-title="প্রোগ্রামিং ফান্ডামেন্টাল" 
                         data-category="programming" 
                         data-level="beginner" 
                         data-price="free">
                        <div class="relative bg-gradient-to-br from-emerald-400 to-emerald-600 h-48 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-emerald-600">
                                বিনামূল্যে
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">বেসিক প্রোগ্রামিং</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">প্রোগ্রামিং ফান্ডামেন্টাল</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    ১২০ জন
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    ৮ সপ্তাহ
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Course 2 -->
                    <div class="course-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all"
                         data-title="অ্যাডভান্স ম্যাথমেটিক্স"
                         data-category="math"
                         data-level="advanced"
                         data-price="paid">
                        <div class="relative bg-gradient-to-br from-[#006A4E] to-emerald-700 h-48 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-[#006A4E]">
                                ৳২০০০
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-[#006A4E] rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">উচ্চতর গণিত</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">অ্যাডভান্স ম্যাথমেটিক্স</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    ৮৫ জন
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    ১২ সপ্তাহ
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Course 3 -->
                    <div class="course-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all"
                         data-title="বিজ্ঞান কোর্স"
                         data-category="science"
                         data-level="intermediate"
                         data-price="free">
                        <div class="relative bg-gradient-to-br from-red-400 to-[#F42A41] h-48 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-[#F42A41]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-[#F42A41]">
                                বিনামূল্যে
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">পদার্থ বিজ্ঞান</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">বিজ্ঞান কোর্স</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    ১৫০ জন
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    ১০ সপ্তাহ
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Course 4 -->
                    <div class="course-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all"
                         data-title="বাংলা ও ইংরেজি ভাষা"
                         data-category="language"
                         data-level="beginner"
                         data-price="paid">
                        <div class="relative bg-gradient-to-br from-orange-400 to-red-500 h-48 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-orange-600">
                                ৳১৫০০
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-orange-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">ভাষা শিক্ষা</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">বাংলা ও ইংরেজি ভাষা</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    ২০০ জন
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    ৬ সপ্তাহ
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Course 5 -->
                    <div class="course-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all"
                         data-title="আইসিটি ও প্রোগ্রামিং"
                         data-category="ict"
                         data-level="intermediate"
                         data-price="free">
                        <div class="relative bg-gradient-to-br from-green-400 to-emerald-600 h-48 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-green-600">
                                বিনামূল্যে
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">কম্পিউটার শিক্ষা</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">আইসিটি ও প্রোগ্রামিং</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    ১৮০ জন
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    ১০ সপ্তাহ
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Course 6 -->
                    <div class="course-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all"
                         data-title="বাংলাদেশের ইতিহাস ও ঐতিহ্য"
                         data-category="science"
                         data-level="intermediate"
                         data-price="free">
                        <div class="relative bg-gradient-to-br from-teal-500 to-[#006A4E] h-48 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-[#006A4E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-[#006A4E]">
                                বিনামূল্যে
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-[#006A4E] rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">সামাজিক বিজ্ঞান</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">বাংলাদেশের ইতিহাস ও ঐতিহ্য</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    ৯৫ জন
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    ৮ সপ্তাহ
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Repeat courses to show more - Course 7 -->
                    <div class="course-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all"
                         data-title="ওয়েব ডেভেলপমেন্ট"
                         data-category="programming"
                         data-level="intermediate"
                         data-price="paid">
                        <div class="relative bg-gradient-to-br from-blue-400 to-blue-600 h-48 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-blue-600">
                                ৳৩০০০
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">ওয়েব প্রোগ্রামিং</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">ওয়েব ডেভেলপমেন্ট</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    ২৫০ জন
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    ১৬ সপ্তাহ
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Course 8 -->
                    <div class="course-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all"
                         data-title="পাইথন প্রোগ্রামিং"
                         data-category="programming"
                         data-level="beginner"
                         data-price="free">
                        <div class="relative bg-gradient-to-br from-yellow-400 to-blue-500 h-48 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-blue-600">
                                বিনামূল্যে
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">পাইথন</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">পাইথন প্রোগ্রামিং</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    ৩০০ জন
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    ১২ সপ্তাহ
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SSC Tab -->
            <div id="content-ssc" class="hidden">
                <div class="grid grid-cols-4 gap-6">
                    <div class="course-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all"
                         data-title="বল ও গতির সূত্র"
                         data-category="science"
                         data-level="intermediate"
                         data-price="paid">
                        <div class="relative bg-gradient-to-br from-blue-400 to-blue-600 h-48 flex items-center justify-center">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                            </div>
                            <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-sm font-semibold text-blue-600">
                                ৳১৮০০
                            </div>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center mb-2">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-2"></div>
                                <span class="text-sm text-gray-600">SSC পদার্থবিজ্ঞান</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-2">বল ও গতির সূত্র</h4>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/>
                                    </svg>
                                    ১২৫ জন
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    ৮ সপ্তাহ
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- HSC Tab -->
            <div id="content-hsc" class="hidden">
                <div class="grid grid-cols-4 gap-6">
                    <!-- HSC courses would go here - same structure as above -->
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center">
                <p class="text-gray-400">&copy; ২০২৬ XYZ School & College. সর্বস্বত্ব সংরক্ষিত।</p>
            </div>
        </div>
    </footer>

    <script>
        // Tab switching function
        function switchTab(tab) {
            document.getElementById('content-all').classList.add('hidden');
            document.getElementById('content-ssc').classList.add('hidden');
            document.getElementById('content-hsc').classList.add('hidden');
            
            document.getElementById('tab-all').classList.remove('text-[#006A4E]', 'border-[#006A4E]');
            document.getElementById('tab-all').classList.add('text-gray-700', 'border-transparent');
            document.getElementById('tab-ssc').classList.remove('text-[#006A4E]', 'border-[#006A4E]');
            document.getElementById('tab-ssc').classList.add('text-gray-700', 'border-transparent');
            document.getElementById('tab-hsc').classList.remove('text-[#006A4E]', 'border-[#006A4E]');
            document.getElementById('tab-hsc').classList.add('text-gray-700', 'border-transparent');
            
            document.getElementById('content-' + tab).classList.remove('hidden');
            document.getElementById('tab-' + tab).classList.remove('text-gray-700', 'border-transparent');
            document.getElementById('tab-' + tab).classList.add('text-[#006A4E]', 'border-[#006A4E]');
        }

        // Course filtering function
        function searchCourses() {
            const searchText = document.getElementById('courseSearch').value.toLowerCase();
            const categoryFilter = document.getElementById('categoryFilter').value;
            const levelFilter = document.getElementById('levelFilter').value;
            const priceFilter = document.getElementById('priceFilter').value;

            const allCourseCards = document.querySelectorAll('.course-card');

            let visibleCount = 0;
            allCourseCards.forEach(card => {
                const title = card.getAttribute('data-title').toLowerCase();
                const category = card.getAttribute('data-category');
                const level = card.getAttribute('data-level');
                const price = card.getAttribute('data-price');

                const matchesSearch = searchText === '' || title.includes(searchText);
                const matchesCategory = categoryFilter === '' || category === categoryFilter;
                const matchesLevel = levelFilter === '' || level === levelFilter;
                const matchesPrice = priceFilter === '' || price === priceFilter;

                if (matchesSearch && matchesCategory && matchesLevel && matchesPrice) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            showNoResultsMessage(visibleCount === 0);
        }

        function quickSearch(keyword) {
            document.getElementById('courseSearch').value = keyword;
            searchCourses();
        }

        function resetFilters() {
            document.getElementById('courseSearch').value = '';
            document.getElementById('categoryFilter').value = '';
            document.getElementById('levelFilter').value = '';
            document.getElementById('priceFilter').value = '';
            
            const allCourseCards = document.querySelectorAll('.course-card');
            allCourseCards.forEach(card => {
                card.style.display = 'block';
            });
            
            showNoResultsMessage(false);
        }

        function showNoResultsMessage(show) {
            let noResultsDiv = document.getElementById('noResultsMessage');
            
            if (show) {
                if (!noResultsDiv) {
                    noResultsDiv = document.createElement('div');
                    noResultsDiv.id = 'noResultsMessage';
                    noResultsDiv.className = 'col-span-full text-center py-12';
                    noResultsDiv.innerHTML = `
                        <div class="text-gray-400 mb-4">
                            <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">কোনো কোর্স পাওয়া যায়নি</h3>
                        <p class="text-gray-600">দয়া করে আপনার ফিল্টার পরিবর্তন করে আবার চেষ্টা করুন</p>
                    `;
                    
                    document.querySelectorAll('#content-all .grid, #content-ssc .grid, #content-hsc .grid').forEach(grid => {
                        grid.appendChild(noResultsDiv.cloneNode(true));
                    });
                }
                
                document.querySelectorAll('#noResultsMessage').forEach(msg => {
                    msg.style.display = 'block';
                });
            } else {
                document.querySelectorAll('#noResultsMessage').forEach(msg => {
                    if (msg) msg.style.display = 'none';
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('courseSearch').addEventListener('input', searchCourses);
            document.getElementById('categoryFilter').addEventListener('change', searchCourses);
            document.getElementById('levelFilter').addEventListener('change', searchCourses);
            document.getElementById('priceFilter').addEventListener('change', searchCourses);
        });
    </script>

</body>
</html>
