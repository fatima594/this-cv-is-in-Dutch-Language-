
    <div class="card card-info card-outline mb-4">
        @if (session()->has('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

        <div class="card-header">
            <div class="card-title"> Form Education</div>
        </div>

        <form wire:submit.prevent="save" class="needs-validation" novalidate>
            <div class="card-body">
                <div class="row">

                          {{-- Name --}}
                    <div class="col-12 mb-4">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" wire:model="name" class="form-control" id="name">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                          {{-- Title --}}
                    <div class="col-12 mb-4">
                        <label for="startDate" class="form-label">Date</label>
                        <input type="date" wire:model="startDate" class="form-control" id="startDate">
                        @error('startDate') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Body --}}
                    <div class="col-12 mb-4">
                        <label for="body" class="form-label">Body</label>
                        <textarea wire:model="body" class="form-control" id="body" rows="5"></textarea>
                        @error('body') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            <div class="card-footer">
                <button class="btn btn-info" type="submit">Submit form</button>
            </div>
        </form>
    </div>

