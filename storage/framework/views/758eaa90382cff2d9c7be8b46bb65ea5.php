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
        <h2 class="font-black text-xl text-gray-800 uppercase italic leading-tight">
            Product <span class="text-red-600">Masterlist</span>
        </h2>
     <?php $__env->endSlot(); ?>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-widest">#</th>
                        <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-widest">Product Name</th>
                        <th class="px-6 py-3.5 text-center text-[10px] font-black uppercase tracking-widest">Total Stock</th>
                        <th class="px-6 py-3.5 text-center text-[10px] font-black uppercase tracking-widest">Min Level</th>
                        <th class="px-6 py-3.5 text-center text-[10px] font-black uppercase tracking-widest">Active Batches</th>
                        <th class="px-6 py-3.5 text-center text-[10px] font-black uppercase tracking-widest">Status</th>
                        <th class="px-6 py-3.5 text-right text-[10px] font-black uppercase tracking-widest">
                            <div class="flex items-center justify-end gap-3">
                                <span>Actions</span>
                                <a href="<?php echo e(route('inventory.create')); ?>"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white font-black rounded-lg text-[10px] uppercase tracking-wider transition active:scale-95">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Add Product
                                </a>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-yellow-50 transition-colors duration-100">
                        <td class="px-6 py-3.5 text-xs font-bold text-gray-400"><?php echo e($loop->iteration); ?></td>
                        <td class="px-6 py-3.5">
                            <span class="font-black text-sm text-gray-900 uppercase"><?php echo e($product->product_name); ?></span>
                        </td>
                        <td class="px-6 py-3.5 text-center font-black text-base
                            <?php echo e($product->total_quantity <= $product->min_stock_level ? 'text-red-600' : 'text-gray-800'); ?>">
                            <?php echo e($product->total_quantity); ?>

                        </td>
                        <td class="px-6 py-3.5 text-center text-sm font-bold text-gray-500">
                            <?php echo e($product->min_stock_level); ?>

                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 text-[10px] font-black rounded-full uppercase border border-blue-200">
                                <?php echo e($product->active_batches_count); ?> batch<?php echo e($product->active_batches_count != 1 ? 'es' : ''); ?>

                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <?php if($product->total_quantity <= $product->min_stock_level): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-100 text-red-700 text-[10px] font-black rounded-full uppercase border border-red-200">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                                    Low Stock
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-green-100 text-green-700 text-[10px] font-black rounded-full uppercase border border-green-200">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                    Normal
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="<?php echo e(route('inventory.show', $product)); ?>"
                                   class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-black rounded-lg uppercase transition">
                                    View
                                </a>
                                <a href="<?php echo e(route('inventory.edit', $product)); ?>"
                                   class="px-3 py-1.5 bg-yellow-50 hover:bg-yellow-100 text-yellow-700 text-xs font-black rounded-lg uppercase transition">
                                    Edit
                                </a>
                                <form action="<?php echo e(route('inventory.destroy', $product)); ?>" method="POST"
                                      onsubmit="return confirm('Delete this product? This cannot be undone.')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-black rounded-lg uppercase transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3 text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                <p class="font-black uppercase text-sm">No products found</p>
                                <a href="<?php echo e(route('inventory.create')); ?>"
                                   class="px-4 py-2 bg-red-600 text-white font-black rounded-xl text-xs uppercase shadow-md hover:bg-red-700 transition">
                                    Add First Product
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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
<?php /**PATH C:\Laravel\it6minuteBurger\resources\views\inventory\index.blade.php ENDPATH**/ ?>