<footer class="bg-gray-900 text-gray-400">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            {{-- About --}}
            <div>
                <h3 class="text-lg font-bold text-white mb-4">TopUP Market</h3>
                <p class="text-sm">Ini Slogan Website Anda</p>
            </div>

            {{-- Quick Links --}}
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Link Cepat</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">Terms & Conditions</a></li>
                    <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-white">About Us</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Hubungi Kami</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">support@email.id</a></li>
                    <li><a href="#" class="hover:text-white">WhatsApp</a></li>
                </ul>
            </div>

            {{-- Social Media --}}
            <div>
                <h3 class="text-lg font-semibold text-white mb-4">Ikuti Kami</h3>
                <div class="flex space-x-4">
                    <a href="#" class="hover:text-white">TikTok</a>
                    <a href="#" class="hover:text-white">Instagram</a>
                    <a href="#" class="hover:text-white">Facebook</a>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-6 text-center text-sm">
            <p>&copy; {{ date('Y') }} Copyright. All rights reserved.</p>
        </div>
    </div>
</footer>