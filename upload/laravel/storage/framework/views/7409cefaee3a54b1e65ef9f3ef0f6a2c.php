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
<?php if (isset($component)) { $__componentOriginald71e85be62536a1617487cd094e98f99 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald71e85be62536a1617487cd094e98f99 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.formats.png','data' => ['class' => $class]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.formats.png'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($class)]); ?>

<?php echo e($slot ?? ""); ?>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald71e85be62536a1617487cd094e98f99)): ?>
<?php $attributes = $__attributesOriginald71e85be62536a1617487cd094e98f99; ?>
<?php unset($__attributesOriginald71e85be62536a1617487cd094e98f99); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald71e85be62536a1617487cd094e98f99)): ?>
<?php $component = $__componentOriginald71e85be62536a1617487cd094e98f99; ?>
<?php unset($__componentOriginald71e85be62536a1617487cd094e98f99); ?>
<?php endif; ?><?php /**PATH /home/john/Área de Trabalho/upload/laravel/storage/framework/views/a9eb6fef2c526a4d9ce0f3c139e8b95d.blade.php ENDPATH**/ ?>