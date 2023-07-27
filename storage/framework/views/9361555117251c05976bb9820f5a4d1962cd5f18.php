

<?php $__env->startSection('title', 'MAXXNET'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Lista de módulos</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
   <div class="card">
    <div class="card-header">
        <a class="btn btn-secondary" href="<?php echo e(route('admin.modulo.create')); ?>">Agregar módulos</a>
    </div>

    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>id</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Acciones</th>
                    <th colspan="2"></th>
                </tr>
            </thead>

            <tbody>
                <?php $__currentLoopData = $modulo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modulos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                      <td><?php echo e($modulos->id); ?></td>
                      <td><?php echo e($modulos->Nombre); ?></td>
                      <td><?php echo e($modulos->Descripcion); ?></td>
                      <td width="10px">
                        <a class="btn btn-primary btn-sm" href="<?php echo e(route('admin.modulo.edit', $modulos)); ?>">Editar</a>
                      </td>
                           <td width="10px">
                           <form action="<?php echo e(route('admin.modulo.destroy', $modulos)); ?>" method="POST">
                              <?php echo csrf_field(); ?>
                              <?php echo method_field('DELETE'); ?>

                              <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                           </form>
                      </td>
                  </tr>
                    
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
     </div>
   </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\maxxnet\resources\views/admin/modulo/index.blade.php ENDPATH**/ ?>