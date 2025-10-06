
                <div>
                  <div class="card mb-4">

                  <div class="card-header">
                    <h3 class="card-title">Experience Table</h3>
                  </div>

                  <a href="{{route('experience.create')}}" class="bg-red-600 text-black font-bold px-4 py-2 rounded hover:bg-red-700">Add New Experience</a>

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
                          <th>Title</th>
                          <th>Date</th>
                          <th>Body</th>
                         <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($experiences as $experience)

                        <tr class="align-middle">
                          <td>{{$experience->id}}</td>
                          <td>{{$experience->title}}</td>
                          <td>{{$experience->stert_date}}</td>
                          <td>{{$experience->body}}</td>

                         <td>
                         <a href="{{ route('experience.edit', $experience->id) }}" class="btn btn-warning btn-sm">Edit</a>
                         <button wire:click="delete({{ $experience->id }})" class="btn btn-danger btn-sm">Delete</button>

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
