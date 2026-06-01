@extends('layout.master')

@section('title')
  تنظیمات      
@endsection

@section('head')
<style>
    .custom-card {
        background-color: var(--card-bg);
        border-radius: var(--card-radius);
        border: 1px solid var(--card-border);
        color: var(--text-main);
        box-shadow: rgba(0, 0, 0, 0.524) 1.95px 1.95px 2.6px;
    }

    .custom-textarea {
        resize: none;
        overflow-y: auto;
        background-color: var(--main-bg);
        color: var(--text-main);
        border: 1px solid var(--card-border);
    }

    .custom-textarea::placeholder {
        color: #fff;
        opacity: 0.2;
    }

    .custom-textarea::-webkit-scrollbar {
        width: 8px;
    }

    .custom-textarea::-webkit-scrollbar-thumb {
        background-color: var(--accent-green);
        border-radius: 4px;
    }

    .custom-textarea::-webkit-scrollbar-track {
        background-color: var(--sidebar-bg);
    }

    .upload-label i {
        font-size: 1.2rem;
        color: var(--accent-green);
    }

    .btn-primary {
        background-color: var(--btn);
        border: none;
        transition: var(--transition);
    }

    .btn-primary:hover {
        background-color: vat(--hover);
    }

    .label-style {
        font-size: 3.2rem;
        color: var(--text-main);
    }

    .morab {
        width: 500px;
        height: 200px;
        border: 4px dashed var(--border-accent);
        border-radius: 1rem;
        font-size: 3.2rem;
        margin-top: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-control {
        background-color:#e9e7e7 ;
        color: #555;
        margin: 0;
        color: var(--text-main);
        border: 1px solid var(--border-accent);
    }

    .form-control::placeholder {
        color: #555;
    }
    label{
        color: var(--word);
    }
    .preview-container {
        margin-top: 30px;
        display: none;
    }
        
    .preview-image {
        max-width: 100%;
        max-height: 300px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .row.g-3 .col-md-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .morab {
            width: 100%;
            height: auto;
            padding: 2rem;
            font-size: 2rem;
        }

        .label-style {
            font-size: 2.4rem;
        }

        .text-end {
            text-align: center !important;
        }

        .sBtn {
            width: 100%;
        }
    }
</style>
@endsection

@section('onvan')
تنظیمات
@endsection

@section('main')
<div class="row">
    <div class="d-flex justify-content-center">
        <div class="col-lg-8 col-md-6 mx-auto"> {{-- ✅ این خط کارت را کاملاً وسط می‌آورد --}}
            <div class="card p-4 custom-card">
                <h3 class="mb-3"><i class="fa-solid fa-clone"></i> اضافه کردن بنر ثبت نام</h3>
                <form action="/admin/setting/poster/upload" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{-- آپلود ویدیو با آیکون --}}
                    <div class="mb-4">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="morab flex-column d-flex justify-content-center align-items-center">
                                <div id="uploadArea" for="fileInput" class="label-style d-flex justify-content-center align-items-center">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>
                                <small class="m-0" style="font-size: 0.8rem">img</small>
                                <input type="file" name="fileInput" id="fileInput" class="d-none" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="preview-container justify-content-center flex-column" id="previewContainer">
                        <img id="previewImage" class="preview-image" alt="Preview">
                        <a class="btn btn-secondary" onclick="clearPreview()">Clear</a>
                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary sBtn">ثبت</button>
                    </div>
                </form>

                <form action="/admin/setting/Logo/upload" method="POST" enctype="multipart/form-data">
                    @csrf

                    <h3 class="mb-3"><i class="fa-solid fa-clone"></i> اضافه کردن لوگو در  ثبت نام</h3>

                    <div class="mb-4">
                        <div class="d-flex justify-content-center align-items-center">
                            <div class="morab flex-column d-flex justify-content-center align-items-center">
                                <div id="uploadArea1" for="fileInput1" class="label-style d-flex justify-content-center align-items-center">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                </div>
                                <small class="m-0" style="font-size: 0.8rem">PNG</small>
                                <input type="file" name="fileInput1" id="fileInput1" class="d-none" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="preview-container justify-content-center flex-column" id="previewContainer1">
                        <img id="previewImage1" class="preview-image" alt="Preview">
                        <a class="btn btn-secondary" onclick="clearPreview()">Clear</a>
                    </div>

                    {{-- دکمه ارسال --}}
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary sBtn">ثبت</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('fileInput');
        const previewContainer = document.getElementById('previewContainer');
        const previewImage = document.getElementById('previewImage');
        

        // Click to upload
        uploadArea.addEventListener('click', () => fileInput.click());

        // Drag and drop
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFile(files[0]);
            }
        });

        // File input change
        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFile(e.target.files[0]);
            }
        });

        function handleFile(file) {
            // Check if file is image
            if (!file.type.startsWith('image/')) {
                alert('Please select an image file');
                return;
            }

            // Check file size (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('File size must be less than 10MB');
                return;
            }

            // Create preview
            const reader = new FileReader();
            reader.onload = (e) => {
                
                previewImage.src = e.target.result;
                previewContainer.style.display = 'flex';
            };
            reader.readAsDataURL(file);
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function uploadImage() {
            const file = fileInput.files[0];
            if (!file) return;

            // Simulate upload
            const formData = new FormData();
            formData.append('image', file);

            // Here you would normally send to server
            console.log('Uploading:', file.name);
            alert('Image uploaded successfully! (This is just a demo)');
        }

        function clearPreview() {
            previewContainer.style.display = 'none';
            fileInput.value = '';
            previewImage.src = '';
        }
</script>

<script>
        const uploadArea1 = document.getElementById('uploadArea1');
        const fileInput1 = document.getElementById('fileInput1');
        const previewContainer1 = document.getElementById('previewContainer1');
        const previewImage1 = document.getElementById('previewImage1');
        

        // Click to upload
        uploadArea1.addEventListener('click', () => fileInput1.click());

        // Drag and drop
        uploadArea1.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea1.classList.add('dragover');
        });

        uploadArea1.addEventListener('dragleave', () => {
            uploadArea1.classList.remove('dragover');
        });

        uploadArea1.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea1.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFile(files[0]);
            }
        });

        // File input change
        fileInput1.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFile(e.target.files[0]);
            }
        });

        function handleFile(file) {
            // Check if file is image
            if (!file.type.startsWith('image/')) {
                alert('Please select an image file');
                return;
            }

            // Check file size (10MB)
            if (file.size > 10 * 1024 * 1024) {
                alert('File size must be less than 10MB');
                return;
            }

            // Create preview
            const reader = new FileReader();
            reader.onload = (e) => {
                
                previewImage1.src = e.target.result;
                previewContainer1.style.display = 'flex';
            };
            reader.readAsDataURL(file);
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function uploadImage() {
            const file = fileInput1.files[0];
            if (!file) return;

            // Simulate upload
            const formData = new FormData();
            formData.append('image', file);

            // Here you would normally send to server
            console.log('Uploading:', file.name);
            alert('Image uploaded successfully! (This is just a demo)');
        }

        function clearPreview() {
            previewContainer1.style.display = 'none';
            fileInput1.value = '';
            previewImage1.src = '';
        }
</script>
@endsection

