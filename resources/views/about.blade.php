<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>প্রতিষ্ঠান পরিচিতি - XYZ School & College</title>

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
    </style>
</head>
<body class="bg-white">

    <!-- Top Info Bar -->
    <div class="bg-[#006A4E] text-white py-2 px-4 text-xs">
        <div class="max-w-7xl mx-auto px-4 flex justify-between items-center gap-4">
            <div class="flex-1 overflow-hidden">
                <div class="ticker">
                    <span>মাধ্যমিক শিক্ষা বোর্ড জামালপুরের অধীনস্থ প্রতিষ্ঠান এবং একটি বেসরকারি শিক্ষা প্রতিষ্ঠান।</span>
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
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">প্রচ্ছদ</a>
                    <a href="{{ route('about') }}" class="bg-[#006A4E] text-white px-4 py-2 rounded-md text-sm font-medium">পরিচিতি</a>
                    <a href="{{ route('courses') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">কোর্স</a>
                    <a href="#" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">শিক্ষক</a>
                    <a href="#" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">শিক্ষার্থী</a>
                    <a href="#" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">পরীক্ষার ফলাফল</a>
                    <a href="#" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">যোগাযোগ</a>
                </nav>

                <!-- Login Button -->
                <a href="{{ route('login') }}" class="bg-[#10B981] text-white px-5 py-2 rounded-md text-sm font-medium hover:bg-[#059669] transition">
                    Login
                </a>
            </div>
        </div>
    </header>

    <!-- Page Header -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-4xl font-bold text-gray-900 text-center mb-4">প্রতিষ্ঠান পরিচিতি</h1>
            <div class="flex items-center justify-center gap-2 text-sm">
                <a href="{{ url('/') }}" class="text-gray-600 hover:text-[#006A4E] flex items-center gap-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    মূলপাতা
                </a>
                <span class="text-gray-400">></span>
                <span class="text-[#006A4E] font-medium">প্রতিষ্ঠান পরিচিতি</span>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-8 items-center">
                <!-- Image -->
                <div>
                    <img src="https://images.unsplash.com/photo-1562774053-701939374585?w=800" alt="School Building" class="rounded-lg shadow-lg w-full h-auto object-cover">
                </div>

                <!-- Content -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">প্রতিষ্ঠান সম্পর্কে</h2>
                    <div class="w-16 h-1 bg-[#006A4E] mb-6"></div>
                    
                    <p class="text-gray-700 leading-relaxed mb-4">
                        এক্সওয়াইজেডস স্কুল এন্ড কলেজ জামালপুর জেলার অন্যতম প্রধান শিক্ষা প্রতিষ্ঠান। ২০২৩ ইংরেজির ১০ মে আনুষ্ঠানিকভাবে এক্সওয়াইজেডস স্কুল এন্ড কলেজের প্রাথমিক মাধ্যমিক অধিবেশনের উদ্বোধনী প্রোগ্রাম সম্পন্ন হয়। এরপর একটি সফল পথচলা। শুধু নিরলসভাবে এগিয়ে যাওয়া নয় আরো অনেকবার প্রতিষ্ঠানেরও গঠিত এগিয়ে এবং পরিচালনার দলকে নানা ধারায় এরস্পুনের আইডিয়া এবং সহায়তার সূত্রে সংযোগ করা হয়।
                    </p>

                    <p class="text-gray-700 leading-relaxed mb-4">
                        ২০২৩ ইংরেজির ১ মে থেকে এক্সওয়াইজেডস বিদ্যানিলয়ের প্রথম শিক্ষক নিয়োগ করা হয়।
                    </p>

                    <p class="text-gray-700 leading-relaxed">
                        এক্সওয়াইজেডস স্কুল এন্ড কলেজের জন্য উচ্চমানের শিক্ষা, নৈতিক শিক্ষা এবং আধুনিক সুবিধা-সুবিধার অন্তর্ভুক্ত। আমাদের একটি শক্তিশালী পাঠ্যক্রম রয়েছে। অধ্যয়নরত একটি শক্তিশালী পাঠ্যক্রম পদার্থক লেখা যা শিক্ষার্থীদের তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছে দিতে সাহায্য করে। এক্সওয়াইজেডস স্কুল এন্ড কলেজ বাংলাদেশের একটি অগ্রণী শিক্ষা প্রতিষ্ঠান এবং শিক্ষার্থীদের শিক্ষায় অনলাইন ও শিক্ষক। এর শিক্ষার প্রতিষ্ঠানের একটি উচ্চমানের শিক্ষা প্রদান করতে চা জারেরকে তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছানো সাহায্য করে।
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">প্রতিষ্ঠানের পরিসংখ্যান</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
                <!-- Stat 1 -->
                <div class="flex flex-col items-center">
                    <div class="w-32 h-32 rounded-full border-4 border-gray-200 flex flex-col items-center justify-center mb-4 bg-white">
                        <span class="text-4xl font-bold text-[#006A4E]">৫২০</span>
                    </div>
                    <p class="text-gray-700 font-medium text-center">সর্বমোট শিক্ষার্থী</p>
                </div>

                <!-- Stat 2 -->
                <div class="flex flex-col items-center">
                    <div class="w-32 h-32 rounded-full border-4 border-gray-200 flex flex-col items-center justify-center mb-4 bg-white">
                        <span class="text-4xl font-bold text-[#006A4E]">২০</span>
                    </div>
                    <p class="text-gray-700 font-medium text-center">শিক্ষক/শিক্ষিকা</p>
                </div>

                <!-- Stat 3 -->
                <div class="flex flex-col items-center">
                    <div class="w-32 h-32 rounded-full border-4 border-gray-200 flex flex-col items-center justify-center mb-4 bg-white">
                        <span class="text-4xl font-bold text-[#006A4E]">৮</span>
                    </div>
                    <p class="text-gray-700 font-medium text-center">অফিস কর্মচারী</p>
                </div>

                <!-- Stat 4 -->
                <div class="flex flex-col items-center">
                    <div class="w-32 h-32 rounded-full border-4 border-gray-200 flex flex-col items-center justify-center mb-4 bg-white">
                        <span class="text-4xl font-bold text-[#006A4E]">১৫</span>
                    </div>
                    <p class="text-gray-700 font-medium text-center">সর্বমোট কক্ষ</p>
                </div>

                <!-- Stat 5 -->
                <div class="flex flex-col items-center">
                    <div class="w-32 h-32 rounded-full border-4 border-gray-200 flex flex-col items-center justify-center mb-4 bg-white">
                        <span class="text-4xl font-bold text-[#006A4E]">৬</span>
                    </div>
                    <p class="text-gray-700 font-medium text-center">বিদ্যালয় ভবন</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-2 gap-12 items-start">
                <!-- Mission -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">প্রতিষ্ঠানের মিশন</h2>
                    <div class="w-16 h-1 bg-[#006A4E] mb-6"></div>
                    
                    <p class="text-gray-700 leading-relaxed mb-6">
                        এক্সওয়াইজেডস স্কুল এন্ড কলেজের মিশন হল শিক্ষার্থীদের একটি উচ্চমানের শিক্ষা প্রদান করা যা তাদেরকে তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য করে। আমরি বিশ্বাস করে যে শিক্ষা মাথায় শিক্ষার্থীরা একটি উচ্চ মানের পাঠ্যক্রম গত পরে এবং একটি উচ্চ মানের শিক্ষা পৃরণে অর্থমান মন্তব্যে পারে।
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full bg-[#006A4E] mt-2 flex-shrink-0"></div>
                            <p class="text-gray-700">
                                <strong>উচ্চমানের শিক্ষা প্রদান:</strong> আমরি একটি শক্তিশালী পাঠ্যক্রম এমন দক্ষ শিক্ষক মন্ডলীর মাধ্যমে শিক্ষার্থীদের উচ্চমানের শিক্ষা প্রদান করতে চাই।
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full bg-[#006A4E] mt-2 flex-shrink-0"></div>
                            <p class="text-gray-700">
                                <strong>ব্যক্তিত্ব বিকাশ:</strong> আমরি শিক্ষার্থীদের তাদের ব্যক্তিত্ব বিকাশে সহায়তা করতে চাই। আমরি বিভিন্ন সহ-পাঠক্রমিক কার্যক্রমের মাধ্যম করে যা শিক্ষার্থীদের তাদের দক্ষতা এবং আত্মার বিকাশে সাহায্য করে।
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full bg-[#006A4E] mt-2 flex-shrink-0"></div>
                            <p class="text-gray-700">
                                <strong>সামাজিক দায়বদ্ধতা:</strong> আমরি শিক্ষার্থীদের সামাজিক দায়বদ্ধতা সম্পর্কে সচেতন করতে চাই। আমরি বিভিন্ন সামাজিক কার্যক্রমের আয়োজন করে যা শিক্ষার্থীদের সমাজের জন্য কিছু করার জন্য অনুপ্রাণিত করে।
                            </p>
                        </div>
                    </div>

                    <p class="text-gray-700 leading-relaxed mt-6">
                        এক্সওয়াইজেডস স্কুল এন্ড কলেজ বিশ্বাস করে যে এই মূল্যবোধগুলি শিক্ষার্থীদের তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য করবে।
                    </p>
                </div>

                <!-- Vision with Image -->
                <div>
                    <div class="mb-8">
                        <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=800" alt="Students" class="rounded-lg shadow-lg w-full h-auto object-cover">
                    </div>

                    <h2 class="text-3xl font-bold text-gray-900 mb-4">প্রতিষ্ঠানের ভিশন</h2>
                    <div class="w-16 h-1 bg-[#006A4E] mb-6"></div>
                    
                    <p class="text-gray-700 leading-relaxed mb-6">
                        এক্সওয়াইজেডস স্কুল এন্ড কলেজের ভিশন হল একটি বিশ্বমানের শিক্ষা প্রতিষ্ঠান হিসাবে গড়ে তুলা যা শিক্ষার্থীদের তাদের সম্পূর্ণ সম্ভাবনায় পৌঁছাতে সাহায্য করে। আমরি বিশ্বাস করে যে শিক্ষা মাথায় শিক্ষার্থীরা একটি উত্তর ভবিষ্যৎ গড়ে তুলতে পারে এবং একটি উচ্চ মানের সমাজ গড়তে অবদান রাখতে পারে।
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full bg-[#006A4E] mt-2 flex-shrink-0"></div>
                            <p class="text-gray-700">
                                <strong>উচ্চমানের শিক্ষা প্রদান:</strong> আমরি একটি শক্তিশালী পাঠ্যক্রম এবং দক্ষ শিক্ষক মন্ডলীর মাধ্যমে শিক্ষার্থীদের উচ্চমানের শিক্ষা প্রদান করতে চাই।
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full bg-[#006A4E] mt-2 flex-shrink-0"></div>
                            <p class="text-gray-700">
                                <strong>ব্যক্তিত্ব বিকাশ:</strong> আমরি শিক্ষার্থীদের তাদের ব্যক্তিত্ব বিকাশে সহায়তা করতে চাই। আমরি বিভিন্ন সহ-পাঠক্রমিক কার্যক্রমের আয়োজন করে যা শিক্ষার্থীদের দক্ষতা এবং আত্মার বিকাশে সাহায্য করে।
                            </p>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-2 h-2 rounded-full bg-[#006A4E] mt-2 flex-shrink-0"></div>
                            <p class="text-gray-700">
                                <strong>সামাজিক দায়বদ্ধতা:</strong> আমরি শিক্ষার্থীদের সামাজিক দায়বদ্ধতা সম্পর্কে সচেতন করতে চাই। আমরি বিভিন্ন সামাজিক কার্যক্রমের আয়োজন করে যা শিক্ষার্থীদের সমাজের জন্য কিছু করার জন্য অনুপ্রাণিত করে।
                            </p>
                        </div>
                    </div>

                    <p class="text-gray-700 leading-relaxed mt-6">
                        এক্সওয়াইজেডস স্কুল এন্ড কলেজ বিশ্বাস করে যে শিক্ষার মর তে শিক্ষা মাথায় শিক্ষার্থীরা একটি উজ্জ্বল ভবিষ্যৎ এবং একটি উচ্চ মানের সমাজ গড়তে অবদান রাখতে পারে।
                    </p>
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
                            <a href="{{ route('about') }}" class="text-[#006A4E] hover:text-[#004d38] transition-colors flex items-center gap-2">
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

</body>
</html>
