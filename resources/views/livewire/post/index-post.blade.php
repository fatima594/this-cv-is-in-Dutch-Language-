
                <div>
                  <div class="card mb-4">

                  <div class="card-header">
                    <h3 class="card-title">Posts Table</h3>
                  </div>

                  <a href="{{route('post.create')}}" class="bg-red-600 text-black font-bold px-4 py-2 rounded hover:bg-red-700">Add New Post</a>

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
                          <th>Body</th>
                         <th>Image</th>
                         <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($posts as $post)

                        <tr class="align-middle">
                          <td>{{$post->id}}</td>
                          <td>{{$post->title}}</td>
                          <td>{{$post->body}}</td>

                        <td>
                           <img src="{{ asset('storage/' . $post->image) }}" alt="{{$post->title}}" width="50" height="50">
                         </td>
                         <td>
                         <a href="{{ route('post.edit', $post->id) }}" class="btn btn-warning btn-sm">Edit</a>
                         <button wire:click="delete({{ $post->id }})" class="btn btn-danger btn-sm">Delete</button>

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
