@extends('layouts.user')

@section('title', 'Library Homepage')

@section('content')



<!-- Main Content -->
<div class="content">
    <div class="profile-container">
        <div class="profile-header-container">
            <h2>My Profile &gt; Edit Profile</h2>
            <button class="save-btn" onclick="showSaveModal()">Save</button>
        </div>
        <div class="profile-card">
            <div class="profile-header">
                <img src="{{ $user->photo ? asset('images/user/' . $user->photo) : asset('images/user/default-user.png') }}" alt="Profile Picture" class="profile-pic">
                <h3>{{ $user->name }}</h3>
            </div>
            <form id="profile-form" action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <!-- Error Messages -->
                
                <div class="form-row">
                    <input type="text" name="first_name" placeholder="First Name" value="{{ old('first_name', $user->first_name) }}">
                    @if ($errors->has('first_name'))
                        <span class="text-danger">{{ $errors->first('first_name') }}</span>
                    @endif
                </div>
                <div class="form-row">
                    <input type="text" name="last_name" placeholder="Last Name" value="{{ old('last_name', $user->last_name) }}">
                    @if ($errors->has('last_name'))
                        <span class="text-danger">{{ $errors->first('last_name') }}</span>
                    @endif
                </div>
                <div class="form-row">
                    <input type="text" name="contact" placeholder="Contact" value="{{ old('phone', $user->phone) }}">
                    @if ($errors->has('phone'))
                        <span class="text-danger">{{ $errors->first('phone') }}</span>
                    @endif
                </div>
                <div class="form-row">
                    <input type="email" name="email" placeholder="Email" value="{{ old('email', $user->email) }}">
                    @if ($errors->has('email'))
                        <span class="text-danger">{{ $errors->first('email') }}</span>
                    @endif
                </div>
                <div class="form-row">
                    <input type="text" name="address" placeholder="Address" value="{{ old('address', $user->address) }}">
                    @if ($errors->has('address'))
                        <span class="text-danger">{{ $errors->first('address') }}</span>
                    @endif
                </div>
                <div class="form-row password-row">
                    <input type="password" name="password" placeholder="Password">
                    @if ($errors->has('password'))
                        <span class="text-danger">{{ $errors->first('password') }}</span>
                    @endif
                    <a href="#" class="change-password-inline">Change Password</a>
                </div>
                <div class="form-row">
                    <label for="photo" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-camera me-2"></i>Change Photo
                    </label>
                    <input type="file" id="photo" name="photo" class="d-none" accept="image/*">
                    @if ($errors->has('photo'))
                        <span class="text-danger">{{ $errors->first('photo') }}</span>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Save Confirmation Modal -->
<div id="saveModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeSaveModal()">&times;</span>
        <p>Are you sure you want to save the changes?</p>
        <div class="modal-buttons">
            <button class="btn btn-primary" onclick="document.getElementById('profile-form').submit();">Yes</button>
            <button class="btn btn-secondary" onclick="closeSaveModal()">No</button>
        </div>
    </div>
</div>

<script>
    function showSaveModal() {
        document.getElementById('saveModal').style.display = 'block';
    }

    function closeSaveModal() {
        document.getElementById('saveModal').style.display = 'none';
    }
</script>

<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgb(0,0,0);
        background-color: rgba(0,0,0,0.4);
    }

    .modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 500px;
        text-align: center;
        border-radius: 10px;
    }

    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }

    .modal-buttons {
        display: flex;
        justify-content: space-around;
        margin-top: 20px;
    }

    .modal-buttons .btn {
        width: 45%;
    }
</style>

@endsection
