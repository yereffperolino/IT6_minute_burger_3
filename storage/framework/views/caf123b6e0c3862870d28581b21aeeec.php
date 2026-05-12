<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('suppliers.index')); ?>" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Supplier <span class="text-red-600">Profile</span>
            </h2>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="max-w-3xl mx-auto space-y-4">

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-400 to-yellow-500 px-6 py-6">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-yellow-700 text-[10px] font-black uppercase tracking-widest mb-1">
                            Supplier ID #<?php echo e($supplier->supplier_id); ?>

                        </p>
                        <h3 class="text-2xl font-black italic uppercase tracking-tight text-red-900">
                            <?php echo e($supplier->full_name); ?>

                        </h3>
                        <?php if($supplier->full_address): ?>
                            <p class="text-red-800 text-sm font-medium mt-1">
                                📍 <?php echo e($supplier->full_address); ?>

                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="w-12 h-12 bg-red-600 rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            
            <div class="grid grid-cols-3 divide-x divide-gray-100 border-b border-gray-100">
                <div class="p-4 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">First Name</p>
                    <p class="font-bold text-gray-800"><?php echo e($supplier->first_name); ?></p>
                </div>
                <div class="p-4 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Middle Name</p>
                    <p class="font-bold text-gray-800"><?php echo e($supplier->middle_name ?? '—'); ?></p>
                </div>
                <div class="p-4 text-center">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Last Name</p>
                    <p class="font-bold text-gray-800"><?php echo e($supplier->last_name); ?></p>
                </div>
            </div>

            
            <div class="grid grid-cols-2 divide-x divide-gray-100">
                <div class="p-5">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Phone Number</p>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <p class="font-bold text-gray-800"><?php echo e($supplier->phone_number ?? 'Not provided'); ?></p>
                    </div>
                </div>
                <div class="p-5">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Email Address</p>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <p class="font-bold text-gray-800"><?php echo e($supplier->email ?? 'Not provided'); ?></p>
                    </div>
                </div>
            </div>

            
            <?php if($supplier->address || $supplier->city): ?>
            <div class="p-5 border-t border-gray-100">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Address</p>
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <div>
                        <?php if($supplier->address): ?>
                            <p class="font-bold text-gray-800"><?php echo e($supplier->address); ?></p>
                        <?php endif; ?>
                        <?php if($supplier->city): ?>
                            <p class="text-sm font-medium text-gray-600"><?php echo e($supplier->city); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h4 class="font-black text-gray-700 uppercase text-xs tracking-widest mb-3">Delivery History</h4>
            <div class="flex items-center gap-3 p-4 bg-gray-50 rounded-xl">
                <svg class="w-8 h-8 text-gray-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <div>
                    <p class="font-bold text-gray-600 text-sm"><?php echo e($supplier->deliveryHeaders->count()); ?> delivery record(s)</p>
                    <p class="text-xs text-gray-400">Tracked automatically when stock is received.</p>
                </div>
            </div>
        </div>

        
        <div class="flex items-center justify-between">
            <a href="<?php echo e(route('suppliers.index')); ?>"
               class="px-5 py-2.5 bg-white hover:bg-gray-50 text-gray-600 font-black rounded-xl text-sm uppercase tracking-wider shadow-sm border border-gray-200 transition">
                ← Back to List
            </a>
            <div class="flex gap-3">
                <a href="<?php echo e(route('suppliers.edit', $supplier)); ?>"
                   class="px-5 py-2.5 bg-yellow-400 hover:bg-yellow-500 text-red-900 font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                    Edit Supplier
                </a>
                <form action="<?php echo e(route('suppliers.destroy', $supplier)); ?>" method="POST"
                      onsubmit="return confirm('Permanently delete this supplier?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit"
                            class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Laravel\it6minuteBurger\resources\views\suppliers\show.blade.php ENDPATH**/ ?>