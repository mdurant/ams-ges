<?php

namespace App\Livewire\Admin\Users;

use App\Events\UserUpdated;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[On('ams.user.updated')]
class Index extends Component
{
    use WithPagination;

    public ?int $editingId = null;

    /**
     * @var array<string, mixed>
     */
    public array $form = [
        'name' => '',
        'email' => '',
        'password' => '',
        'role' => 'requester',
        'is_active' => true,
    ];

    public function save(): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);

        $user = $this->editingId ? User::query()->findOrFail($this->editingId) : new User;

        $rules = [
            'form.name' => ['required', 'max:255'],
            'form.email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'form.role' => ['required', 'exists:roles,name'],
            'form.is_active' => ['boolean'],
        ];

        $rules['form.password'] = $user->exists
            ? ['nullable', Password::defaults()]
            : ['required', Password::defaults()];

        $validated = $this->validate($rules)['form'];

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $validated['is_active'],
            'timezone' => 'America/Santiago',
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();
        $user->syncRoles([$validated['role']]);
        UserUpdated::dispatch($user, $user->wasRecentlyCreated ? 'created' : 'updated');

        $this->resetForm();
        session()->flash('status', 'Usuario guardado correctamente.');
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);

        $user = User::query()->with('roles')->findOrFail($id);
        $this->editingId = $user->id;
        $this->form = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'role' => $user->roles->first()?->name ?? 'requester',
            'is_active' => $user->is_active,
        ];
    }

    public function sendVerificationCode(int $id, OtpService $otpService): void
    {
        abort_unless(auth()->user()->can('users.manage'), 403);

        $user = User::query()->findOrFail($id);
        $otpService->issue($user);

        session()->flash('status', 'Código de verificación reenviado.');
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->form = ['name' => '', 'email' => '', 'password' => '', 'role' => 'requester', 'is_active' => true];
    }

    public function render()
    {
        abort_unless(auth()->user()->can('users.manage'), 403);

        return view('livewire.admin.users.index', [
            'users' => User::query()->with('roles')->latest()->paginate(10),
            'roles' => Role::query()->orderBy('name')->get(),
        ])->layout('layouts.app');
    }
}
