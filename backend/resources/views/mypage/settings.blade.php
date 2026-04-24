<x-public-layout title="アカウント設定">
    <div class="rounded-lg border bg-white divide-y overflow-hidden">
        <a href="{{ route('mypage.settings.account') }}"
            class="flex items-center justify-between gap-3 px-4 py-4 hover:bg-gray-50">
            <div class="font-medium text-gray-900">アカウント変更</div>
            <div class="text-gray-400">
                <svg viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.24 4.24a.75.75 0 0 1 0 1.06l-4.24 4.24a.75.75 0 0 1-1.06.02Z" clip-rule="evenodd" />
                </svg>
            </div>
        </a>

        <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
            @csrf
        </form>

        <button
            type="button"
            class="w-full flex items-center justify-between gap-3 px-4 py-4 hover:bg-gray-50 text-left"
            x-data
            x-on:click.prevent="$dispatch('open-modal', 'confirm-logout')"
        >
            <div class="font-medium text-gray-900">ログアウト</div>
            <div class="text-gray-400">
                <svg viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.24 4.24a.75.75 0 0 1 0 1.06l-4.24 4.24a.75.75 0 0 1-1.06.02Z" clip-rule="evenodd" />
                </svg>
            </div>
        </button>

        <a href="{{ route('mypage.settings.profile') }}"
            class="flex items-center justify-between gap-3 px-4 py-4 hover:bg-gray-50">
            <div class="font-medium text-gray-900">プロフィール変更</div>
            <div class="text-gray-400">
                <svg viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L10.94 10 7.23 6.29a.75.75 0 1 1 1.06-1.06l4.24 4.24a.75.75 0 0 1 0 1.06l-4.24 4.24a.75.75 0 0 1-1.06.02Z" clip-rule="evenodd" />
                </svg>
            </div>
        </a>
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
</x-public-layout>

