<?php

namespace App\Livewire\Users;

use App\Models\Company;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.regulator')]
class ManageCompanies extends Component
{
    public $companies;
    public $showForm = false;
    public $editingId = null;
    public $name = '';
    public $email = '';
    public $apiKey = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:companies,email',
    ];

    public function mount()
    {
        $this->loadCompanies();
    }

    public function loadCompanies()
    {
        $this->companies = Company::orderBy('name')->get();
    }

    public function openCreateForm()
    {
        $this->resetForm();
        $this->showForm = true;
        $this->editingId = null;
    }

    public function edit($id)
    {
        $company = Company::findOrFail($id);
        $this->editingId = $company->id;
        $this->name = $company->name;
        $this->email = $company->email;
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate();

        $apiKey = Str::random(32);

        if ($this->editingId) {
            $company = Company::findOrFail($this->editingId);
            $company->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);
            $message = 'Company updated.';
        } else {
            $company = Company::create([
                'name' => $this->name,
                'email' => $this->email,
                'api_key' => $apiKey,
            ]);
            $message = 'Company created. API key: ' . $apiKey;
            // Optionally flash the key to session to show once
            session()->flash('new_api_key', $apiKey);
        }

        $this->resetForm();
        $this->loadCompanies();
        $this->dispatch('notify', $message, 'success');
    }

    public function regenerateApiKey($id)
    {
        $company = Company::findOrFail($id);
        $newKey = Str::random(32);
        $company->update(['api_key' => $newKey]);
        session()->flash('new_api_key_' . $id, $newKey);
        $this->loadCompanies();
        $this->dispatch('notify', 'API key regenerated.', 'success');
    }

    public function delete($id)
    {
        Company::findOrFail($id)->delete();
        $this->loadCompanies();
        $this->dispatch('notify', 'Company deleted.', 'success');
        if ($this->editingId == $id) $this->resetForm();
    }

    public function cancel()
    {
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->showForm = false;
        $this->editingId = null;
        $this->name = '';
        $this->email = '';
        $this->apiKey = '';
    }

    public function render()
    {
        return view('livewire.users.manage-companies');
    }
}
