<x-jet-form-section submit="updateProfileInformation">

@can('waiting')
    @extends('layouts.wainting')
    @section('content')

   
    @endsection
@else

    <x-slot name="description">
    </x-slot>
        <x-slot name="form">
        <div id="teste1" class="container_one">
            <!-- Profile Photo -->
            <div class="container_profile_update">
                <x-slot name="title">
                {{ __('Informação do Perfil') }}
                </x-slot>
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4">
                    <!-- Profile Photo File Input -->
                
                    <div class="img_center_profile" x-show="! photoPreview">
                        <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}" class="rounded-full h-20 w-20 object-cover">

                        <div class="org_func">
                            <input type="file" class="hidden"
                                        wire:model="photo"
                                        x-ref="photo"
                                        x-on:change="
                                                photoName = $refs.photo.files[0].name;
                                                const reader = new FileReader();
                                                reader.onload = (e) => {
                                                    photoPreview = e.target.result;
                                                };
                                                reader.readAsDataURL($refs.photo.files[0]);
                                        " />
                            @if ($this->user->profile_photo_path)
                                <x-jet-secondary-button type="button" class="mt-2" wire:click="deleteProfilePhoto">
                                    {{ __('Remover Foto') }}
                                </x-jet-secondary-button>
                            @endif
                        </div>
                    </div>

                    <!-- New Profile Photo Preview -->
                    <div class="img_center_profile" x-show="photoPreview" style="display: none;">
                        <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center"
                            x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                        </span>
                    </div>

                    <x-jet-input-error for="photo" class="img_center_profile" />
                </div>
                @endif
                
                

            <!-- Name -->
            <div class="container_profile_name_email">
                <div class="col-span-6 sm:col-span-4">
                    <x-jet-label for="name" value="{{ __('Name') }}" />
                    <x-jet-input id="name" type="text"  class="input_profile"  wire:model.defer="state.name" autocomplete="name" />
                    <x-jet-input-error for="name" class="mt-2" />
                </div>

                <!-- Email -->
                <div class="col-span-6 sm:col-span-4">
                    <x-jet-label for="email" value="{{ __('Email') }}" />
                    <x-jet-input id="email" type="email"  class="input_profile"  wire:model.defer="state.email" />
                    <x-jet-input-error for="email" class="mt-2" />
                </div>
            </div>


   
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
        </div>
    </div>

    </x-slot>   
    @endcan



</x-jet-form-section>


