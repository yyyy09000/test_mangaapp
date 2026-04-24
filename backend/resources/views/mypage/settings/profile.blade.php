<x-public-layout title="プロフィール変更">
    <div class="rounded-lg border bg-white p-4">
        @include('profile.partials.update-profile-information-form', ['user' => $user])
    </div>
</x-public-layout>

