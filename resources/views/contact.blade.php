<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>যোগাযোগ - XYZ School & College</title>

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
                    <a href="{{ route('results') }}" class="text-gray-700 hover:text-[#006A4E] text-sm font-medium">পরীক্ষার ফলাফল</a>
                    <a href="{{ route('contact') }}" class="bg-[#006A4E] text-white px-4 py-2 rounded-md text-sm font-medium">যোগাযোগ</a>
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
            <h1 class="text-3xl md:text-4xl font-bold text-white text-center mb-2">যোগাযোগ করুন</h1>
            <p class="text-white text-center opacity-90">আমরা আপনার সেবায় সর্বদা প্রস্তুত</p>
        </div>
    </section>

    <!-- Contact Information Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Address -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-[#006A4E] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">ঠিকানা</h3>
                    <p class="text-gray-600 text-sm">এক্সওয়াইজেডস স্কুল এন্ড কলেজ<br>জামালপুর সদর, জামালপুর<br>বাংলাদেশ - ২০০০</p>
                </div>

                <!-- Phone -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-[#006A4E] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">ফোন</h3>
                    <p class="text-gray-600 text-sm">অফিস: +880 1XXX-XXXXXX<br>মোবাইল: +880 1XXX-XXXXXX<br>হটলাইন: +880 1XXX-XXXXXX</p>
                </div>

                <!-- Email -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-[#006A4E] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">ইমেইল</h3>
                    <p class="text-gray-600 text-sm">info@xyzschool.edu.bd<br>admission@xyzschool.edu.bd<br>principal@xyzschool.edu.bd</p>
                </div>

                <!-- Office Hours -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-[#006A4E] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">অফিস সময়</h3>
                    <p class="text-gray-600 text-sm">রবিবার - বৃহস্পতিবার: ৯:০০ - ৫:০০<br>শুক্রবার: ৯:০০ - ১২:০০<br>শনিবার: বন্ধ</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Info & Form Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Form -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">যোগাযোগ ফর্ম</h2>
                        <div class="w-24 h-1 bg-[#006A4E]"></div>
                    </div>
                    
                    <form class="space-y-6">
                        <!-- Row 1: Name and Mobile -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Name -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">আপনার নাম</label>
                                <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#006A4E] focus:border-transparent" placeholder="আপনার পুরো নাম লিখুন">
                            </div>

                            <!-- Mobile Number -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">মোবাইল নাম্বার</label>
                                <input type="tel" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#006A4E] focus:border-transparent" placeholder="মোবাইল নাম্বার লিখুন">
                            </div>
                        </div>

                        <!-- Row 2: Email and Subject -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Email -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">ইমেইল ঠিকানা</label>
                                <input type="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#006A4E] focus:border-transparent" placeholder="ইমেইল ঠিকানা লিখুন">
                            </div>

                            <!-- Subject -->
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">যোগাযোগের বিষয়</label>
                                <input type="text" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#006A4E] focus:border-transparent" placeholder="যোগাযোগের বিষয় লিখুন">
                            </div>
                        </div>

                        <!-- Message -->
                        <div>
                            <label class="block text-gray-700 font-semibold mb-2">বিস্তারিত বার্তা</label>
                            <textarea required rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#006A4E] focus:border-transparent resize-none" placeholder="বিস্তারিত লিখুন"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="inline-flex items-center gap-2 bg-[#006A4E] hover:bg-[#005a42] text-white font-bold px-8 py-3 rounded-lg transition-all shadow-lg hover:shadow-xl">
                            <span>বার্তা পাঠান</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- School Image -->
                <div class="hidden lg:block">
                    <div class="h-full rounded-lg overflow-hidden shadow-lg">
                        <img src="https://images.unsplash.com/photo-1562774053-701939374585?w=800" alt="School Building" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">আমাদের অবস্থান</h2>
            <div class="bg-gray-200 rounded-lg overflow-hidden shadow-lg" style="height: 400px;">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d116833.83187879244!2d89.85360822619567!3d24.91544058537655!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39fc54e7e81df441%3A0x27133ed921fe73f4!2sJamalpur!5e0!3m2!1sen!2sbd!4v1704385200000!5m2!1sen!2sbd" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
                        <li><a href="{{ route('teachers') }}" class="text-[#006A4E] hover:text-[#004d38] transition-colors">শিক্ষক</a></li>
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
