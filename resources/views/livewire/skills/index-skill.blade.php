
                <div>
                  <div class="card mb-4">

                  <div class="card-header">
                    <h3 class="card-title">Skills Table</h3>
                  </div>

                  <a href="{{route('skill.create')}}" class="bg-red-600 text-black font-bold px-4 py-2 rounded hover:bg-red-700">Add New Skill</a>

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
                         <th>Score</th>
                         <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($skills as $skill)

                        <tr class="align-middle">
                          <td>{{$skill->id}}</td>
                          <td>{{$skill->name}}</td>
                          <td>{{$skill->score}}</td>



                         <td>
                         <a href="{{ route('skill.edit', $skill->id) }}" class="btn btn-warning btn-sm">Edit</a>
                         <button wire:click="delete({{ $skill->id }})" class="btn btn-danger btn-sm">Delete</button>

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
