<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('suppliers.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Add <span class="text-red-600">Supplier</span>
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 bg-red-600 flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-black text-white uppercase text-sm tracking-wider">New Supplier</h3>
                    <p class="text-red-200 text-xs">Add a contact person to the supplier network</p>
                </div>
            </div>

            <form action="{{ route('suppliers.store') }}" method="POST" class="p-6 space-y-5">
                @csrf

                @if($errors->any())
                    <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                        <p class="text-xs font-black text-red-700 uppercase mb-2">Please fix the following errors:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-xs text-red-600 font-medium">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Name Fields --}}
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Contact Person</p>
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                First Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="Juan" required>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Middle Name
                                <span class="text-gray-400 font-medium normal-case">(optional)</span>
                            </label>
                            <input type="text" name="middle_name" value="{{ old('middle_name') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="Santos">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Last Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="dela Cruz" required>
                        </div>
                    </div>
                </div>

                {{-- Contact Info --}}
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Contact Information</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Phone Number</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="09XX-XXX-XXXX">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="supplier@example.com">
                        </div>
                    </div>
                </div>

                {{-- Address --}}
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Address</p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Address</label>
                            <input type="text" name="address" value="{{ old('address') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="123 Rizal St., Brgy. San Jose">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">City</label>
                            <input type="text" name="city" value="{{ old('city') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="Sta. Maria, Bulacan">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('suppliers.index') }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-black rounded-xl text-sm uppercase tracking-wider transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Save Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
