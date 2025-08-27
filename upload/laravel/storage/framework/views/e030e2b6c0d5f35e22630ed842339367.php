<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <?php if($noIndex): ?>
        <meta name="robots" content="noindex,nofollow">
    <?php endif; ?>
    <link rel="shortcut icon" href="<?php echo e(asset('/storage/favicon.webp')); ?>" type="image/x-icon">
    <?php echo SEOMeta::generate(); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?php echo e(asset('css/brand.css')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/css/share-buttons.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php if(!empty($generalSettings->headerTags)): ?>
        <?php echo $generalSettings->headerTags; ?>

    <?php endif; ?>
    <?php if(!empty($generalSettings->analyticsId)): ?>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo e($generalSettings->analyticsId); ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', '<?php echo e($generalSettings->analyticsId); ?>');
        </script>
    <?php endif; ?>
    <style>
        [x-cloak] {
            display: none !important;
        }

        :root {
            --bg-color: <?php echo e($styleSettings->bgColor); ?>;
            --text-color: <?php echo e($styleSettings->textColor); ?>;
            --nav-bg-color: <?php echo e($styleSettings->navBgColor); ?>;
            --nav-text-color: <?php echo e($styleSettings->navTextColor); ?>;
            --uploader-bg-color: <?php echo e($styleSettings->uploaderBgColor); ?>;
            --uploader-text-color: <?php echo e($styleSettings->uploaderTextColor); ?>;
            --uploader-bar-text-color: <?php echo e($styleSettings->uploadBarTextColor); ?>;
            --uploader-bar-success-bg-color: <?php echo e($styleSettings->uploadBarSuccessBgColor); ?>;
            --uploader-bar-error-bg-color: <?php echo e($styleSettings->uploadBarErrorBgColor); ?>;
            --browse-btn-bg-color: <?php echo e($styleSettings->browseBtnBgColor); ?>;
            --browse-btn-text-color: <?php echo e($styleSettings->browseBtnTextColor); ?>;
            --convert-btn-bg-color: <?php echo e($styleSettings->convertBtnBgColor); ?>;
            --convert-btn-text-color: <?php echo e($styleSettings->convertBtnTextColor); ?>;
            --card-bg-color: <?php echo e($styleSettings->cardBgColor); ?>;
            --card-text-color: <?php echo e($styleSettings->cardTextColor); ?>;
            --card-hover-bg-color: <?php echo e($styleSettings->cardHoverBgColor); ?>;
            --card-hover-text-color: <?php echo e($styleSettings->cardHoverTextColor); ?>;
        }

        <?php echo e($styleSettings->customCSS); ?>

    </style>
</head>
<?php /**PATH /home/john/Área de Trabalho/upload/laravel/resources/views/components/partials/head.blade.php ENDPATH**/ ?>