<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>পরীক্ষার ফলাফল - XYZ School & College</title>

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
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('Alphainno LMS.png') }}" alt="Alpha LMS" class="h-12 w-auto object-contain cursor-pointer hover:opacity-80 transition">
                    </a>
                </div>

                <nav class="hidden md:flex items-center gap-6">
                    <a href="{{ url('/') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">প্রচ্ছদ</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">পরিচিতি</a>
                    <a href="{{ route('courses') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">কোর্স</a>
                    <a href="{{ route('teachers') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">শিক্ষক</a>
                    <a href="{{ route('students') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">শিক্ষার্থী</a>
                    <a href="{{ route('results') }}" class="bg-[#006A4E] text-white px-4 py-2 rounded-md text-sm font-medium">পরীক্ষার ফলাফল</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">যোগাযোগ</a>
                </nav>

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

    <!-- Page Header -->
    <section class="bg-gradient-to-r from-[#006A4E] to-[#004d38] py-12">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-bold text-white text-center mb-2">পরীক্ষার ফলাফল</h1>
            <p class="text-white text-center opacity-90">আপনার ফলাফল অনুসন্ধান করুন</p>
        </div>
    </section>

    <!-- Result Search Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">ফলাফল অনুসন্ধান</h2>
                
                <form class="space-y-6">
                    <!-- Exam Type -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">পরীক্ষার ধরন নির্বাচন করুন</label>
                        <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#006A4E] focus:border-transparent">
                            <option>SSC পরীক্ষা ২০২৬</option>
                            <option>HSC পরীক্ষা ২০২৬</option>
                            <option>মাসিক পরীক্ষা - জানুয়ারি ২০২৬</option>
                            <option>অর্ধবার্ষিক পরীক্ষা ২০২৬</option>
                            <option>বার্ষিক পরীক্ষা ২০২৫</option>
                        </select>
                    </div>

                    <!-- Roll Number -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">রোল নম্বর</label>
                        <input type="text" placeholder="আপনার রোল নম্বর লিখুন" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#006A4E] focus:border-transparent">
                    </div>

                    <!-- Registration Number -->
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">রেজিস্ট্রেশন নম্বর (ঐচ্ছিক)</label>
                        <input type="text" placeholder="রেজিস্ট্রেশন নম্বর" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#006A4E] focus:border-transparent">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-[#006A4E] hover:bg-[#005a42] text-white font-bold py-3 rounded-lg transition-all shadow-lg hover:shadow-xl">
                        ফলাফল দেখুন
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Recent Results Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">সাম্প্রতিক ফলাফল</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Result Card 1 -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-6 shadow-md border-l-4 border-green-500">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-800">SSC ২০২৫</h3>
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">প্রকাশিত</span>
                    </div>
                    <div class="space-y-2 text-gray-700">
                        <p><strong>পাসের হার:</strong> ৯৮.৫%</p>
                        <p><strong>GPA 5:</strong> ৪৫ জন</p>
                        <p><strong>GPA 4+:</strong> ১২০ জন</p>
                    </div>
                    <button class="mt-4 w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg transition">
                        বিস্তারিত দেখুন
                    </button>
                </div>

                <!-- Result Card 2 -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-6 shadow-md border-l-4 border-blue-500">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-800">HSC ২০২৫</h3>
                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-bold">প্রকাশিত</span>
                    </div>
                    <div class="space-y-2 text-gray-700">
                        <p><strong>পাসের হার:</strong> ৯৭.৮%</p>
                        <p><strong>GPA 5:</strong> ৬৮ জন</p>
                        <p><strong>GPA 4+:</strong> ১৮৫ জন</p>
                    </div>
                    <button class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">
                        বিস্তারিত দেখুন
                    </button>
                </div>

                <!-- Result Card 3 -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-6 shadow-md border-l-4 border-purple-500">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-gray-800">বার্ষিক ২০২৫</h3>
                        <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-xs font-bold">প্রকাশিত</span>
                    </div>
                    <div class="space-y-2 text-gray-700">
                        <p><strong>পাসের হার:</strong> ৯৬.২%</p>
                        <p><strong>A+ গ্রেড:</strong> ৩২০ জন</p>
                        <p><strong>A গ্রেড:</strong> ৫৮০ জন</p>
                    </div>
                    <button class="mt-4 w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 rounded-lg transition">
                        বিস্তারিত দেখুন
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Achievement Section -->
    <section class="py-16 bg-gradient-to-br from-yellow-50 to-orange-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">আমাদের অর্জন</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-5xl font-bold text-[#006A4E] mb-2">৯৮%</div>
                    <p class="text-gray-600 font-semibold">গড় পাসের হার</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-5xl font-bold text-[#006A4E] mb-2">২৫০+</div>
                    <p class="text-gray-600 font-semibold">GPA 5 প্রাপ্ত শিক্ষার্থী</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-5xl font-bold text-[#006A4E] mb-2">৫০০+</div>
                    <p class="text-gray-600 font-semibold">A+ গ্রেড প্রাপ্ত</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <div class="text-5xl font-bold text-[#006A4E] mb-2">১০০%</div>
                    <p class="text-gray-600 font-semibold">মেধাবী বৃত্তি</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-gray-800" style="background-color: #e9e9e9;">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('Alphainno LMS.png') }}" alt="Alpha LMS" class="h-10 w-auto object-contain">
                    </div>
                    <p class="text-[#006A4E] text-sm leading-relaxed mb-4">
                        এক্সওয়াইজেডস স্কুল এন্ড কলেজ - মানসম্মত শিক্ষা এবং নৈতিক মূল্যবোধ সৃষ্টিতে আমরা প্রতিশ্রুতিবদ্ধ।
                    </p>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4 text-[#006A4E]">দ্রুত লিংক</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ url('/') }}" class="text-[#006A4E] hover:text-[#004d38] transition-colors">প্রচ্ছদ</a></li>
                        <li><a href="{{ route('about') }}" class="text-[#006A4E] hover:text-[#004d38] transition-colors">পরিচিতি</a></li>
                        <li><a href="{{ route('courses') }}" class="text-[#006A4E] hover:text-[#004d38] transition-colors">কোর্স</a></li>
                        <li><a href="{{ route('contact') }}" class="text-[#006A4E] hover:text-[#004d38] transition-colors">যোগাযোগ</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4 text-[#006A4E]">যোগাযোগ</h3>
                    <ul class="space-y-3 text-sm text-[#006A4E]">
                        <li>ঠিকানা: জামালপুর, বাংলাদেশ</li>
                        <li>ফোন: +880 1XXX-XXXXXX</li>
                        <li>ইমেইল: info@xyzschool.edu.bd</li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4 text-[#006A4E]">সোশ্যাল মিডিয়া</h3>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-[#006A4E] hover:bg-[#004d38] rounded-full flex items-center justify-center transition-all text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-[#006A4E] hover:bg-[#004d38] rounded-full flex items-center justify-center transition-all text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-300">
            <div class="max-w-7xl mx-auto px-4 py-6">
                <p class="text-center text-sm text-[#006A4E]">&copy; 2026 XYZ School & College. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
