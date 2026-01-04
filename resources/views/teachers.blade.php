<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>শিক্ষক - XYZ School & College</title>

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
                    <a href="{{ route('teachers') }}" class="bg-[#006A4E] text-white px-4 py-2 rounded-md text-sm font-medium">শিক্ষক</a>
                    <a href="{{ route('students') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">শিক্ষার্থী</a>
                    <a href="{{ route('results') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">পরীক্ষার ফলাফল</a>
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
            <h1 class="text-3xl md:text-4xl font-bold text-white text-center mb-2">আমাদের শিক্ষকমণ্ডলী</h1>
            <p class="text-white text-center opacity-90">অভিজ্ঞ ও দক্ষ শিক্ষকদের তালিকা</p>
        </div>
    </section>

    <!-- Teachers Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Teacher 1 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all">
                    <div class="h-64 bg-gradient-to-br from-blue-200 to-blue-300">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400" alt="Teacher" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">মোঃ আব্দুল করিম</h3>
                        <p class="text-[#006A4E] font-semibold mb-2">প্রধান শিক্ষক</p>
                        <p class="text-gray-600 text-sm mb-3">এম.এ (বাংলা), বি.এড</p>
                        <p class="text-gray-600 text-sm">শিক্ষকতার অভিজ্ঞতা: ২৫ বছর</p>
                    </div>
                </div>

                <!-- Teacher 2 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all">
                    <div class="h-64 bg-gradient-to-br from-purple-200 to-purple-300">
                        <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=400" alt="Teacher" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">সুমাইয়া আক্তার</h3>
                        <p class="text-[#006A4E] font-semibold mb-2">সহকারী শিক্ষক (ইংরেজি)</p>
                        <p class="text-gray-600 text-sm mb-3">এম.এ (ইংরেজি), বি.এড</p>
                        <p class="text-gray-600 text-sm">শিক্ষকতার অভিজ্ঞতা: ১৫ বছর</p>
                    </div>
                </div>

                <!-- Teacher 3 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all">
                    <div class="h-64 bg-gradient-to-br from-green-200 to-green-300">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400" alt="Teacher" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">ড. রাজিব হোসেন</h3>
                        <p class="text-[#006A4E] font-semibold mb-2">সহকারী শিক্ষক (গণিত)</p>
                        <p class="text-gray-600 text-sm mb-3">এম.এস.সি (গণিত), পি.এইচ.ডি</p>
                        <p class="text-gray-600 text-sm">শিক্ষকতার অভিজ্ঞতা: ২০ বছর</p>
                    </div>
                </div>

                <!-- Teacher 4 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all">
                    <div class="h-64 bg-gradient-to-br from-yellow-200 to-yellow-300">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400" alt="Teacher" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">নাসরিন সুলতানা</h3>
                        <p class="text-[#006A4E] font-semibold mb-2">সহকারী শিক্ষক (পদার্থবিজ্ঞান)</p>
                        <p class="text-gray-600 text-sm mb-3">এম.এস.সি (পদার্থবিজ্ঞান), বি.এড</p>
                        <p class="text-gray-600 text-sm">শিক্ষকতার অভিজ্ঞতা: ১২ বছর</p>
                    </div>
                </div>

                <!-- Teacher 5 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all">
                    <div class="h-64 bg-gradient-to-br from-red-200 to-red-300">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400" alt="Teacher" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">মোঃ জাহিদুল ইসলাম</h3>
                        <p class="text-[#006A4E] font-semibold mb-2">সহকারী শিক্ষক (রসায়ন)</p>
                        <p class="text-gray-600 text-sm mb-3">এম.এস.সি (রসায়ন), বি.এড</p>
                        <p class="text-gray-600 text-sm">শিক্ষকতার অভিজ্ঞতা: ১৮ বছর</p>
                    </div>
                </div>

                <!-- Teacher 6 -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-all">
                    <div class="h-64 bg-gradient-to-br from-pink-200 to-pink-300">
                        <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=400" alt="Teacher" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">ফারহানা ইয়াসমিন</h3>
                        <p class="text-[#006A4E] font-semibold mb-2">সহকারী শিক্ষক (জীববিজ্ঞান)</p>
                        <p class="text-gray-600 text-sm mb-3">এম.এস.সি (উদ্ভিদবিজ্ঞান), বি.এড</p>
                        <p class="text-gray-600 text-sm">শিক্ষকতার অভিজ্ঞতা: ১০ বছর</p>
                    </div>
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
