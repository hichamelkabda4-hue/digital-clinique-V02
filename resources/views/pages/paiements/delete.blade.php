<form class="deletePaiementForm" action="{{ route('deletePaiement', $paiement->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger">
        <i class="bi bi-trash"></i>
    </button>
</form>
