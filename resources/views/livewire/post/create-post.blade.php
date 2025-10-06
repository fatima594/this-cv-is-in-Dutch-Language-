
    <div class="card card-info card-outline mb-4">
        @if (session()->has('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

        <div class="card-header">
            <div class="card-title">Form Post</div>
        </div>

        <form wire:submit.prevent="save" class="needs-validation" novalidate enctype="multipart/form-data">
            <div class="card-body">
                <div class="row">
                    {{-- Title --}}
                    <div class="col-12 mb-4">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" wire:model="title" class="form-control" id="title" required>
                        @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Body --}}
                    <div class="col-12 mb-4">
                        <label for="body" class="form-label">Body</label>
                        <textarea wire:model="body" class="form-control" id="body" rows="5" required></textarea>
                        @error('body') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- Image --}}
                    <div class="col-12 mb-4">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" wire:model="image" class="form-control" id="image" required>
                        @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <button class="btn btn-info" type="submit">Submit form</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/latest/ckeditor.js"></script>

    <script>
        ClassicEditor.create(document.querySelector('#content'), {
            language: 'ar',  // تفعيل اللغة العربية
            directionality: 'rtl',  // تفعيل الكتابة من اليمين لليسار
            toolbar: [
                'heading',
                '|',
                'bold',
                'italic',
                'link',
                'bulletedList',
                'numberedList',
                '|',
                'blockQuote',
                'undo',
                'redo',
                'imageUpload',  // إضافة أداة رفع الصور
            ],
            image: {
                toolbar: ['imageTextAlternative', 'imageStyle:full', 'imageStyle:side'],  // خيارات تنسيق الصورة
            },
            heading: {
                options: [
                    { model: 'paragraph', view: 'p', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                    { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                    { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' }

                ]
            }
        }).catch(error => {
            console.error(error);
        });

