<x-admin.auth.layout title="Login">

    <div class="bg-body-tertiary min-vh-100 d-flex flex-row align-items-center">
        <div class="container" style="max-width: 32rem">
            <div class="d-flex flex-column gap-4 mt-3">

                <x-admin.auth.card title="Login to your account">

                    <form class="row gap-3" action="{{ route('login') }}" method="POST">
                        @csrf

                        <div>
                            <label class="form-label" for="email">Email address</label>
                            <input class="form-control" id="email" name="email" type="email"
                                placeholder="your@email.com">
                        </div>

                        <x-admin.auth.password id="password" name="password" label="Password"
                            placeholder="Your password" />

                        <div>
                            <button class="btn btn-primary w-100" type="submit">
                                Sign in
                            </button>
                        </div>
                    </form>

                    <x-admin.auth.divider />

                    <x-admin.auth.footer text="Need an account?" linkText="Sign up" :link="route('register')" />

                </x-admin.auth.card>

            </div>
        </div>
    </div>

</x-admin.auth.layout>
