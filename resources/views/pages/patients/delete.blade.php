 <form class="d-inline" id="deletePatientForm{{ $patient->id }}" action="{{ route('deletePatient', $patient->id) }}"
     method="post">
     @csrf
     @method('DELETE')
     <button type="submit" class="btn btn-sm btn-danger">
         <i class="bi bi-trash"></i>
     </button>
 </form>
