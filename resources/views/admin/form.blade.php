@extends('admin.layout')
@section('content')
@section('customCss')
    <style>
        body {
            background: #f8f9fa
        }

        .card {
            max-width: 720px;
            margin: 3rem auto
        }

        .form-note {
            font-size: .9rem;
            color: #6c757d
        }
    </style>
@endsection

    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-3">Sign Up / Submit Form</h4>

            <!-- Replace action with your server endpoint. Keep method=POST and enctype for file upload. -->
            <form id="mainForm" action="{{route('admin.authenticate')}}" method="POST" enctype="multipart/form-data" novalidate>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email"
                        placeholder="you@example.com" required aria-describedby="emailHelp">

                </div>
              

                <!-- Password with toggle -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" minlength="8"
                            placeholder="Enter a secure password" required aria-describedby="passwordHelp">
                        <button class="btn btn-outline-secondary" type="button" id="togglePwd"
                            aria-label="Toggle password visibility">Show</button>
                    </div>
                </div>

                <!-- File input (single file) -->
                <div class="mb-3">
                    <label for="userfile" class="form-label">Upload file</label>
                    <input class="form-control" type="file" id="userfile" name="userfile" accept="image/*,.pdf"
                        aria-describedby="fileHelp">
                    <div class="mt-2" id="filePreview" style="font-size:.95rem;color:#333"></div>
                </div>

                <!-- Checkbox -->
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="checkMe" name="checkMe">
                    <label class="form-check-label" for="checkMe">Check me out</label>
                </div>

                <!-- Submit / Reset -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-outline-secondary">Reset</button>
                </div>

            </form>
        </div>
    </div>
    @endsection
@section('customJs')
    <script>
        // Simple client-side validation using Constraint Validation API
        (function() {
            const form = document.getElementById('mainForm');
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);

            // Password toggle
            const pwd = document.getElementById('password');
            const toggle = document.getElementById('togglePwd');
            toggle.addEventListener('click', () => {
                if (pwd.type === 'password') {
                    pwd.type = 'text';
                    toggle.textContent = 'Hide';
                } else {
                    pwd.type = 'password';
                    toggle.textContent = 'Show';
                }
            });

            // File preview (show file name & size)
            const fileInput = document.getElementById('userfile');
            const preview = document.getElementById('filePreview');
            fileInput.addEventListener('change', () => {
                const f = fileInput.files[0];
                if (!f) {
                    preview.textContent = '';
                    return;
                }
                const sizeKB = Math.round(f.size / 1024);
                preview.textContent = `Selected: ${f.name} (${sizeKB} KB)`;
            });
        })();
    </script>

@endsection