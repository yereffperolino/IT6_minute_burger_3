<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-gray-800 uppercase italic leading-tight">
            Supplier <span class="text-red-600">Network</span>
        </h2>
    </x-slot>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-widest">#</th>
                        <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-widest">Full Name</th>
                        <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-widest">Phone</th>
                        <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-widest">Email</th>
                        <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-widest">City</th>
                        <th class="px-6 py-3.5 text-right text-[10px] font-black uppercase tracking-widest">
                            <div class="flex items-center justify-end gap-3">
                                <span>Actions</span>
                                <a href="{{ route('suppliers.create') }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-lg text-[10px] uppercase tracking-wider transition active:scale-95">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Add Supplier
                                </a>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($suppliers as $supplier)
                    <tr class="hover:bg-yellow-50 transition-colors duration-100">
                        <td class="px-6 py-3.5 text-xs font-bold text-gray-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-3.5">
                            <span class="font-black text-sm text-gray-900 uppercase">{{ $supplier->full_name }}</span>
                        </td>
                        <td class="px-6 py-3.5 text-sm font-medium text-gray-600">
                            {{ $supplier->phone_number ?? '—' }}
                        </td>
                        <td class="px-6 py-3.5 text-sm font-medium text-gray-600">
                            {{ $supplier->email ?? '—' }}
                        </td>
                        <td class="px-6 py-3.5 text-sm font-medium text-gray-600">
                            {{ $supplier->city ?? '—' }}
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('suppliers.show', $supplier) }}"
                                   class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-black rounded-lg uppercase transition">
                                    View
                                </a>
                                <a href="{{ route('suppliers.edit', $supplier) }}"
                                   class="px-3 py-1.5 bg-yellow-50 hover:bg-yellow-100 text-yellow-700 text-xs font-black rounded-lg uppercase transition">
                                    Edit
                                </a>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST"
                                      onsubmit="return confirm('Delete this supplier?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-black rounded-lg uppercase transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3 text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <p class="font-black uppercase text-sm">No suppliers found</p>
                                <a href="{{ route('suppliers.create') }}"
                                   class="px-4 py-2 bg-red-600 text-white font-black rounded-xl text-xs uppercase shadow-md hover:bg-red-700 transition">
                                    Add First Supplier
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suppliers->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
