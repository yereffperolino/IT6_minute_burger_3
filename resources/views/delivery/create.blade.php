<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Record <span class="text-red-600">Stock In</span>
            </h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-4 bg-red-600 flex items-center gap-3">
                <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-black text-white uppercase text-sm tracking-wider">Delivery Entry Form</h3>
                    <p class="text-red-200 text-xs">Each product line becomes a tracked batch with its own expiry date</p>
                </div>
            </div>

            <form action="{{ route('delivery.store') }}" method="POST" class="p-6 space-y-6">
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

                {{-- SECTION 1: Supplier --}}
                <div>
                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 bg-red-600 text-white rounded-full flex items-center justify-center text-[9px] font-black">1</span>
                        Supplier Information
                    </h4>
                    <div class="grid grid-cols-3 gap-3 mb-3">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                First Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="supplier_first_name" value="{{ old('supplier_first_name') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="Juan" required>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Middle Name <span class="text-gray-400 font-medium normal-case">(optional)</span>
                            </label>
                            <input type="text" name="supplier_middle_name" value="{{ old('supplier_middle_name') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="Santos">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Last Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="supplier_last_name" value="{{ old('supplier_last_name') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="dela Cruz" required>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Phone</label>
                            <input type="text" name="supplier_phone" value="{{ old('supplier_phone') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="09XX-XXX-XXXX">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Email</label>
                            <input type="email" name="supplier_email" value="{{ old('supplier_email') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="supplier@example.com">
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                {{-- SECTION 2: Delivery Info --}}
                <div>
                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 bg-red-600 text-white rounded-full flex items-center justify-center text-[9px] font-black">2</span>
                        Delivery Details
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Invoice Number <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="invoice_num" value="{{ old('invoice_num') }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="e.g. INV-2026-001" required>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Delivery Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="delivery_date" value="{{ old('delivery_date', date('Y-m-d')) }}"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold" required>
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                {{-- SECTION 3: Batch Line Items --}}
                <div>
                    <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                        <span class="w-5 h-5 bg-red-600 text-white rounded-full flex items-center justify-center text-[9px] font-black">3</span>
                        Products Received
                        <span class="text-[9px] text-gray-400 normal-case font-medium">(each row = one tracked batch)</span>
                    </h4>

                    <div id="items-container" class="space-y-3">
                        {{-- First row --}}
                        <div class="item-row grid grid-cols-12 gap-2 items-end p-3 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="col-span-12 md:col-span-3">
                                <label class="block text-[10px] font-black text-gray-500 uppercase mb-1">
                                    Product <span class="text-red-500">*</span>
                                </label>
                                <select name="items[0][product_id]"
                                        class="w-full rounded-lg border-gray-300 focus:ring-red-600 focus:border-red-600 text-sm font-bold" required>
                                    <option value="">— Select —</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->product_id }}">{{ $p->product_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-span-4 md:col-span-2">
                                <label class="block text-[10px] font-black text-gray-500 uppercase mb-1">
                                    Qty <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="items[0][quantity_received]" min="1"
                                       class="w-full rounded-lg border-gray-300 focus:ring-red-600 focus:border-red-600 text-sm font-bold"
                                       placeholder="0" required>
                            </div>
                            <div class="col-span-4 md:col-span-2">
                                <label class="block text-[10px] font-black text-gray-500 uppercase mb-1">
                                    Unit Cost ₱ <span class="text-red-500">*</span>
                                </label>
                                <input type="number" step="0.01" min="0" name="items[0][unit_cost]"
                                       class="w-full rounded-lg border-gray-300 focus:ring-red-600 focus:border-red-600 text-sm font-bold"
                                       placeholder="0.00" required>
                            </div>
                            <div class="col-span-4 md:col-span-4">
                                <label class="block text-[10px] font-black text-gray-500 uppercase mb-1">
                                    Expiration Date <span class="text-yellow-600">⚠ Required for FIFO</span>
                                </label>
                                <input type="date" name="items[0][expiration_date]"
                                       class="w-full rounded-lg border-gray-300 focus:ring-red-600 focus:border-red-600 text-sm font-bold">
                            </div>
                            <div class="col-span-12 md:col-span-1 flex justify-end">
                                <button type="button" onclick="removeRow(this)"
                                        class="remove-btn w-8 h-8 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg items-center justify-center transition"
                                        style="display:none">
                                    <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="add-row"
                            class="mt-3 inline-flex items-center gap-2 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-black rounded-xl text-xs uppercase tracking-wider transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Another Product
                    </button>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-black rounded-xl text-sm uppercase tracking-wider transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-8 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Confirm Delivery
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const products = @json($products->map(fn($p) => ['id' => $p->product_id, 'name' => $p->product_name]));
        let rowIndex = 1;

        function buildOptions() {
            return products.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
        }

        document.getElementById('add-row').addEventListener('click', function () {
            const container = document.getElementById('items-container');
            const div = document.createElement('div');
            div.className = 'item-row grid grid-cols-12 gap-2 items-end p-3 bg-gray-50 rounded-xl border border-gray-200';
            div.innerHTML = `
                <div class="col-span-12 md:col-span-3">
                    <label class="block text-[10px] font-black text-gray-500 uppercase mb-1">Product <span class="text-red-500">*</span></label>
                    <select name="items[${rowIndex}][product_id]" class="w-full rounded-lg border-gray-300 focus:ring-red-600 focus:border-red-600 text-sm font-bold" required>
                        <option value="">— Select —</option>${buildOptions()}
                    </select>
                </div>
                <div class="col-span-4 md:col-span-2">
                    <label class="block text-[10px] font-black text-gray-500 uppercase mb-1">Qty <span class="text-red-500">*</span></label>
                    <input type="number" name="items[${rowIndex}][quantity_received]" min="1" class="w-full rounded-lg border-gray-300 focus:ring-red-600 focus:border-red-600 text-sm font-bold" placeholder="0" required>
                </div>
                <div class="col-span-4 md:col-span-2">
                    <label class="block text-[10px] font-black text-gray-500 uppercase mb-1">Unit Cost ₱ <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" min="0" name="items[${rowIndex}][unit_cost]" class="w-full rounded-lg border-gray-300 focus:ring-red-600 focus:border-red-600 text-sm font-bold" placeholder="0.00" required>
                </div>
                <div class="col-span-4 md:col-span-4">
                    <label class="block text-[10px] font-black text-gray-500 uppercase mb-1">Expiration Date <span class="text-yellow-600">⚠ Required for FIFO</span></label>
                    <input type="date" name="items[${rowIndex}][expiration_date]" class="w-full rounded-lg border-gray-300 focus:ring-red-600 focus:border-red-600 text-sm font-bold">
                </div>
                <div class="col-span-12 md:col-span-1 flex justify-end">
                    <button type="button" onclick="removeRow(this)" class="remove-btn w-8 h-8 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>`;
            container.appendChild(div);
            rowIndex++;
            updateRemoveButtons();
        });

        function removeRow(btn) {
            btn.closest('.item-row').remove();
            updateRemoveButtons();
        }

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('.item-row');
            rows.forEach(row => {
                const btn = row.querySelector('.remove-btn');
                if (btn) btn.style.display = rows.length > 1 ? 'flex' : 'none';
            });
        }
    </script>
</x-app-layout>
