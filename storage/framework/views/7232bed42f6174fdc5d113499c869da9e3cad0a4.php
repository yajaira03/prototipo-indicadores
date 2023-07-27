

<?php $__env->startSection('title', 'MAXXNET'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Editar permiso</h1>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-body">
            <?php echo Form::model($permiso, ['route' => ['admin.permiso.update', $permiso], 'method' => 'PUT' ]); ?>

                <div class="form-group">
                    <?php echo Form::label('Descripcion', 'Descripcion'); ?>

                    <?php echo Form::text('Descripcion', null, ['class' => 'form-control', 'placeholder' => 'Ingrese la descripción']); ?>


                    <?php $__errorArgs = ['Descripcion'];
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

                <?php echo Form::submit('Actualizar permiso', ['class'=> 'btn btn-primary']); ?>


            <?php echo Form:: close(); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\maxxnet\resources\views/admin/permiso/edit.blade.php ENDPATH**/ ?>