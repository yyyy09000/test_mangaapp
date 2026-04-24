<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
            @csrf
        </form>

        <button
            type="button"
            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            x-data
            x-on:click.prevent="$dispatch('open-modal', 'confirm-logout')"
        >
            {{ __('Log Out') }}
        </button>
    </div>

    <x-modal name="confirm-logout" focusable>
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">ログアウトしますか？</h2>
            <div class="mt-6 flex justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">NO</x-secondary-button>
                <x-primary-button type="submit" form="logout-form">OK</x-primary-button>
            </div>
        </div>
    </x-modal>
</x-guest-layout>
