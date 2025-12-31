@extends('backend.layout')
@section('backend_content')
 <style>
        /* Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .avatar-btn {
            width: 45px;
            height: 45px;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .avatar-btn:hover {
            transform: scale(1.1);
        }

        /* Smooth Inputs */
        .form-control {
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.8);
        }

        /* Responsive */
        @media (max-width: 768px) {
            #avatarPreview {
                width: 120px !important;
                height: 120px !important;
            }
        }
    </style>

    <!-- Profile Update -->

    <div class="container py-5">
        <h1 class="mb-4">Profile Update</h1>
        <hr>
        <div class="row g-4 justify-content-center">

            <!-- Left Column -->
            <div class="col-md-8">

                <!-- Profile Info Card -->
                <div class="glass-card p-4 mb-4">
                    <h5 class="fw-bold mb-3">Basic Information</h5>
                    <form action="{{ route('dashboard.profile.store') }}" method="post" class="row g-3"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input value="{{ $authenticateUserInfo->name }}" type="text" name="name"
                                class="form-control" placeholder="Enter full name" />
                            @error('name')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input value="{{ $authenticateUserInfo->email }}" type="email" name="email"
                                class="form-control" placeholder="Enter email" />
                            @error('email')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                        </div>
                    </form>
                </div>


                <!-- Password Change Card -->
                <div class="glass-card p-4">
                    <h5 class="fw-bold mb-3">Change Password</h5>

                    <form action="{{ route('dashboard.password.update') }}" method="post" class="row g-3"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="col-md-6">
                            <label class="form-label">Current Password</label>
                            <input name="current_password" type="password" class="form-control" />
                            @error('current_password')
                                <p class="text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">New Password</label>
                            <input name="new_password" type="password" class="form-control" />
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Confirm Password</label>
                            <input name="confirm_password" type="password" class="form-control" />
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning px-4">Update Password</button>
                        </div>
                    </form>
                </div>


            </div>

            <!-- Right Column -->
            <div class="col-md-4">
                <form action="{{ route('dashboard.image.update') }}" method="POST" enctype="multipart/form-data"
                    class="mt-3">
                    @csrf
                    <div class="glass-card text-center p-4">
                        <div class="position-relative d-inline-block">
                            <img id="avatarPreview"
                                src="{{ Auth::user()->image ? env('APP_URL') . '/storage/profile/' . Auth::user()->image : asset('build/assets/img/placeholder.jpg') }}"
                                class="rounded-circle border" width="150" height="150" style="object-fit:cover;" />
                            <label for="avatar" class="position-absolute bottom-0 end-0 avatar-btn">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                            <input name="image" type="file" id="avatar" class="d-none" accept="image/*" />
                        </div>

                        <h5 class="mt-3 mb-1">John Doe</h5>
                        <p class="text-muted small">Administrator</p>
                        <button class="btn btn-light btn-sm px-3 mt-2">View Profile</button>
                        <button type="submit" class="btn btn-primary btn-sm px-2 mt-3 w-100">
                            <h5>Image Update</h5>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

   

    <script>
        document.getElementById("avatar").addEventListener("change", function(event) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById("avatarPreview").src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        });
    </script>
@endsection
