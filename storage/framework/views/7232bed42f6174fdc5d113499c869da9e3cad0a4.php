

<?php $__env->startSection('title', 'MAXXNET'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Lista de permisos</h1>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Editar permisos</h2>
        </div>
        <div class="pull-right">
            <a class="btn btn-primary" href="<?php echo e(route('admin.permiso.index')); ?>">Regresar</a>
        </div>
    </div>
</div>
<form action="<?php echo e(route('admin.permiso.update',$permisos->id)); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
        <div class="row">
        <div class="col-xs-8 col-md-8" style="margin: 0 auto; float: none;">
            <div class="form-group">
                <strong>Descripcion</strong>
                <input type="text" name="description" class="form-control">
            </div>
        </div>
        </div>
        <div class="col-xs-12 col-md-12 text-center">
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div> 
  </div>
</form>    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\maxxnet\resources\views/admin/permiso/edit.blade.php ENDPATH**/ ?>