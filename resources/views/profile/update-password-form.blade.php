<x-jet-form-section submit="updatePassword">
@can('waiting')
    @extends('layouts.wainting')
    @section('content')

   
    @endsection
@else

    <x-slot name="title">
        {{ __('Alterar Senha') }}
    </x-slot>

    <x-slot name="description">
        
    </x-slot>

    <x-slot name="form">
        <div class="container_update_password">
            <div class="col-span-6 sm:col-span-4">
                <x-jet-label for="current_password" value="{{ __('Senha Atual') }}" />
                <x-jet-input id="current_password" type="password"  class="input_profile" wire:model.defer="state.current_password" autocomplete="current-password" />
                <x-jet-input-error for="current_password" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-jet-label for="password" value="{{ __('Nova Senha') }}" />
                <x-jet-input id="password" type="password"  class="input_profile" wire:model.defer="state.password" autocomplete="new-password" />
                <x-jet-input-error for="password" class="mt-2" />
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-jet-label for="password_confirmation" value="{{ __('Repita a Senha') }}" />
                <x-jet-input id="password_confirmation" type="password"  class="input_profile" wire:model.defer="state.password_confirmation" autocomplete="new-password" />
                <x-jet-input-error for="password_confirmation" class="mt-2" />
            </div>
        </div>
    </x-slot>

    <x-slot name="actions">
                <div class="bloco_btn">
                    <div class="user_saved">
                        <x-jet-action-message class="mr-3" on="saved">
                            {{ __('Alterações Salvas.') }}
                        </x-jet-action-message>
                    </div>

                    <x-jet-button class="btn_user" wire:loading.attr="disabled" wire:target="photo">
                        {{ __('Salvar') }}
                    </x-jet-button>
                </div>
            </x-slot>
            @endcan


</x-jet-form-section>
