{{-- <div>
    <form wire:submit.prevent="updateProfileInformation" class="card p-4 shadow-sm">
        <h5 class="card-title mb-4">Update Profile Information</h5>

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" id="name" class="form-control" wire:model.defer="state.name" autocomplete="name" value="{{Auth::user()->name}}">
            @error('state.name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" class="form-control" wire:model.defer="state.email" autocomplete="username" value="{{Auth::user()->email}}">
            @error('state.email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
        </div>

        <!-- Save Button and Success Message -->
        <div class="d-flex align-items-center mt-4">
            @if (session()->has('success'))
                <div class="alert alert-success me-3 mb-0">
                    {{ session('success') }}
                </div>
            @endif

            <button type="submit" class="btn btn-outline-secondary text-end" wire:loading.attr="disabled">Save Changes</button>
        </div>
    </form>
</div> --}}

<form method="POST" action="{{ route('user-profile-information.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card mb-4">
        <div class="card-header">
            <h4>Profile Information</h4>
            <small class="text-muted">Update your account's profile information and email address.</small>
        </div>

        <div class="card-body">
            @if (session('status') === 'profile-information-updated')
                <div class="alert alert-success">
                    Profile updated successfully.
                </div>
            @endif

            {{-- Profile Photo --}}
            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <div class="mb-3">
                    <label for="photo" class="form-label">Photo</label>
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <img src="{{ auth()->user()->profile_photo_url }}" class="rounded-circle" width="60" height="60" alt="Profile Photo">
                        </div>
                        <div>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" name="photo" id="photo">
                            @error('photo')
                                {{-- <div class="invalid-feedback">{{ $message }}</div> --}}
                            @enderror
                            <button type="submit" formaction="{{ route('current-user-photo.destroy') }}" formmethod="POST" class="btn btn-danger btn-sm mt-2"
                                    onclick="return confirm('Are you sure you want to delete your photo?')">
                                @csrf
                                @method('DELETE')
                                Remove Photo
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Name --}}
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                       class="form-control @error('name') is-invalid @enderror" required autocomplete="name">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                       class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! auth()->user()->hasVerifiedEmail())
                    <div class="mt-2 text-warning">
                        Your email address is unverified.
                        <form method="POST" action="{{ route('verification.send') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link p-0 align-baseline">Click here to re-send the verification email.</button>
                        </form>
                        @if (session('status') === 'verification-link-sent')
                            <div class="text-success small mt-1">
                                A new verification link has been sent to your email address.
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="card-footer text-end">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </div>
</form>
