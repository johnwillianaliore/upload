<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div id="converter">
        <header class="mb-10 text-center">
            <h2 class="mb-4 text-3xl font-medium"><?php echo e($headerTitle); ?></h2>
            <h4 class="text-lg"><?php echo e($headerSubtitle); ?></h4>
        </header>
        <?php if($showTopAd): ?>
            <div class="mb-8 top-ad">
                <?php echo $adSettings->topAdCode; ?>

            </div>
        <?php endif; ?>
        <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('uploader', ['slug' => $slug,'format' => $format]);

$__html = app('livewire')->mount($__name, $__params, 'lw-3728093526-0', $__slots ?? [], get_defined_vars());

echo $__html;

unset($__html);
unset($__name);
unset($__params);
unset($__split);
if (isset($__slots)) unset($__slots);
?>
        <?php if($showMiddleAd): ?>
            <div class="mb-8 middle-ad">
                <?php echo $adSettings->middleAdCode; ?>

            </div>
        <?php endif; ?>
        <section class="mb-8 prose about">
            <?php echo $description; ?>

        </section>
        <?php
            $converters = collect(converters())
                ->filter(fn($converter) => $converter['format'] !== $format)
                ->toArray();
        ?>
        <section class="mb-8 converters-links">
            <h4 class="mb-4 text-xl font-medium">More Converters</h4>
            <div class="grid grid-cols-2 gap-6 md:grid-cols-3">
                <?php $__currentLoopData = $converters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $converter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($converter['enabled']): ?>
                        <a class="font-medium converter-link opacity-80 hover:opacity-100"
                            href="<?php echo e(localizedRoute('resolver', $slugs->{$converter['name']})); ?>">
                            <?php echo e($converter['title']); ?>

                        </a>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
        <?php if($showBottomAd): ?>
            <div class="mb-8 bottom-ad">
                <?php echo $adSettings->bottomAdCode; ?>

            </div>
        <?php endif; ?>
        <?php if($showShareButtons): ?>
            <?php if (isset($component)) { $__componentOriginalc1c8d407c0033cbea37df3c488b9a3b1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1c8d407c0033cbea37df3c488b9a3b1 = $attributes; } ?>
<?php $component = App\View\Components\ShareButtons::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('share-buttons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\ShareButtons::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc1c8d407c0033cbea37df3c488b9a3b1)): ?>
<?php $attributes = $__attributesOriginalc1c8d407c0033cbea37df3c488b9a3b1; ?>
<?php unset($__attributesOriginalc1c8d407c0033cbea37df3c488b9a3b1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc1c8d407c0033cbea37df3c488b9a3b1)): ?>
<?php $component = $__componentOriginalc1c8d407c0033cbea37df3c488b9a3b1; ?>
<?php unset($__componentOriginalc1c8d407c0033cbea37df3c488b9a3b1); ?>
<?php endif; ?>
        <?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /home/john/Área de Trabalho/upload/laravel/resources/views/pages/converter.blade.php ENDPATH**/ ?>