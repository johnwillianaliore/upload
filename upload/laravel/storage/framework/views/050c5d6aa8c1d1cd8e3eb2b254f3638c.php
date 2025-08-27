<nav class="<?php echo \Illuminate\Support\Arr::toCssClasses([
    'top-nav mb-14 bg-nav-bg-color text-nav-text-color not-prose',
    'sticky self-start w-full top-0 z-10' => $settings->isStickyNavbar,
]); ?>">
    <div class="container">
        <div class="hidden gap-2 px-0 navbar md:flex">
            <?php if($settings->isLogoVisible): ?>
                <div class="flex-none logo-img">
                    <a href="<?php echo e(localizedRoute('home')); ?>">
                        <img src='<?php echo e(asset("storage/{$settings->logo}")); ?>' width="<?php echo e($settings->logoWidth); ?>"
                            height="<?php echo e($settings->logoHeight); ?>" alt="logo" title="<?php echo e($settings->logoText); ?>" lazy>
                    </a>
                </div>
            <?php elseif(!empty($settings->logoText)): ?>
                <div class="flex-none logo-text">
                    <a class="text-lg font-medium" href="<?php echo e(localizedRoute('home')); ?>">
                        <?php echo e($settings->logoText); ?>

                    </a>
                </div>
            <?php endif; ?>
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex-1', 'justify-end' => !empty($settings->logoText)]); ?>">
                <ul class="gap-1 p-0 menu menu-horizontal">
                    <?php if($settings->isHomeLinkVisible): ?>
                        <li>
                            <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => active('home'), 'font-medium']); ?>" href="<?php echo e(localizedRoute('home')); ?>">
                                <?php echo e($settings->homeLabel); ?>

                            </a>
                        </li>
                    <?php endif; ?>
                    <?php $__currentLoopData = $navPages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(($page->location === 'navbar' || $page->location === 'both') && $page->published_at?->isPast()): ?>
                            <li>
                                <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => active("pages/$page->slug"), 'font-medium']); ?>" href="<?php echo e(localizedRoute('resolver', $page->slug)); ?>">
                                    <?php echo e($page->label); ?>

                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($contactSettings->show && ($contactSettings->location === 'navbar' || $contactSettings->location === 'both')): ?>
                        <li>
                            <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => active('contact'), 'font-medium']); ?>" href="<?php echo e(localizedRoute('contact')); ?>">
                                <span><?php echo e($contactSettings->label); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if($blogSettings->show && ($blogSettings->location === 'navbar' || $blogSettings->location === 'both')): ?>
                        <li>
                            <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => active('blog'), 'font-medium']); ?>" href="<?php echo e(localizedRoute('blog')); ?>">
                                <span><?php echo e($blogSettings->label); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php $__currentLoopData = $settings->links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($link['isVisible']): ?>
                            <li>
                                <a class="font-medium" href="<?php echo e($link['url']); ?>"
                                    <?php echo e($link['newTab'] ? 'target=_blank' : ''); ?>>
                                    <span><?php echo e($link['label']); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <?php if(count(locales()) > 1): ?>
                <div class="nav-end">
                    <?php if (isset($component)) { $__componentOriginal0833810ddf751288ebafc69f0fa98b01 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0833810ddf751288ebafc69f0fa98b01 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.lang-switcher','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('lang-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0833810ddf751288ebafc69f0fa98b01)): ?>
<?php $attributes = $__attributesOriginal0833810ddf751288ebafc69f0fa98b01; ?>
<?php unset($__attributesOriginal0833810ddf751288ebafc69f0fa98b01); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0833810ddf751288ebafc69f0fa98b01)): ?>
<?php $component = $__componentOriginal0833810ddf751288ebafc69f0fa98b01; ?>
<?php unset($__componentOriginal0833810ddf751288ebafc69f0fa98b01); ?>
<?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div x-data="{ expanded: false }" class="flex-col px-0 md:hidden navbar-mobile navbar">
            <div class="flex w-full gap-2">
                <?php if($settings->isLogoVisible): ?>
                    <div class="flex items-center flex-1 logo-img">
                        <a class="inline-block" href="<?php echo e(localizedRoute('home')); ?>">
                            <img src="<?php echo e(asset("storage/{$settings->logo}")); ?>" width="<?php echo e($settings->logoWidth); ?>"
                                height="<?php echo e($settings->logoHeight); ?>" alt="logo" title="<?php echo e($settings->logoText); ?>"
                                lazy>
                        </a>
                    </div>
                <?php else: ?>
                    <?php if(!empty($settings->logoText)): ?>
                        <h2 class="logo-text">
                            <a class="text-lg font-medium" href="<?php echo e(localizedRoute('home')); ?>">
                                <?php echo e($settings->logoText); ?>

                            </a>
                        </h2>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if(count(locales()) > 1): ?>
                    <div class="flex-none">
                        <?php if (isset($component)) { $__componentOriginal0833810ddf751288ebafc69f0fa98b01 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0833810ddf751288ebafc69f0fa98b01 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.lang-switcher','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('lang-switcher'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0833810ddf751288ebafc69f0fa98b01)): ?>
