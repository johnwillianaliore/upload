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
<?php if (isset($component)) { $__componentOriginal5eda349b622957f479c120e4d500a26a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5eda349b622957f479c120e4d500a26a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.formats.eps','data' => ['class' => $class]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.formats.eps'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($class)]); ?>

<?php echo e($slot ?? ""); ?>

 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5eda349b622957f479c120e4d500a26a)): ?>
<?php $attributes = $__attributesOriginal5eda349b622957f479c120e4d500a26a; ?>
<?php unset($__attributesOriginal5eda349b622957f479c120e4d500a26a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5eda349b622957f479c120e4d500a26a)): ?>
<?php $component = $__componentOriginal5eda349b622957f479c120e4d500a26a; ?>
<?php unset($__componentOriginal5eda349b622957f479c120e4d500a26a); ?>
<?php endif; ?><?php /**PATH /home/john/Área de Trabalho/upload/laravel/storage/framework/views/fa4da3df13041149c55390df5d58f0eb.blade.php ENDPATH**/ ?>