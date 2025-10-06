
    <div class="card card-info card-outline mb-4">
        @if (session()->has('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

        <div class="card-header">
            <div class="card-title"> Form Sumary</div>
        </div>

        <form wire:submit.prevent="save" class="needs-validation">
            <div class="card-body">
                <div class="row">

                          {{-- Name --}}
                    <div class="col-12 mb-4">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" wire:model="name" class="form-control" id="name">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Body --}}
                    <div class="col-12 mb-4">
                        <label for="body" class="form-label">Body</label>
                        <textarea wire:model="body" class="form-control" id="body" rows="5"></textarea>
                        @error('body') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                     <div class="col-12 mb-4">
                        <label for="name" class="form-label">Email</label>
                        <input type="email" wire:model="email" class="form-control" id="email">
                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                        <div class="col-12 mb-4">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="number" wire:model="phone" class="form-control" id="phone">
                        @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button class="btn btn-info" type="submit">Submit form</button>
            </div>
        </form>
    </div>

