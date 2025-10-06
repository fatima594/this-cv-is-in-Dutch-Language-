<div>



        <div class="card card-info card-outline mb-4">
            <div class="card-header">
                <div class="card-title">Update Education</div>
            </div>
        <a href="{{route('education.index')}}" class="bg-red-600 text-black font-bold px-4 py-2 rounded hover:bg-red-700">Back To Education Page</a>

    @if (session()->has('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif



            <form wire:submit.prevent="save" enctype="multipart/form-data">
                <div class="card-body">


                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" wire:model="name" class="form-control">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                      <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" wire:model="startDate" class="form-control">
                        @error('startDate') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Body</label>
                        <textarea wire:model="body" id="content" class="form-control" rows="5"></textarea>
                        @error('body') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>



                <div class="card-footer">
                    <button class="btn btn-info" type="submit">Update</button>
                </div>
            </form>
        </div>
</div>

