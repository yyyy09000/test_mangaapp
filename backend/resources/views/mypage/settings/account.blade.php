<x-public-layout title="アカウント変更">
    <div class="space-y-4">
        <div class="rounded-lg border bg-white p-4">
            @include('profile.partials.update-password-form')
        </div>

        <div class="rounded-lg border bg-white p-4">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-public-layout>

