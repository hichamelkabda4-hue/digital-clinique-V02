 <form action="{{ route('SoinDentaireDestroy', $soin->id) }}" method="POST" style="display:inline;" id="delete-form">
     @csrf
     @method('DELETE')
     <button class="btn btn-danger btn-sm" type="submit">
         <i class="bi bi-trash"></i>
     </button>
 </form>
