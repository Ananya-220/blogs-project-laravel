<x-admin.auth.layout title="Register">

    <div class="bg-body-tertiary min-vh-100 d-flex flex-row align-items-center">
        <div class="container" style="max-width: 32rem">
            <div class="d-flex flex-column gap-4 mt-3">

                <x-admin.auth.card title="Create new account">

                    <form class="row gap-3 text-start" action="{{ route('register') }}" method="POST">
                        @csrf

                        <div>
                            <label class="form-label" for="name">Name</label>
                            <input class="form-control" id="name" name="name" type="text"
                                placeholder="Your name" value="{{ old('name') }}">

                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label" for="email">Email address</label>
                            <input class="form-control" id="email" name="email" type="email"
                                placeholder="your@email.com" value="{{ old('email') }}" autocomplete="off">

                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <x-admin.auth.password id="password" name="password" label="Password"
                            placeholder="Your password" />

                        <div>
                            <button class="btn btn-primary w-100" type="submit">
                                Create new account
                            </button>
                        </div>

                    </form>

                    <x-admin.auth.divider />

                    <x-admin.auth.footer text="Already have an account?" linkText="Sign in" :link="route('login')" />

                </x-admin.auth.card>

            </div>
        </div>
    </div>

</x-admin.auth.layout>
