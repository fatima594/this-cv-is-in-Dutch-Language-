<div>
    


        <div class="card card-info card-outline mb-4">
            <div class="card-header">
                <div class="card-title">Update Post</div>
            </div>
        <a href="{{route('about.index')}}" class="bg-red-600 text-black font-bold px-4 py-2 rounded hover:bg-red-700">Back To About Page</a>

    @if (session()->has('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif



            <form wire:submit.prevent="save" enctype="multipart/form-data">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" wire:model="title" class="form-control">
                        @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" wire:model="name" class="form-control">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Body</label>
                        <textarea wire:model="body" class="form-control" rows="5"></textarea>
                        @error('body') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                   <div class="mb-3">
                    <label class="form-label">Image</label>

                    {{-- عرض الصورة الجديدة أثناء اختيارها --}}
                    @if ($image)
                        <div class="mb-2">
                            <img src="{{ $image->temporaryUrl() }}" width="120" class="img-thumbnail">
                        </div>
                    {{-- عرض الصورة القديمة إذا لم يتم اختيار صورة جديدة --}}
                    @elseif ($currentImage)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $currentImage) }}" width="120" class="img-thumbnail">
                        </div>
                    @endif

                    <input type="file" wire:model="image" class="form-control">
                    @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                </div>



                <div class="card-footer">
                    <button class="btn btn-info" type="submit">Update</button>
                </div>
            </form>
        </div>
</div>
