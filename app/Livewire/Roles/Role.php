<?php

namespace App\Livewire\Roles;

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role as ModelsRole;

#[Layout('livewire.layouts.app')]
class Role extends Component
{

    public $editingId = null;
    public $name;
    public $selectedPermissions = [];

    public $roles = [];
    public $permissions = [];

    public function mount()
    {
        $this->roles = ModelsRole::all();
        $this->permissions = Permission::all();
    }

    public function edit($id)
    {
        $role = ModelsRole::findOrFail($id);
        $this->editingId = $role->id;
        $this->name = $role->name;
        $this->selectedPermissions = $role->permissions()->pluck('id')->toArray();
    }

    public function resetInput()
    {
        $this->editingId = null;
        $this->name = '';
        $this->selectedPermissions = [];
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'selectedPermissions' => 'nullable|array',
        ]);

        $role = ModelsRole::create(['name' => $this->name]);

        if (!empty($this->selectedPermissions)) {
            $role->syncPermissions($this->selectedPermissions);
        }

        $this->resetInput();
        $this->roles = ModelsRole::all();
        session()->flash('message', 'Role created successfully.');
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'selectedPermissions' => 'nullable|array',
        ]);

        $role = ModelsRole::findOrFail($this->editingId);
        $role->name = $this->name;
        $role->save();

        $permissions = Permission::whereIn('id', $this->selectedPermissions)->get();

        $role->syncPermissions($permissions);

        $this->resetInput();
        $this->roles = ModelsRole::all();
        session()->flash('message', 'Role updated successfully.');
    }

    public function getGroupedPermissionsProperty()
    {
        $grouped = [];

        foreach ($this->permissions as $permission) {
            // Split permission name by underscore
            $parts = explode('_', $permission->name);
            $group = ucfirst($parts[count($parts) - 1] === 'users' ? 'Users' : $parts[count($parts) - 1]);

            // Or better: take last part or the suffix you want as group
            // For example: view_users => group "Users", action "view"
            $action = $parts[0]; // view, edit, delete
            $resource = $parts[1] ?? 'General';

            $grouped[$resource][] = [
                'id' => $permission->id,
                'name' => $permission->name,
                'action' => ucfirst($action),
            ];
        }

        return $grouped;
    }


    #[Title('role')]
    public function render()
    {
        return view('livewire.roles.role');
    }
}
