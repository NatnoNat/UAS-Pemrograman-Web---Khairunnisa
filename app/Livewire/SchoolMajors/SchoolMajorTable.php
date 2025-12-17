<?php

namespace App\Livewire\SchoolMajors;

use App\Models\SchoolMajor;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Halaman Daftar Jurusan')]
class SchoolMajorTable extends Component
{
    use WithPagination;

    public string $query = '';
    public int $limit = 5;
    public string $orderByColumn = 'name';
    public string $orderBy = 'asc';

    /**
     * Reset pagination ketika filter berubah
     */
    public function updated(): void
    {
        $this->resetPage();
    }

    /**
     * LISTENER EVENT (WAJIB DIPISAH DARI RENDER)
     * Event ini akan memaksa komponen re-render
     */
    #[On('school-major-created')]
    #[On('school-major-updated')]
    #[On('school-major-deleted')]
    public function refreshTable(): void
    {
        // kosong saja sudah cukup
    }

    /**
     * Render tabel
     */
    public function render(): View
    {
        $schoolMajors = SchoolMajor::search($this->query)
            ->orderBy($this->orderByColumn, $this->orderBy)
            ->paginate($this->limit);

        return view('livewire.school-majors.school-major-table', [
            'schoolMajors' => $schoolMajors,
        ]);
    }

    /**
     * Reset filter ke default
     */
    public function resetFilter(): void
    {
        $this->reset([
            'query',
            'limit',
            'orderByColumn',
            'orderBy',
        ]);
    }
}
