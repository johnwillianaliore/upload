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
    <div id="home-page">
        <header class="mb-10 text-center">
            <h2 class="mb-4 text-3xl font-medium"><?php echo e($settings->headerTitle); ?></h2>
            <h4 class="text-lg"><?php echo e($settings->headerSubtitle); ?></h4>
        </header>
        <?php if($settings->topAd): ?>
            <div class="mb-8 top-ad">
                <?php echo $adSettings->topAdCode; ?>

            </div>
        <?php endif; ?>
        <?php
            $items = collect(converters())
                ->map(fn($converter) => $converter['enabled'])
                ->toArray();
            $showConverters = in_array(true, $items);
        ?>
        <?php if($showConverters): ?>
            <section class="mb-8 cards">
                <div class="grid grid-cols-2 gap-6 md:grid-cols-3">
                    <?php $__currentLoopData = converters(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $converter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($converter['enabled']): ?>
                            <a class="relative p-4 hover:scale-105 text-center duration-300 rounded-md card text-card-text-color bg-card-bg-color shadow-hover hover:bg-card-hover-bg-color hover:text-card-hover-text-color"
                                href="<?php echo e(localizedRoute('resolver', $slugs->{$converter['name']})); ?>">
                                <?php if($converter['views']): ?>
                                    <span
                                        class="absolute flex items-center text-xs rounded-lg card-views badge badge-ghost top-2 end-2">
                                        <?php if (isset($component)) { $__componentOriginal95d0561691888b1ea30e4dcd205f4e99 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal95d0561691888b1ea30e4dcd205f4e99 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.eye','data' => ['class' => 'w-4 h-4 me-1','strokeWidth' => '2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.eye'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4 me-1','strokeWidth' => '2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal95d0561691888b1ea30e4dcd205f4e99)): ?>
<?php $attributes = $__attributesOriginal95d0561691888b1ea30e4dcd205f4e99; ?>
<?php unset($__attributesOriginal95d0561691888b1ea30e4dcd205f4e99); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal95d0561691888b1ea30e4dcd205f4e99)): ?>
<?php $component = $__componentOriginal95d0561691888b1ea30e4dcd205f4e99; ?>
<?php unset($__componentOriginal95d0561691888b1ea30e4dcd205f4e99); ?>
<?php endif; ?>
                                        <?php echo e($converter['views']); ?>

                                    </span>
                                <?php endif; ?>
                                <div
                                    class="flex items-center justify-center w-20 h-20 mx-auto mb-4 rounded-full card-icon bg-zinc-50">
                                    <?php if (isset($component)) { $__componentOriginal511d4862ff04963c3c16115c05a86a9d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal511d4862ff04963c3c16115c05a86a9d = $attributes; } ?>
<?php $component = Illuminate\View\DynamicComponent::resolve(['component' => $converter['icon']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dynamic-component'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\DynamicComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'text-card-hover-bg-color w-14 h-14']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $attributes = $__attributesOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__attributesOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal511d4862ff04963c3c16115c05a86a9d)): ?>
<?php $component = $__componentOriginal511d4862ff04963c3c16115c05a86a9d; ?>
<?php unset($__componentOriginal511d4862ff04963c3c16115c05a86a9d); ?>
<?php endif; ?>
                                </div>
                                <h4 class="block mb-3 text-base font-medium text-center card-title">
                                    <?php echo e($converter['entryTitle']); ?>

                                </h4>
                                <p class="text-sm card-subtitle"><?php echo e($converter['entrySummary']); ?></p>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
            <?php if($settings->content): ?>
                <?php if($settings->middleAd): ?>
                    <div class="mb-8 middle-ad">
                        <?php echo $adSettings->middleAdCode; ?>

                    </div>
                <?php endif; ?>
                <section class="mb-8 prose about">
                    <?php echo $settings->content; ?>

                </section>
            <?php endif; ?>
            <?php if($settings->bottomAd): ?>
                <div class="mb-8 bottom-ad">
                    <?php echo $adSettings->bottomAdCode; ?>

                </div>
            <?php endif; ?>
            <?php if($settings->showShareButtons): ?>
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
        <?php else: ?>
            <section class="mb-8">
                <div class="container">
                    <h4 class="text-lg font-medium text-center no-converter">
                        <?php echo e(__('No Converter')); ?>

                    </h4>
                </div>
            </section>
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
<?php /**PATH /home/john/Área de Trabalho/upload/laravel/resources/views/pages/home.blade.php ENDPATH**/ ?>