
    <div class="card card-info card-outline mb-4">
        @if (session()->has('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

        <div class="card-header">
            <div class="card-title"> Form Experience</div>
        </div>

        <form wire:submit.prevent="save" class="needs-validation" novalidate>
            <div class="card-body">
                <div class="row">

                          {{-- Name --}}
                    <div class="col-12 mb-4">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" wire:model="title" class="form-control" id="title">
                        @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                          {{-- Title --}}
                    <div class="col-12 mb-4">
                        <label for="start_date" class="form-label">Date</label>
                        <input type="date" wire:model="start_date" class="form-control" id="start_date">
                        @error('start_date') <span class="text-danger">{{ $message }}</span> @enderror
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

