<div class="to-up" x-data="{ scrollBackTop: window.scrollY > 100 }">
    <button x-show="scrollBackTop" x-on:scroll.window="scrollBackTop = window.scrollY > 100"
        x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        class="fixed z-10 flex items-center justify-center w-12 h-12 text-white duration-300 bg-gray-500 rounded to-up-btn hover:bg-gray-600 end-4 bottom-4"
        title="<?php echo e(__('Scroll top')); ?>" x-transition x-cloak>
        <?php if (isset($component)) { $__componentOriginal7c8cb3634876f8430f20291d6ef649c1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7c8cb3634876f8430f20291d6ef649c1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.chevron-up','data' => ['class' => 'h-7 w-7']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.chevron-up'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-7 w-7']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7c8cb3634876f8430f20291d6ef649c1)): ?>
<?php $attributes = $__attributesOriginal7c8cb3634876f8430f20291d6ef649c1; ?>
<?php unset($__attributesOriginal7c8cb3634876f8430f20291d6ef649c1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7c8cb3634876f8430f20291d6ef649c1)): ?>
<?php $component = $__componentOriginal7c8cb3634876f8430f20291d6ef649c1; ?>
<?php unset($__componentOriginal7c8cb3634876f8430f20291d6ef649c1); ?>
<?php endif; ?>
    </button>
</div>
<?php /**PATH /home/john/Área de Trabalho/upload/laravel/resources/views/components/to-up.blade.php ENDPATH**/ ?>