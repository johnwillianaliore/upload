<aside class="<?php echo \Illuminate\Support\Arr::toCssClasses(['lg:col-span-1', 'sticky self-start top-8' => $isSticky]); ?>">
    <?php if($showAd): ?>
        <div class="mb-8 sidebar-ad">
            <?php echo $adSettings->sidebarAdCode; ?>

        </div>
    <?php endif; ?>
    <div class="recent-posts">
        <h2 class="mb-3 text-2xl font-medium"><?php echo e(__('Popular Converters')); ?></h2>
        <?php if($popularConverters->isEmpty()): ?>
            <p><?php echo e(__('No popular converter yet. Please checkback later.')); ?></p>
        <?php else: ?>
            <ul class="p-0 list-none">
                <?php $__currentLoopData = $popularConverters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $converter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="mb-2 last:mb-0">
                        <div class="flex items-center gap-1">
                            <a href="/<?php echo e($converter->slug); ?>" class="flex-1 truncate hover:text-sky-700">
                                <?php echo e($converter->title); ?>

                            </a>
                            <span class="flex items-center text-[.60rem] meta-views">
                                <?php if (isset($component)) { $__componentOriginal95d0561691888b1ea30e4dcd205f4e99 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal95d0561691888b1ea30e4dcd205f4e99 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.eye','data' => ['class' => 'w-4 h-4 mb-[.15rem] me-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.eye'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4 mb-[.15rem] me-1']); ?>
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
                                <?php echo e($converter->views); ?>

                            </span>
                        </div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php endif; ?>
    </div>
    <?php if(!Route::is('blog')): ?>
        <?php if($recentPosts): ?>
            <div class="mt-8 recent-posts">
                <h2 class="mb-3 text-2xl font-medium"><?php echo e(__('Recent Posts')); ?></h2>
                <?php if($recentPosts->isEmpty()): ?>
                    <p><?php echo e(__('No posts yet. Please checkback later.')); ?></p>
                <?php else: ?>
                    <ul class="p-0 list-none">
                        <?php $__currentLoopData = $recentPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="mb-2 last:mb-0">
                                <a href="/<?php echo e($post->slug); ?>" class="truncate hover:text-sky-700">
                                    <?php echo e($post->title); ?>

                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</aside>
<?php /**PATH /home/john/Área de Trabalho/upload/laravel/resources/views/components/partials/sidebar.blade.php ENDPATH**/ ?>