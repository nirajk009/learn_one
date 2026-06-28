@extends('layouts.app')
@section('content')

  <table class="table w-50 ">
    <thead>
      <tr>
        <th scope="col">name</th>
        <th scope="col">email</th>
        <th scope="col">roll number</th>
        <th scope="col">Delete</th>
        <th scope="col">edit</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($students as $student)

        <tr>

          <td>{{ $student->name}}</td>
          <td>{{ $student->email}}</td>
          <td>{{  $student->roll_no}}</td>
          <td><button data-id='{{ $student->id }}'  class="btn del">delete</button></td>
          <td><button data-id='{{ $student->id }}'  class="btn edit" data-bs-toggle="modal" data-bs-target="#exampleModal">edit</button></td>
          

        </tr>

      @endforeach
    </tbody>
  </table>


  <!-- Button trigger modal -->


  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form action="/submit-form-endpoint" method="POST">
            <!-- First Name Field -->
            <div>
              <label for="firstName">First Name:</label>
              <input type="text" id="firstName" name="firstName" placeholder="John" autocomplete="given-name" required>
            </div>

            <br>

            <!-- Last Name Field -->
            <div>
              <label for="lastName">email:</label>
              <input type="text" id="email" name="email" placeholder="Doe" autocomplete="family-name" required>
            </div>

            {{-- <div>
              <label for="lastName">roll:</label>
              <input type="text" id="roll" name="roll" placeholder="Doe" autocomplete="family-name" required>
            </div> --}}

          </form>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" id="save" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>






@endsection
@section('js')
  <script>


    $(document).ready(function () {

      $('#save').on('click', function () {

        var name = $('#firstName').val()
        var email = $('#email').val()
        //      var roll=    $('#roll').val()
       if($('#firstName').attr('data-edit-id')){
        $.ajax({
          url: "/update", // Target URL
          type: 'POST',                         // HTTP method (GET, POST, etc.)
          dataType: 'json',

          data: {
            _token: '{{ csrf_token() }}',
            name: name,
            email: email,
            id: $('#firstName').attr('data-edit-id')
          },


          // Expected data format from server
          success: function (data, status) {
            alert("updated");
            window.location.reload();

          },
          error: function (xhr, status, error) {
            var errors = xhr.responseJSON.errors;
            if (errors && errors.email) {
              alert(errors.email[0]);
            } else if (errors && errors.name) {
              alert(errors.name[0]);
            }
          }
        });


       }else{
        
       
        $.ajax({
          url: '/save', // Target URL
          type: 'POST',                         // HTTP method (GET, POST, etc.)
          dataType: 'json',

          data: {
            _token: '{{ csrf_token() }}',
            name: name,
            email: email
            //    roll: roll
          },


          // Expected data format from server
          success: function (data, status) {
            alert("success");

          },
          error: function (xhr, status, error) {
            var errors = xhr.responseJSON.errors;
            if (errors && errors.email) {
              alert(errors.email[0]);
            } else if (errors && errors.name) {
              alert(errors.name[0]);
            }
          }
        });

}


      });

      $('.del').on('click', function () {

        if (confirm("are you sure")) {


          var del_id = $(this).data('id');
   
          $.ajax({
            url: '/delete-student', // The URL to send the request to
            type: 'POST',                         // GET, POST, PUT, DELETE, etc.
            // Data sent to the server
            dataType: 'json',                    // Format expected back (json, xml, html, text)
            data: {
              _token: '{{ csrf_token() }}',
              id: del_id
            },
            success: function (response) {
              // Code to run if the request succeeds
             
                // $('#del').parents('tr').remove();
                 $(this).closest('tr').remove();
                 window.location.href=response.url;

            },
            error: function (xhr, status, error) {
              // Code to run if the request fails
              console.error(error);
            }
          });


        }

      });

      $('.edit').on('click', function() {
        var edit_id = $(this).data('id');

        $.ajax({
          url: "/get/" + edit_id,
          type: "GET",
          success: function(data) {
            $('#firstName').val(data.name);
            $('#email').val(data.email);
            $('#firstName').attr('data-edit-id', edit_id);
          },
          error: function(xhr) {
            console.error(xhr.responseText);
          }
        });
      });

    })




  </script>


@endsection