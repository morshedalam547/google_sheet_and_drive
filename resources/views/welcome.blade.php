<!DOCTYPE html>
<html>
<head>
    <title>Upload PDF & User Info</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Upload PDF & User Info</h4>
                </div>
                <div class="card-body">

                    <!-- Google Login -->
                    <div class="mb-4 text-center">
                        <a href="/google/login" class="btn btn-danger w-100">Login with Google</a>
                    </div>

                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <!-- Upload Form -->
                    <form action="/upload-pdf" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control" >
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control"> 
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label for="pdf" class="form-label">Select PDF</label>
                            <input type="file" name="pdf" id="pdf" class="form-control" accept="application/pdf" >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Upload PDF</button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
