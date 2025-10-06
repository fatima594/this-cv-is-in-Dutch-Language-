
    <div class="card card-info card-outline mb-4">
        @if (session()->has('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

        <div class="card-header">
            <div class="card-title"> Form Skills</div>
        </div>

        <form wire:submit.prevent="save" class="needs-validation" novalidate >
            <div class="card-body">
                <div class="row">

                          {{-- Name --}}
                    <div class="col-12 mb-4">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" wire:model="name" class="form-control" id="name">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>


         {{-- Score --}}
                    <div class="col-12 mb-4">
                        <label for="score" class="form-label">Score</label>
                        <input type="number" wire:model="score" class="form-control" id="score">
                        @error('score') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            <div class="card-footer">
                <button class="btn btn-info" type="submit">Submit form</button>
            </div>
        </form>
    </div>

