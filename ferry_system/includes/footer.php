<footer class="bg-gray-800 text-white mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="font-bold text-lg mb-4">⛴️ ByahIsla</h3>
                <p class="text-gray-400">Your trusted ferry booking platform for safe and comfortable journeys across Mindanao.</p>
            </div>
            <div>
                <h4 class="font-bold mb-4">Quick Links</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? '../../index.php' : 'index.php'; ?>" class="hover:text-white">🏠 Home</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'booking.php' : 'pages/booking.php'; ?>" class="hover:text-white">🎫 Book Ticket</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'my_bookings.php' : 'pages/my_bookings.php'; ?>" class="hover:text-white">📋 My Bookings</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'policies.php' : 'pages/policies.php'; ?>" class="hover:text-white">📋 Policies & FAQs</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-4">Support</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'policies.php' : 'pages/policies.php'; ?>" class="hover:text-white">❓ Help Center</a></li>
                    <li><a href="mailto:support@byahisla.com" class="hover:text-white">📧 Contact Us</a></li>
                    <li><a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'policies.php' : 'pages/policies.php'; ?>" class="hover:text-white">📖 FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-4">Contact</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li>📧 support@byahisla.com</li>
                    <li>📞 +6391 234 5678</li>
                    <li>🕐 24/7 Support Available</li>
                </ul>
            </div>
        </div>
        <hr class="border-gray-700 my-8">
        <div class="text-center text-gray-400 text-sm">
            <p>&copy; 2025 ByahIsla Ferry Booking System. All rights reserved. | <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'policies.php' : 'pages/policies.php'; ?>" class="hover:text-white">Policies</a> | <a href="#" class="hover:text-white">Terms of Service</a> | <a href="#" class="hover:text-white">Privacy Policy</a></p>
        </div>
    </div>
</footer>
