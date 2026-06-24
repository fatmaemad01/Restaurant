{{-- <div class="card">
    <div class="card-header">
        <h4>{{ __('Two Factor Authentication') }}</h4>
        <small class="text-muted">{{ __('Add an extra layer of security to your account using two-factor
            authentication.') }}</small>
    </div>

    <div class="card-body">
        @if (auth()->user()->two_factor_secret)
        @if (!auth()->user()->two_factor_confirmed_at)
        <p class="text-warning">{{ __('Two factor authentication is enabled but not confirmed.') }}</p>

        <div class="mb-3 p-3 bg-white d-inline-block border">
            {!! auth()->user()->twoFactorQrCodeSvg() !!}
        </div>

        <form method="POST" action="{{ route('two-factor.confirm') }}">
            @csrf
            <div class="form-group">
                <label>{{ __('Enter the verification code') }}</label>
                <input type="text" name="code" class="form-control" required autofocus>
                @error('code') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <button type="submit" class="btn btn-primary mt-2">{{ __('Confirm') }}</button>
        </form>

        @else
        <p class="text-success">{{ __('Two factor authentication is enabled and confirmed.') }}</p>

        <div class="mb-3 p-3 bg-white d-inline-block border">
            {!! auth()->user()->twoFactorQrCodeSvg() !!}
        </div>

        <a href="{{ route('two-factor.recovery-codes') }}" class="btn btn-outline-secondary btn-sm mb-2">
            {{ __('Show Recovery Codes') }}
        </a>

        <form method="POST" action="{{ route('two-factor.disable') }}">
            @csrf
            @method('DELETE')

            <div class="form-group">
                <label for="password-disable">{{ __('Confirm your password to disable') }}</label>
                <input type="password" id="password-disable" name="password" class="form-control" required>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-danger mt-2">
                {{ __('Disable Two Factor Authentication') }}
            </button>
        </form>
        @endif
        @else
        <p class="text-danger">{{ __('Two factor authentication is not enabled.') }}</p>

        <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#enable2FAModal">
            {{ __('Enable Two Factor Authentication') }}
        </button>

        <div class="modal fade" id="enable2FAModal" tabindex="-1" aria-labelledby="enable2FAModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('two-factor.enable') }}" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="enable2FAModalLabel">{{ __('Confirm Password') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p>{{ __('Please enter your password to enable two-factor authentication.') }}</p>
                        <div class="form-group">
                            <label for="password-enable">{{ __('Password') }}</label>
                            <input type="password" id="password-enable" name="password" class="form-control" required
                                autofocus>
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel')
                            }}</button>
                        <button type="submit" class="btn btn-success">{{ __('Confirm') }}</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>
</div> --}}
<div class="card">
    <div class="card-header">
        <h4>{{ __('Two Factor Authentication') }}</h4>
        <small class="text-muted">
            {{ __('Add an extra layer of security to your account using two-factor authentication.') }}
        </small>
    </div>

    <div class="card-body">
        @if (auth()->user()->two_factor_secret)
            @if (!auth()->user()->two_factor_confirmed_at)
                {{-- حالة: مفعلة لكن غير مؤكدة --}}
                <p class="text-warning">
                    {{ __('Two factor authentication is enabled but not confirmed.') }}
                </p>

                {{-- عرض QR --}}
                <div class="mb-3 p-3 bg-white d-inline-block border">
                    {!! auth()->user()->twoFactorQrCodeSvg() !!}
                </div>

                {{-- تأكيد الكود --}}
                <form method="POST" action="{{ url('/user/confirmed-two-factor-authentication') }}">
                    @csrf
                    <div class="form-group">
                        <label for="code">رمز التأكيد</label>
                        <input type="text" name="code" id="code" class="form-control" required>
                        @error('code') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mt-2">
                        تأكيد
                    </button>
                </form>

            @else
                {{-- حالة: مفعلة ومؤكدة --}}
                <p class="text-success">
                    {{ __('Two factor authentication is enabled and confirmed.') }}
                </p>

                {{-- عرض QR --}}
                <div class="mb-3 p-3 bg-white d-inline-block border">
                    {!! auth()->user()->twoFactorQrCodeSvg() !!}
                </div>

                {{-- عرض رموز الاسترداد --}}
                <a href="{{ route('two-factor.recovery-codes') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    {{ __('Show Recovery Codes') }}
                </a>

                {{-- تعطيل 2FA --}}
                <form method="POST" action="{{ route('two-factor.disable') }}">
                    @csrf
                    @method('DELETE')

                    <div class="form-group">
                        <label for="password-disable">{{ __('Confirm your password to disable') }}</label>
                        <input type="password" id="password-disable" name="password" class="form-control" required>
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button type="submit" class="btn btn-danger mt-2">
                        {{ __('Disable Two Factor Authentication') }}
                    </button>
                </form>
            @endif
        @else
            {{-- غير مفعلة --}}
            <p class="text-danger">{{ __('Two factor authentication is not enabled.') }}</p>

            {{-- زر التفعيل --}}
            <form method="POST" action="{{ route('two-factor.enable') }}">
                @csrf

                <div class="form-group">
                    <label for="password">{{ __('Password Confirmation') }}</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-success mt-2">
                    {{ __('Enable Two Factor Authentication') }}
                </button>
            </form>
        @endif
    </div>
</div>