<section x-data="filepond" class="mb-8 uploader" x-ref="result">
    <div x-show="showPlaceHolder" class="flex flex-col w-full gap-4">
        <div class="w-full h-60 skeleton"></div>
        <div class="h-12 rounded-md skeleton w-28"></div>
    </div>
    <!--[if BLOCK]><![endif]--><?php if($showUploader): ?>
        <div x-show='showUploader'>
            <div wire:ignore>
                <div class="filepond" x-ref='filepond'></div>
            </div>
            <button x-cloak x-show="showConvertBtn" x-bind:disabled="isConvertBtnDisabled" @click="convert"
                class="flex items-center mt-4 text-base leading-4 convert-btn bg-convert-btn-bg-color hover:bg-convert-btn-bg-color text-convert-btn-text-color btn opacity-95 hover:opacity-100 disabled:text-convert-btn-text-color disabled:bg-convert-btn-bg-color disabled:opacity-60">
                <?php if (isset($component)) { $__componentOriginal1b695c529ad5a6b01ccc95952ff01e01 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b695c529ad5a6b01ccc95952ff01e01 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.chevron-right','data' => ['class' => 'w-4 h-4 mb-[.15rem]','strokeWidth' => '4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.chevron-right'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4 mb-[.15rem]','stroke-width' => '4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b695c529ad5a6b01ccc95952ff01e01)): ?>
<?php $attributes = $__attributesOriginal1b695c529ad5a6b01ccc95952ff01e01; ?>
<?php unset($__attributesOriginal1b695c529ad5a6b01ccc95952ff01e01); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b695c529ad5a6b01ccc95952ff01e01)): ?>
<?php $component = $__componentOriginal1b695c529ad5a6b01ccc95952ff01e01; ?>
<?php unset($__componentOriginal1b695c529ad5a6b01ccc95952ff01e01); ?>
<?php endif; ?>
                <?php echo e(__('Convert')); ?>

            </button>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    <div class="fixed top-0 z-50 flex items-center justify-center w-full h-screen py-20 text-sky-200 bg-opacity-60 bg-slate-800 start-0 spinner"
        wire:loading.flex wire:target="convert">
        <?php if (isset($component)) { $__componentOriginal601412fbbef0367bf25b7b3df49e5e64 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal601412fbbef0367bf25b7b3df49e5e64 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.spinner','data' => ['class' => 'w-24 h-24 mx-auto animate-spin','strokeWidth' => '7']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.spinner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-24 h-24 mx-auto animate-spin','stroke-width' => '7']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal601412fbbef0367bf25b7b3df49e5e64)): ?>
<?php $attributes = $__attributesOriginal601412fbbef0367bf25b7b3df49e5e64; ?>
<?php unset($__attributesOriginal601412fbbef0367bf25b7b3df49e5e64); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal601412fbbef0367bf25b7b3df49e5e64)): ?>
<?php $component = $__componentOriginal601412fbbef0367bf25b7b3df49e5e64; ?>
<?php unset($__componentOriginal601412fbbef0367bf25b7b3df49e5e64); ?>
<?php endif; ?>
    </div>
    <!--[if BLOCK]><![endif]--><?php if($errors->any()): ?>
        <div class="flex flex-col gap-2 mb-4">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-2 p-3 text-white bg-red-500 rounded error-box">
                    <?php if (isset($component)) { $__componentOriginal18b727bf19ca2a708a3577e46475bb8a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal18b727bf19ca2a708a3577e46475bb8a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.alert','data' => ['class' => 'h-5 w-5 mb-[.15rem]','strokeWidth' => '2.25']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'h-5 w-5 mb-[.15rem]','stroke-width' => '2.25']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal18b727bf19ca2a708a3577e46475bb8a)): ?>
<?php $attributes = $__attributesOriginal18b727bf19ca2a708a3577e46475bb8a; ?>
<?php unset($__attributesOriginal18b727bf19ca2a708a3577e46475bb8a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal18b727bf19ca2a708a3577e46475bb8a)): ?>
<?php $component = $__componentOriginal18b727bf19ca2a708a3577e46475bb8a; ?>
<?php unset($__componentOriginal18b727bf19ca2a708a3577e46475bb8a); ?>
<?php endif; ?>
                    <span class="flex-1"><?php echo e($error); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
        <!--[if BLOCK]><![endif]--><?php if(empty($results)): ?>
            <a class="mt-4 text-base font-medium leading-4 text-white rounded try-btn btn btn-info"
                href="<?php echo e(localizedRoute('resolver', $slug)); ?>">
                <?php echo e(__('Try other images')); ?>

            </a>
        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    <!--[if BLOCK]><![endif]--><?php if(!empty($results)): ?>
        <div class="bg-white result">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $results['images']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $id = $result['id'];
                    $basename = $result['basename'];
                    $size = $result['size'];
                ?>
                <div class="p-2 mb-4 bg-white border rounded-md">
                    <div class="flex items-center">
                        <?php if (isset($component)) { $__componentOriginal9bc3d751aa600a11bce5205866696c2f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9bc3d751aa600a11bce5205866696c2f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.image','data' => ['class' => 'hidden text-gray-500 w-7 h-7 me-2 sm:inline-flex','strokeWidth' => '2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.image'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'hidden text-gray-500 w-7 h-7 me-2 sm:inline-flex','stroke-width' => '2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9bc3d751aa600a11bce5205866696c2f)): ?>
