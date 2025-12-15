<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Policies & FAQs - ByahIsla Ferry Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans text-gray-800">
    <?php include '../includes/user_navbar.php'; ?>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pt-24">
        
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-4">Policies & Help Center</h1>
            <p class="text-lg text-gray-500 max-w-2xl mx-auto">Everything you need to know about your journey with ByahIsla. Transparent rules for a smooth trip.</p>
        </div>

        <div class="space-y-8">
            
            <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
                <div class="bg-blue-600 px-6 py-4 flex items-center gap-3">
                    <span class="bg-white/20 p-2 rounded-full text-white">
                        <span class="material-icons">event_busy</span>
                    </span>
                    <h2 class="text-xl font-bold text-white">Cancellation & Refund Policy</h2>
                </div>
                
                <div class="p-6 md:p-8 grid gap-4">
                    <div class="flex items-start gap-4 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg">
                        <span class="material-icons text-green-600 mt-1">check_circle</span>
                        <div>
                            <h3 class="font-bold text-green-800">Free Cancellation</h3>
                            <p class="text-sm text-green-700 font-semibold mb-1">24+ hours before departure</p>
                            <p class="text-sm text-gray-600">Get a full refund of your ticket price. A small processing fee of ₱200 applies per transaction.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-r-lg">
                        <span class="material-icons text-yellow-600 mt-1">warning</span>
                        <div>
                            <h3 class="font-bold text-yellow-800">50% Refund</h3>
                            <p class="text-sm text-yellow-700 font-semibold mb-1">12 to 24 hours before departure</p>
                            <p class="text-sm text-gray-600">Receive 50% of the ticket price back. Ideally used for last-minute changes.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg">
                        <span class="material-icons text-red-600 mt-1">cancel</span>
                        <div>
                            <h3 class="font-bold text-red-800">No Refund</h3>
                            <p class="text-sm text-red-700 font-semibold mb-1">Less than 12 hours before departure</p>
                            <p class="text-sm text-gray-600">Tickets are non-refundable. However, you may be eligible to reschedule for a fee.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
                    <span class="material-icons text-gray-400">luggage</span>
                    <h2 class="text-xl font-bold text-gray-800">Baggage Allowance</h2>
                </div>
                
                <div class="p-6 md:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="border border-gray-200 rounded-xl p-5 text-center hover:shadow-md transition">
                            <h3 class="text-blue-600 font-bold uppercase tracking-wider text-sm mb-4">Economy Class</h3>
                            <span class="material-icons text-4xl text-gray-300 mb-2">backpack</span>
                            <ul class="text-sm text-gray-600 space-y-2 mt-2">
                                <li class="font-bold">1 Carry-on (7kg)</li>
                                <li>1 Checked bag (20kg)</li>
                                <li class="text-xs text-gray-400 pt-2">Excess: ₱500/10kg</li>
                            </ul>
                        </div>
                        
                        <div class="border border-blue-200 bg-blue-50 rounded-xl p-5 text-center shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 right-0 bg-blue-200 text-blue-800 text-[10px] font-bold px-2 py-1 rounded-bl">POPULAR</div>
                            <h3 class="text-blue-800 font-bold uppercase tracking-wider text-sm mb-4">Business Class</h3>
                            <span class="material-icons text-4xl text-blue-300 mb-2">cases</span>
                            <ul class="text-sm text-blue-900 space-y-2 mt-2">
                                <li class="font-bold">1 Carry-on (10kg)</li>
                                <li>2 Checked bags (30kg)</li>
                                <li class="text-xs text-blue-400 pt-2">Excess: ₱300/10kg</li>
                            </ul>
                        </div>

                        <div class="border border-purple-200 bg-purple-50 rounded-xl p-5 text-center shadow-sm">
                            <h3 class="text-purple-800 font-bold uppercase tracking-wider text-sm mb-4">VIP Class</h3>
                            <span class="material-icons text-4xl text-purple-300 mb-2">stars</span>
                            <ul class="text-sm text-purple-900 space-y-2 mt-2">
                                <li class="font-bold">1 Carry-on (15kg)</li>
                                <li>2 Checked bags (50kg)</li>
                                <li class="text-xs text-purple-400 pt-2 font-bold">Free excess baggage</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="material-icons text-teal-500">live_help</span>
                        <h2 class="text-xl font-bold text-gray-800">Frequently Asked</h2>
                    </div>
                    
                    <div class="space-y-4">
                        <details class="group">
                            <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-gray-800 hover:text-blue-600 transition">
                                <span>How early should I arrive?</span>
                                <span class="transition group-open:rotate-180">
                                    <span class="material-icons text-gray-400">expand_more</span>
                                </span>
                            </summary>
                            <p class="text-gray-600 mt-3 text-sm leading-relaxed group-open:animate-fade-in">
                                We recommend arriving at least 30 minutes before departure for domestic routes. Check-in closes exactly 15 minutes before the scheduled time.
                            </p>
                        </details>
                        <div class="border-t border-gray-100"></div>
                        
                        <details class="group">
                            <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-gray-800 hover:text-blue-600 transition">
                                <span>Can I reschedule my trip?</span>
                                <span class="transition group-open:rotate-180">
                                    <span class="material-icons text-gray-400">expand_more</span>
                                </span>
                            </summary>
                            <p class="text-gray-600 mt-3 text-sm leading-relaxed group-open:animate-fade-in">
                                Yes! You can reschedule up to 24 hours before departure. A rescheduling fee of ₱300 per passenger applies.
                            </p>
                        </details>
                        <div class="border-t border-gray-100"></div>

                        <details class="group">
                            <summary class="flex justify-between items-center font-medium cursor-pointer list-none text-gray-800 hover:text-blue-600 transition">
                                <span>Do children need a ticket?</span>
                                <span class="transition group-open:rotate-180">
                                    <span class="material-icons text-gray-400">expand_more</span>
                                </span>
                            </summary>
                            <p class="text-gray-600 mt-3 text-sm leading-relaxed group-open:animate-fade-in">
                                Yes. Children (2-11 years) get a 20% discount. Infants (under 2) travel free but sit on a lap (no seat allocated).
                            </p>
                        </details>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md border border-gray-100 p-6">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="material-icons text-orange-500">gavel</span>
                        <h2 class="text-xl font-bold text-gray-800">Onboard Rules</h2>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-green-50 rounded-lg p-4">
                            <h3 class="font-bold text-green-800 mb-2 flex items-center gap-1 text-sm">
                                <span class="material-icons text-sm">check</span> Allowed
                            </h3>
                            <ul class="text-xs text-green-700 space-y-1.5">
                                <li>• Personal electronics</li>
                                <li>• Outside food/drink</li>
                                <li>• Medications</li>
                                <li>• Small pets (caged)</li>
                            </ul>
                        </div>
                        <div class="bg-red-50 rounded-lg p-4">
                            <h3 class="font-bold text-red-800 mb-2 flex items-center gap-1 text-sm">
                                <span class="material-icons text-sm">close</span> Prohibited
                            </h3>
                            <ul class="text-xs text-red-700 space-y-1.5">
                                <li>• Smoking/Vaping</li>
                                <li>• Alcohol drinking</li>
                                <li>• Flammable items</li>
                                <li>• Foul-smelling food</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-2xl shadow-lg p-8 text-center text-white">
                <h2 class="text-2xl font-bold mb-2">Still have questions?</h2>
                <p class="text-gray-400 mb-6 text-sm">Our support team is available 24/7 to assist you with your booking.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4 text-sm">
                    <a href="mailto:support@byahisla.com" class="bg-white/10 hover:bg-white/20 transition px-6 py-3 rounded-lg flex items-center justify-center gap-2">
                        <span class="material-icons text-sm">email</span> support@byahisla.com
                    </a>
                    <div class="bg-white/10 px-6 py-3 rounded-lg flex items-center justify-center gap-2 cursor-default">
                        <span class="material-icons text-sm">call</span> +63 (02) 8123-4567
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>