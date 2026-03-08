<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Pegawai;

new class extends Component {

    public ?Pegawai $pegawai = null;

    #[On('delete-pegawai')]
    public function confirm($id)
    {
        $this->pegawai = Pegawai::findOrFail($id);
        Flux::modal('delete-pegawai')->show();
    }

    public function delete()
    {
        $this->pegawai?->delete();

        Flux::modal('delete-pegawai')->close();
        session()->flash('danger','Data berhasil dihapus');
        $this->dispatch('$refresh')->to('pages.pegawai.index');
    }
};
?>

<div>
    {{-- I begin to speak only when I am certain what I will say is not better left unsaid. - Cato the Younger --}}
</div>
