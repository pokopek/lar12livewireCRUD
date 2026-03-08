<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Pegawai;
use Illuminate\Validation\Rule;

class PegawaiForm extends Form
{
    public ?Pegawai $pegawai = null;

    public string $nama_pegawai = '';
    public string $alamat = '';
    public ?int $umur = null;
    public string $tanggal_lahir = '';
    public string $jenis_kelamin = '';

    protected function rules()
    {
        return [
            'nama_pegawai'   => 'required|string|max:255',Rule::unique('pegawai', 'nama_pegawai')->ignore($this->pegwai).
            'alamat'         => 'required|string|max:255',
            'umur'           => 'required|integer|min:0|max:150',
            'tanggal_lahir'  => 'required|date',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
        ];
    }

    public function setPegawai(Pegawai $pegawai)
    {
        $this->pegawai       = $pegawai;
        $this->nama_pegawai  = $pegawai->nama_pegawai;
        $this->alamat        = $pegawai->alamat;
        $this->umur          = $pegawai->umur;
        $this->tanggal_lahir = $pegawai->tanggal_lahir;
        $this->jenis_kelamin = $pegawai->jenis_kelamin;
    }

    public function store(): void
    {
        $this->validate();

        Pegawai::create($this->only([
            'nama_pegawai',
            'alamat',
            'umur',
            'tanggal_lahir',
            'jenis_kelamin',
        ]));

        $this->reset();
    }

    public function update()
    {
        $this->validate();

        $this->pegawai->update($this->only([
            'nama_pegawai',
            'alamat',
            'umur',
            'tanggal_lahir',
            'jenis_kelamin',
        ]));

        $this->reset();
    }
}
