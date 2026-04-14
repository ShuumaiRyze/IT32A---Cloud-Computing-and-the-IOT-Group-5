<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        We have emailed you a 6-digit security code. Please enter it below to access your Control Panel.
    </div>

    <form method="POST" action="{{ route('2fa.check') }}">
        @csrf
        <div>
            <x-input-label for="code" value="Security Code" />
            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" required autofocus autocomplete="one-time-code" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                Verify Code
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>