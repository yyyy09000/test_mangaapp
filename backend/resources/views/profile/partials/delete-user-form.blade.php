<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            退会（アカウント削除）
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            アカウントを削除すると、データは元に戻せません。必要な情報がある場合は事前に控えてください。
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >退会する</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                本当に退会しますか？
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                退会するとアカウントとデータは削除され、元に戻せません。続ける場合はパスワードを入力してください。
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="パスワード" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4"
                    placeholder="パスワード"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    キャンセル
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    退会する
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
