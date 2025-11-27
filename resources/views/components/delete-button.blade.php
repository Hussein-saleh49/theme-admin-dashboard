 <form action="{{ $href }}" method="POST" id="deleteForm-{{ $recordId }}"
     style="display:inline ">
     @csrf  
     @method('delete')
     <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete({{ $recordId }})">
         <i class="fe fe-trash fe-16"></i>
     </button>
 </form>

     <script>
        function confirmDelete(id){
           if(confirm("are you sure to delete this record ?")){
          document.getElementById("deleteForm-"+id).submit();
           }
        }
    </script>
