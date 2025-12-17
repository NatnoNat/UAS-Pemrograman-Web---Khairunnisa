<?php

namespace App\Livewire\Forms;

use App\Models\SchoolMajor;
use Livewire\Form;

class StoreSchoolMajorForm extends Form
{
    public string $name = '';
    public string $abbreviation = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'abbreviation' => 'required|string|max:10',
        ];
    }

    public function store(): void
    {
        $this->validate();

        SchoolMajor::create([
            'name' => $this->name,
            'abbreviation' => $this->abbreviation,
        ]);

        $this->reset();
    }
}