<?php $attributes = $__attributesOriginal0833810ddf751288ebafc69f0fa98b01; ?>
<?php unset($__attributesOriginal0833810ddf751288ebafc69f0fa98b01); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0833810ddf751288ebafc69f0fa98b01)): ?>
<?php $component = $__componentOriginal0833810ddf751288ebafc69f0fa98b01; ?>
<?php unset($__componentOriginal0833810ddf751288ebafc69f0fa98b01); ?>
<?php endif; ?>
                    </div>
                <?php endif; ?>
                <div class="ms-auto">
                    <button @click="expanded = !expanded"
                        class="border border-gray-400 border-solid btn btn-square btn-ghost">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            class="w-6 h-6 text-gray-500 stroke-current"
                            :class="{ 'block': !expanded, 'hidden': expanded }" x-transition>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg class="hidden w-6 h-6 text-gray-500 stroke-current"
                            :class="{ 'block': expanded, 'hidden': !(expanded) }" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" x-transition>
                            </path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="w-full mt-2" x-show="expanded" x-collapse x-cloak>
                <ul class="w-full gap-1 p-0 navbar-links menu menu-vertical">
                    <?php if($settings->isHomeLinkVisible): ?>
                        <li>
                            <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => active('home'), 'font-medium']); ?>" href="<?php echo e(localizedRoute('home')); ?>">
                                <span><?php echo e($settings->homeLabel); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php $__currentLoopData = $navPages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(($page->location === 'navbar' or $page->location === 'both') and $page->published_at?->isPast()): ?>
                            <li>
                                <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => active("pages/$page->slug"), 'font-medium']); ?>" href="<?php echo e(localizedRoute('resolver', $page->slug)); ?>">
                                    <span><?php echo e($page->label); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php if($contactSettings->location === 'navbar' || $contactSettings->location === 'both'): ?>
                        <li>
                            <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => active('contact'), 'font-medium']); ?>" href="<?php echo e(localizedRoute('contact')); ?>">
                                <span><?php echo e($contactSettings->label); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if($blogSettings->location === 'navbar' || $blogSettings->location === 'both'): ?>
                        <li>
                            <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => active('blog'), 'font-medium']); ?>" href="<?php echo e(localizedRoute('blog')); ?>">
                                <span><?php echo e($blogSettings->label); ?></span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php $__currentLoopData = $settings->links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($link['isVisible']): ?>
                            <li>
                                <a href="<?php echo e($link['url']); ?>" <?php echo e($link['newTab'] ? 'target="_blank"' : ''); ?>>
                                    <span><?php echo e($link['label']); ?></span>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>
</nav>
<?php /**PATH /home/john/Área de Trabalho/upload/laravel/resources/views/components/partials/navbar.blade.php ENDPATH**/ ?>