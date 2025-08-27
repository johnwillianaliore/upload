<footer class="flex flex-col gap-4 p-10 footer footer-center bg-neutral text-neutral-content">
    <?php if($settings->counterEnabled): ?>
        <?php if (isset($component)) { $__componentOriginal6cca429dff631e2386df67b1f7e1cbe8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6cca429dff631e2386df67b1f7e1cbe8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.converts-count','data' => ['initialValue' => $settings->convertedCount]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('converts-count'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['initialValue' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($settings->convertedCount)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6cca429dff631e2386df67b1f7e1cbe8)): ?>
<?php $attributes = $__attributesOriginal6cca429dff631e2386df67b1f7e1cbe8; ?>
<?php unset($__attributesOriginal6cca429dff631e2386df67b1f7e1cbe8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6cca429dff631e2386df67b1f7e1cbe8)): ?>
<?php $component = $__componentOriginal6cca429dff631e2386df67b1f7e1cbe8; ?>
<?php unset($__componentOriginal6cca429dff631e2386df67b1f7e1cbe8); ?>
<?php endif; ?>
    <?php endif; ?>
    <div class="flex flex-wrap justify-center gap-4 bottom-nav">
        <?php $__currentLoopData = $navPages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(($page->location == 'footer' || $page->location == 'both') && $page->published_at?->isPast()): ?>
                <a class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                    'text-base font-medium no-underline link hover:text-white current:text-white flex-none',
                    'active' => active("pages/$page->slug"),
                ]); ?>" href="<?php echo e(localizedRoute('resolver', $page->slug)); ?>">
                    <?php echo e($page->label); ?>

                </a>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if($contactSettings->show && ($contactSettings->location == 'footer' || $contactSettings->location == 'both')): ?>
            <a class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'text-base font-medium no-underline link hover:text-white current:text-white flex-none',
                'active' => active('contact'),
            ]); ?>" href="<?php echo e(localizedRoute('contact')); ?>">
                <span><?php echo e($contactSettings->label); ?></span>
            </a>
        <?php endif; ?>
        <?php if($blogSettings->show && ($blogSettings->location == 'footer' || $blogSettings->location == 'both')): ?>
            <a class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'text-base font-medium no-underline link hover:text-white current:text-white flex-none',
                'active' => active('blog'),
            ]); ?>" href="<?php echo e(localizedRoute('blog')); ?>">
                <span><?php echo e($blogSettings->label); ?></span>
            </a>
        <?php endif; ?>
        <?php $__currentLoopData = $settings->links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($link['isVisible']): ?>
                <a class="flex-none text-base font-medium no-underline link hover:text-white" href="<?php echo e($link['url']); ?>"
                    <?php echo e($link['newTab'] ? 'target=_blank' : ''); ?>>
                    <span><?php echo e($link['label']); ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <p class="attribution"><?php echo e($settings->attribution); ?></p>
</footer>
<?php /**PATH /home/john/Área de Trabalho/upload/laravel/resources/views/components/partials/footer.blade.php ENDPATH**/ ?>