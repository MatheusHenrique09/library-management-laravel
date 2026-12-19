<?php $st = $loan->status(); ?>
<?php if($st === 'returned'): ?>
    <span class="badge badge-genre badge-genre-dark"><i class="bi bi-check2-all me-1"></i>Devolvido em <?php echo e($loan->returned_at->format('d/m/Y')); ?></span>
<?php elseif($st === 'overdue'): ?>
    <span class="badge badge-genre badge-genre-danger"><i class="bi bi-exclamation-circle-fill me-1"></i>Atrasado <?php echo e($loan->due_at->diffInDays(today())); ?>d</span>
<?php else: ?>
    <span class="badge badge-genre badge-genre-success"><i class="bi bi-clock me-1"></i>Em dia</span>
<?php endif; ?>
<?php /**PATH D:\WpSystem\S-1-5-21-1413324268-4124236637-2792130262-1001\AppData\Local\Packages\5319275A.WhatsAppDesktop_cv1g1gvanyjgm\LocalState\sessions\3B77C10E90C31D6582F3233039FE496359DDA150\transfers\2026-51\Library v2 completa\resources\views/loans/_status.blade.php ENDPATH**/ ?>