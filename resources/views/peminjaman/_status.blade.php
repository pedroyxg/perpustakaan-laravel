@if($p->status === 'dikembalikan')
    <span class="badge bg-success">Dikembalikan</span>
@elseif($p->isTerlambat())
    <span class="badge bg-danger">Terlambat</span>
@else
    <span class="badge bg-warning text-dark">Dipinjam</span>
@endif
