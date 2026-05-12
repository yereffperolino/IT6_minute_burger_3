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
            <a href="<?php echo e(route('suppliers.show', $supplier)); ?>" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="font-black text-xl text-gray-800 uppercase italic">
                Edit <span class="text-red-600">Supplier</span>
            </h2>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 bg-yellow-400 flex items-center gap-3">
                <div class="w-8 h-8 bg-black/10 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-red-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-black text-red-900 uppercase text-sm tracking-wider">Editing: <?php echo e($supplier->full_name); ?></h3>
                    <p class="text-red-800 text-xs font-medium">Supplier ID #<?php echo e($supplier->supplier_id); ?></p>
                </div>
            </div>

            <form action="<?php echo e(route('suppliers.update', $supplier)); ?>" method="POST" class="p-6 space-y-5">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

                <?php if($errors->any()): ?>
                    <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                        <p class="text-xs font-black text-red-700 uppercase mb-2">Please fix the following errors:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="text-xs text-red-600 font-medium"><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Contact Person</p>
                    <div class="grid grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                First Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="first_name"
                                   value="<?php echo e(old('first_name', $supplier->first_name)); ?>"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   required>
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Middle Name
                                <span class="text-gray-400 font-medium normal-case">(optional)</span>
                            </label>
                            <input type="text" name="middle_name"
                                   value="<?php echo e(old('middle_name', $supplier->middle_name)); ?>"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">
                                Last Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="last_name"
                                   value="<?php echo e(old('last_name', $supplier->last_name)); ?>"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   required>
                        </div>
                    </div>
                </div>

                
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Contact Information</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Phone Number</label>
                            <input type="text" name="phone_number"
                                   value="<?php echo e(old('phone_number', $supplier->phone_number)); ?>"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="09XX-XXX-XXXX">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Email Address</label>
                            <input type="email" name="email"
                                   value="<?php echo e(old('email', $supplier->email)); ?>"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="supplier@example.com">
                        </div>
                    </div>
                </div>

                
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Address</p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">Address</label>
                            <input type="text" name="address"
                                   value="<?php echo e(old('address', $supplier->address)); ?>"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="123 Rizal St., Brgy. San Jose">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-gray-600 uppercase tracking-wider mb-1.5">City</label>
                            <input type="text" name="city"
                                   value="<?php echo e(old('city', $supplier->city)); ?>"
                                   class="w-full rounded-xl border-gray-300 focus:ring-red-600 focus:border-red-600 shadow-sm font-bold"
                                   placeholder="Sta. Maria, Bulacan">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="<?php echo e(route('suppliers.show', $supplier)); ?>"
                       class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-black rounded-xl text-sm uppercase tracking-wider transition">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-xl text-sm uppercase tracking-wider shadow-md transition-all duration-200 active:scale-95">
                        Update Supplier
                    </button>
                </div>
            </form>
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
<?php /**PATH C:\Laravel\it6minuteBurger\resources\views\suppliers\edit.blade.php ENDPATH**/ ?>