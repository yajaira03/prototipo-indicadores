

<?php $__env->startSection('title', 'MAXXNET'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Editar módulo</h1>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="card">
        <div class="card-body">
            <?php echo Form::model($modulo, ['route' => ['admin.modulo.update', $modulo], 'method' => 'PUT' ]); ?>

                <div class="form-group">
                    <?php echo Form::label('Nombre', 'Nombre'); ?>

                    <?php echo Form::text('Nombre', null, ['class' => 'form-control', 'placeholder' => 'Ingrese el nombre del módulo']); ?>


                    <?php $__errorArgs = ['Nombre'];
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

                <div class="form-group">
                    <?php echo Form::label('Descripcion', 'Descripcion'); ?>

                    <?php echo Form::text('Descripcion', null, ['class' => 'form-control', 'placeholder' => 'Ingrese la descripción del módulo']); ?>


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

                <?php echo Form::submit('Actualizar módulo', ['class'=> 'btn btn-primary']); ?>


            <?php echo Form:: close(); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\maxxnet\resources\views/admin/modulo/edit.blade.php ENDPATH**/ ?>