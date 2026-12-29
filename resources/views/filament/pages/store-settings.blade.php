<x-filament-panels::page>

    <form wire:submit="save"
          style="display: grid; gap: 1.25rem;">

        {{ $this->form }}

        <div>
            <x-filament::button
                type="submit"
                icon="heroicon-o-check">

                Simpan Profil Usaha

            </x-filament::button>
        </div>

    </form>

</x-filament-panels::page>