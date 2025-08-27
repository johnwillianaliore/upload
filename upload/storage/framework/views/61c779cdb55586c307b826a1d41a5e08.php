<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['noIndex' => $settings->noIndex]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['noIndex' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($settings->noIndex)]); ?>
    <div id="blog-page">
        <?php if(!count($posts)): ?>
            <p class="my-20 text-center no-posts"><?php echo e(__('No posts yet. Please checkback later.')); ?></p>
        <?php else: ?>
            <header class="mb-12">
                <h1><?php echo e($settings->headerTitle); ?></h1>
                <p><?php echo e($settings->headerSubtitle); ?></p>
            </header>
            <?php if($settings->topAd): ?>
                <div class="mb-8 top-ad">
                    <?php echo $adSettings->topAdCode; ?>

                </div>
            <?php endif; ?>
            <section class="grid gap-6 xs:grid-cols-2 md:grid-cols-3">
                <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="flex flex-col entry bg-zinc-50">
                        <?php if($post->thumbnail): ?>
                            <div class="h-48 bg-center bg-no-repeat bg-cover xs:h-32 entry-thumbnail"
                                style="background-image: url(<?php echo e(asset('/storage/' . $post->thumbnail)); ?>);">
                            </div>
                        <?php endif; ?>
                        <div class="p-4">
                            <h2 class="mb-1 text-base font-medium entry-title">
                                <a class="text-gray-700 no-underline transition-colors hover:text-blue-500"
                                    href="<?php echo e(localizedRoute('resolver', $post->slug)); ?>">
                                    <?php echo e($post->title); ?>

                                </a>
                            </h2>
                            <?php if (isset($component)) { $__componentOriginal04cdfd1c7f91de17d2dc269c79e5c4a0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal04cdfd1c7f91de17d2dc269c79e5c4a0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.partials.post-meta','data' => ['post' => $post]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('partials.post-meta'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['post' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($post)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal04cdfd1c7f91de17d2dc269c79e5c4a0)): ?>
<?php $attributes = $__attributesOriginal04cdfd1c7f91de17d2dc269c79e5c4a0; ?>
<?php unset($__attributesOriginal04cdfd1c7f91de17d2dc269c79e5c4a0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal04cdfd1c7f91de17d2dc269c79e5c4a0)): ?>
<?php $component = $__componentOriginal04cdfd1c7f91de17d2dc269c79e5c4a0; ?>
<?php unset($__componentOriginal04cdfd1c7f91de17d2dc269c79e5c4a0); ?>
<?php endif; ?>
                            <p class="mb-2 text-sm text-gray-500 entry-snippet"><?php echo e(Str::limit($post->snippet, 150)); ?></p>
                            <a href="<?php echo e(localizedRoute('resolver', $post->slug)); ?>" class="h-auto min-h-0 py-3 leading-4 text-blue-600 bg-transparent border-blue-600 rounded btn-read-more btn hover:bg-transparent hover:border-blue-600"><?php echo e(__('Read more')); ?></a>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            </section>
            <?php echo e($posts->links()); ?>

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
<?php /**PATH /home/john/Área de Trabalho/upload/laravel/resources/views/pages/blog.blade.php ENDPATH**/ ?>