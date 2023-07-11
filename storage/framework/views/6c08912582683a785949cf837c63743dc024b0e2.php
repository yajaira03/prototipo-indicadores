

<?php $__env->startSection('title', 'MAXXNET'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Crear nuevo permiso</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-body">
            <?php echo Form::open(['route' => 'admin.permiso.store']); ?>

                <div class="form-group">
                    <?php echo Form::label('descripcion', 'descripcion'); ?>

                    <?php echo Form::text('description', null, ['class' => 'form-control', 'placeholder' => 'Ingrese  la descripción']); ?>


                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                      <span class="text-danger"><?php echo e($message); ?></span>  
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <?php echo Form::submit('Crear permiso', ['class'=> 'btn btn-primary']); ?>


            <?php echo Form:: close(); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\maxxnet\resources\views/admin/permiso/create.blade.php ENDPATH**/ ?>