<?php $attributes = $__attributesOriginal9bc3d751aa600a11bce5205866696c2f; ?>
<?php unset($__attributesOriginal9bc3d751aa600a11bce5205866696c2f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9bc3d751aa600a11bce5205866696c2f)): ?>
<?php $component = $__componentOriginal9bc3d751aa600a11bce5205866696c2f; ?>
<?php unset($__componentOriginal9bc3d751aa600a11bce5205866696c2f); ?>
<?php endif; ?>
                        <span class="flex-1 max-w-[10rem] me-auto xs:max-w-[15rem] sm:max-w-[20rem] truncate">
                            <?php echo e("{$basename}.{$format}"); ?>

                        </span>
                        <span
                            class="px-2 py-3 text-sm leading-4 text-gray-500 rounded-md badge badge-ghost me-3"><?php echo e($size); ?></span>
                        <a href="<?php echo e(localizedRoute('download')); ?>/?id=<?php echo e($id); ?>&basename=<?php echo e($basename); ?>&format=<?php echo e($format); ?>"
                            class="text-base font-medium leading-4 text-white rounded download-btn btn btn-info"
                            target="_blank">
                            <?php if (isset($component)) { $__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.download','data' => ['class' => 'w-6 h-6 mb-[.15rem] hidden sm:inline-flex','strokeWidth' => '2.25']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.download'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-6 h-6 mb-[.15rem] hidden sm:inline-flex','stroke-width' => '2.25']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e)): ?>
<?php $attributes = $__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e; ?>
<?php unset($__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e)): ?>
<?php $component = $__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e; ?>
<?php unset($__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e); ?>
<?php endif; ?>
                            <?php echo e(__('Download')); ?>

                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            <div class="flex flex-wrap items-center gap-2 p-2 bg-slate-100">
                <a class="more-btn p-1 px-3 leading-4 !text-gray-400 border-2 border-gray-400 rounded hover:!text-white btn btn-outline font-medium text-base btn-info"
                    href="<?php echo e(localizedRoute('resolver', $slug)); ?>">
                    <?php echo e(__('Convert More!')); ?>

                </a>
                <button onclick="modal.showModal()"
                    class="delete-btn p-1 px-3 !text-gray-400 border-2 text-base border-gray-400 rounded btn btn-outline btn-error hover:!text-white me-auto">
                    <?php if (isset($component)) { $__componentOriginal54951bafeaab9df77e16fbbcb64bac40 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal54951bafeaab9df77e16fbbcb64bac40 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.trash','data' => ['class' => 'w-7 h-7']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.trash'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-7 h-7']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal54951bafeaab9df77e16fbbcb64bac40)): ?>
<?php $attributes = $__attributesOriginal54951bafeaab9df77e16fbbcb64bac40; ?>
<?php unset($__attributesOriginal54951bafeaab9df77e16fbbcb64bac40); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal54951bafeaab9df77e16fbbcb64bac40)): ?>
<?php $component = $__componentOriginal54951bafeaab9df77e16fbbcb64bac40; ?>
<?php unset($__componentOriginal54951bafeaab9df77e16fbbcb64bac40); ?>
<?php endif; ?>
                </button>
                <dialog id="modal" class="modal">
                    <div class="rounded modal-box">
                        <h3 class="text-xl font-medium"><?php echo e(__('Alert!')); ?></h3>
                        <hr>
                        <p class="py-4"><?php echo e(__('Are you sure you want to delete all images from the server?')); ?>

                        </p>
                        <div class="modal-action">
                            <form method="dialog">
                                <button class="rounded btn"><?php echo e(__('Cancel')); ?></button>
                                <a wire:click="deleteAll"
                                    class="text-white bg-red-500 rounded btn btn-ghost hover:bg-red-500"
                                    href="<?php echo e(localizedRoute('resolver', $slug)); ?>"><?php echo e(__('Delete')); ?></a>
                            </form>
                        </div>
                    </div>
                </dialog>
                <!--[if BLOCK]><![endif]--><?php if($results['zipId'] == null): ?>
                    <button disabled
                        class="text-base font-medium leading-4 text-white download-zip-btn btn btn-info disabled:bg-info-300"
                        target="_blanks">
                        <?php if (isset($component)) { $__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.download','data' => ['class' => 'w-6 h-6 mb-[.15rem]','strokeWidth' => '2.25']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.download'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-6 h-6 mb-[.15rem]','stroke-width' => '2.25']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e)): ?>
<?php $attributes = $__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e; ?>
<?php unset($__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e)): ?>
<?php $component = $__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e; ?>
<?php unset($__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e); ?>
<?php endif; ?>
                        <?php echo e(__('Zip unavailable')); ?>

                    </button>
                <?php else: ?>
                    <a href="<?php echo e(localizedRoute('downloadZip')); ?>/?zipId=<?php echo e($results['zipId']); ?>"
                        class="text-base font-medium leading-4 text-white download-zip-btn btn btn-info"
                        target="_blanks">
                        <?php if (isset($component)) { $__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icons.download','data' => ['class' => 'w-6 h-6 mb-[.15rem]','strokeWidth' => '2.25']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icons.download'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-6 h-6 mb-[.15rem]','stroke-width' => '2.25']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e)): ?>
<?php $attributes = $__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e; ?>
<?php unset($__attributesOriginalcb5db8d5c08be2cc48e3785b39aa322e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e)): ?>
<?php $component = $__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e; ?>
<?php unset($__componentOriginalcb5db8d5c08be2cc48e3785b39aa322e); ?>
<?php endif; ?>
                        <?php echo e(__('Download ZIP')); ?>

                    </a>
                <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        </div>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</section>
<?php /**PATH /home/john/Área de Trabalho/upload/laravel/resources/views/livewire/uploader.blade.php ENDPATH**/ ?>