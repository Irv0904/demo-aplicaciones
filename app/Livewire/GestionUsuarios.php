<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class GestionUsuarios extends Component
{
    public string $nombre = '';
    public string $email = '';
    public string $rol = 'inspector';

    public ?string $passwordGenerada = null;
    public ?string $passwordParaEmail = null;

    public function mount(): void
    {
        abort_unless(auth()->user()->hasRole('tecnico'), 403);
    }

    public function crearUsuario(): void
    {
        $this->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'rol' => ['required', Rule::in(['tecnico', 'administrador', 'inspector'])],
        ]);

        $password = Str::password(12);

        $user = User::create([
            'name' => $this->nombre,
            'email' => $this->email,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ]);

        $user->syncRoles([$this->rol]);

        $this->passwordGenerada = $password;
        $this->passwordParaEmail = $this->email;

        $this->reset(['nombre', 'email', 'rol']);
        $this->rol = 'inspector';
    }

    public function eliminarUsuario(User $user): void
    {
        if ($user->id === Auth::id()) {
            return;
        }

        $user->delete();
    }

    public function render()
    {
        return view('livewire.gestion-usuarios', [
            'usuarios' => User::with('roles')->orderBy('name')->get(),
        ]);
    }
}
