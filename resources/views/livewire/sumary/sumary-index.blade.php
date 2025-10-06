
                <div>
                  <div class="card mb-4">

                  <div class="card-header">
                    <h3 class="card-title">Sumary Table</h3>
                  </div>

                  <a href="{{route('sumary.create')}}" class="bg-red-600 text-black font-bold px-4 py-2 rounded hover:bg-red-700">Add New Sumary</a>

                          @if (session()->has('success'))
                               <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                                   {{ session('success') }}
                              </div>
                         @endif

                  <!-- /.card-header -->
                  <div class="card-body p-0">
                    <table class="table table-sm">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Name</th>
                          <th>Body</th>
                         <th>Email</th>
                         <th>Phone</th>
                         <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($sumaries as $sumary)

                        <tr class="align-middle">
                          <td>{{$sumary->id}}</td>
                          <td>{{$sumary->name}}</td>
                          <td>{{$sumary->body}}</td>
                          <td>{{$sumary->email}}</td>
                          <td>{{$sumary->phone}}</td>
                         <td>
                         <a href="{{ route('sumary.edit', $sumary->id) }}" class="btn btn-warning btn-sm">Edit</a>
                         <button wire:click="delete({{ $sumary->id }})" class="btn btn-danger btn-sm">Delete</button>

                         </td>
                        </tr>


                        @endforeach

                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->
              </div>
            </div>
