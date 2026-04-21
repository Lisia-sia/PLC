@extends('layouts.app')
@section('title', 'Member Dashboard')

@section('content')
<section class="min-h-screen bg-[#F9FCFA] py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10">
            <h1 class="text-4xl font-extrabold text-[#123524] mb-3">Welcome back, {{ Auth::user()->name ?? 'Member' }}.</h1>
            <p class="text-gray-500 max-w-2xl text-lg">Your continued dedication to the Peduli Lingkungan Community is creating a measurable impact in our local forest reserves.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                
                <div>
                    <h3 class="text-xl font-bold text-[#123524] mb-4">My Contributions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-white rounded-3xl p-6 shadow-sm border border-green-50">
                            <h4 class="text-4xl font-black text-green-600 mb-1">124</h4>
                            <p class="text-sm font-bold text-gray-400 uppercase tracking-wider">Volunteer Hours</p>
                        </div>
                        <div class="bg-white rounded-3xl p-6 shadow-sm border border-green-50">
                            <h4 class="text-4xl font-black text-green-600 mb-1">$1,250</h4>
                            <p class="text-sm font-bold text-gray-400 uppercase tracking-wider">Total Donations</p>
                        </div>
                        <div class="bg-white rounded-3xl p-6 shadow-sm border border-green-50">
                            <h4 class="text-4xl font-black text-green-600 mb-1">12</h4>
                            <p class="text-sm font-bold text-gray-400 uppercase tracking-wider">Projects Led</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-8 shadow-sm border border-green-50">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Annual Summary</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-xs font-bold text-gray-400 border-b border-gray-100 uppercase tracking-wider">
                                    <th class="pb-4">Activity</th>
                                    <th class="pb-4">Date</th>
                                    <th class="pb-4">Impact</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm">
                                <tr class="border-b border-gray-50">
                                    <td class="py-5 font-bold text-[#123524]">Mangrove Planting Day</td>
                                    <td class="py-5 text-gray-500">Oct 12, 2023</td>
                                    <td class="py-5 text-green-600 font-bold">+15 trees</td>
                                </tr>
                                <tr class="border-b border-gray-50">
                                    <td class="py-5 font-bold text-[#123524]">Annual Green Gala Donation</td>
                                    <td class="py-5 text-gray-500">Sep 05, 2023</td>
                                    <td class="py-5 text-green-600 font-bold">$500.00</td>
                                </tr>
                                <tr>
                                    <td class="py-5 font-bold text-[#123524]">River Cleanup Workshop</td>
                                    <td class="py-5 text-gray-500">Aug 20, 2023</td>
                                    <td class="py-5 text-green-600 font-bold">5 hours</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-[#123524] rounded-3xl p-8 text-center text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-green-500/20 rounded-bl-full -z-10"></div>
                    <p class="text-xs font-bold text-green-400 uppercase tracking-widest mb-2 relative z-10">Member Tier</p>
                    <h3 class="text-3xl font-black relative z-10">Guardian Partner</h3>
                </div>

                <div class="bg-white rounded-3xl p-8 shadow-sm border border-green-50">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-6">Upcoming Events</h3>
                    
                    <div class="flex gap-4 mb-6">
                        <div class="text-center">
                            <span class="block text-xs font-bold text-green-600 uppercase">March</span>
                            <span class="block text-2xl font-black text-[#123524]">24</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1 block">Field Work</span>
                            <h4 class="font-bold text-[#123524]">Urban Forest Restoration</h4>
                            <p class="text-xs text-gray-500 mt-1">Help us tag invasive species in the north sector area.</p>
                            <a href="#" class="text-green-600 font-bold text-xs uppercase mt-2 inline-block">Sign Up Now &rarr;</a>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <div class="text-center">
                            <span class="block text-xs font-bold text-green-600 uppercase">April</span>
                            <span class="block text-2xl font-black text-[#123524]">02</span>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1 block">Workshop</span>
                            <h4 class="font-bold text-[#123524]">Organic Composting 101</h4>
                            <p class="text-xs text-gray-500 mt-1">Community educational session for local residents.</p>
                            <a href="#" class="text-green-600 font-bold text-xs uppercase mt-2 inline-block">Join Waitlist &rarr;</a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-8 shadow-sm border border-green-50">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Internal Resource Center</h3>
                    <ul class="space-y-3 text-sm font-bold text-[#123524]">
                        <li><a href="#" class="hover:text-green-600 flex items-center justify-between">Safety SOPs 2024 <i class="bi bi-download text-gray-400"></i></a></li>
                        <li><a href="#" class="hover:text-green-600 flex items-center justify-between">Volunteer Handbook <i class="bi bi-download text-gray-400"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection