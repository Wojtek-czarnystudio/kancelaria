<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Resetowanie hasła')" :description="__('Wpisz poniżej swoje nowe hasło')" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="resetPassword" class="flex flex-col gap-6">
        <!-- Email Address -->
        <flux:input
            wire:model="email"
            :label="__('Adres e-mail')"
            type="email"
            required
            autocomplete="email"
        />

        <!-- Password -->
        <flux:input
            wire:model="password"
            :label="__('Nowe hasło')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('Hasło')"
            viewable
        />

        <!-- Confirm Password -->
        <flux:input
            wire:model="password_confirmation"
            :label="__('Powtórz nowe hasło')"
            type="password"
            required
            autocomplete="new-password"
            :placeholder="__('Powtórz hasło')"
            viewable
        />

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('Zmień hasło') }}
            </flux:button>
        </div>
    </form>
</div>
