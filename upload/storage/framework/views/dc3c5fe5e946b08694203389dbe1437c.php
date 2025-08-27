<?php extract(collect($attributes->getAttributes())->mapWithKeys(function ($value, $key) { return [Illuminate\Support\Str::camel(str_replace([':', '.'], ' ', $key)) => $value]; })->all(), EXTR_SKIP); ?>
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['class']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['class']); ?>
<?php foreach (array_filter((['class']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<?php if (isset($component)) { $__componentOriginal60234ca18261cce554f7cb1086e37ffe = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal60234ca18261cce554f7cb1086e37ffe = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.formats.heif','data' => ['class' => $class]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.formats.heif'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($class)]); ?>

<?php echo e($slot ?? ""); ?>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal60234ca18261cce554f7cb1086e37ffe)): ?>
<?php $attributes = $__attributesOriginal60234ca18261cce554f7cb1086e37ffe; ?>
<?php unset($__attributesOriginal60234ca18261cce554f7cb1086e37ffe); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal60234ca18261cce554f7cb1086e37ffe)): ?>
<?php $component = $__componentOriginal60234ca18261cce554f7cb1086e37ffe; ?>
<?php unset($__componentOriginal60234ca18261cce554f7cb1086e37ffe); ?>
<?php endif; ?><?php /**PATH /home/john/Área de Trabalho/upload/laravel/storage/framework/views/e2466e3d88fa5fd2af5c0964ec679b85.blade.php ENDPATH**/ ?>