<div>



        <div class="card card-info card-outline mb-4">
            <div class="card-header">
                <div class="card-title">Update Skill</div>
            </div>
        <a href="{{route('skill.index')}}" class="bg-red-600 text-black font-bold px-4 py-2 rounded hover:bg-red-700">Back To Skills Page</a>

    @if (session()->has('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif



            <form wire:submit.prevent="save">
                <div class="card-body">


                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" wire:model="name" class="form-control">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                   <div class="mb-3">
                        <label class="form-label">Score</label>
                        <input type="number" wire:model="score" class="form-control">
                        @error('score') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>





                <div class="card-footer">
                    <button class="btn btn-info" type="submit">Update</button>
                </div>
            </form>
        </div>
</div>
