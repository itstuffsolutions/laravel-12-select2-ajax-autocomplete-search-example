<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 Select2 Ajax Autocomplete Search Example - ItStuffSolutiotions.io</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container .select2-selection--single {
            height: 45px !important; /* custom height */
            display: flex;
            align-items: center; /* vertically center text */
                }
    </style>
</head>
<body>
       
<div class="container">
    <div class="card mt-5">
        <h3 class="card-header p-3">Laravel 12 Select2 Ajax Autocomplete Search Example - ItStuffSolutiotions.io</h3>
        <div class="card-body">
            
            <form action="{{route('store')}}" method="POST" enctype="multipart/form-data" class="mt-2">
                @csrf
                <div class="mb-3">
                     <label for="user-search" class="form-label">Select User:</label>
                    <select class="form-control" id="search" style="width:50%;" name="user_id" ></select>
                </div>
        
                <div class="mb-3">
                    <button class="btn btn-success"  type="submit">Submit</button>
                </div>
                 
             
            </form>
        </div>
    </div>  
      
</div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 
<script type="text/javascript">
    
    $('#search').select2({
        placeholder: 'Search for a user...',
        minimumInputLength: 1 ,// only start searching when the user has input 1 or more characters
        maximumInputLength: 20, // only allow terms up to 20 characters long
        ajax: {
          url: "{{ route('search') }}",
          dataType: 'json',
          delay: 250,
          data: function (params) {
                    return { query: params.term };
                },
          processResults: function (data) {
            return {
              results:  $.map(data, function (item) {
                    return {
                        text: item.name,
                        id: item.id
                    }
                })
            };
          },
          cache: true
        }
      });
    
</script>
       
</body>
</html>