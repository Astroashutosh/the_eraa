<?php echo $__env->make('layouts.front.auth_header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->yieldContent('content'); ?>

<?php echo $__env->make('layouts.front.auth_footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/layouts/front/auth_app.blade.php ENDPATH**/ ?>