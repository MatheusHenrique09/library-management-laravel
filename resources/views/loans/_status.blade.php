@php $st = $loan->status(); @endphp
@if($st === 'returned')
    <span class="badge badge-genre badge-genre-dark"><i class="bi bi-check2-all me-1"></i>Devolvido em {{ $loan->returned_at->format('d/m/Y') }}</span>
@elseif($st === 'overdue')
    <span class="badge badge-genre badge-genre-danger"><i class="bi bi-exclamation-circle-fill me-1"></i>Atrasado {{ $loan->due_at->diffInDays(today()) }}d</span>
@else
    <span class="badge badge-genre badge-genre-success"><i class="bi bi-clock me-1"></i>Em dia</span>
@endif
