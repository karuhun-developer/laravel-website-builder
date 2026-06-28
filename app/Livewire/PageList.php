<?php

namespace App\Livewire;

use App\Models\Page;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class PageList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public ?int $deletingId = null;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => '', 'as' => 'status'],
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId = $id;
    }

    public function delete(): void
    {
        if ($this->deletingId) {
            Page::findOrFail($this->deletingId)->delete();
            $this->deletingId = null;
            session()->flash('success', 'Page deleted successfully.');
        }
    }

    public function cancelDelete(): void
    {
        $this->deletingId = null;
    }

    public function toggleStatus(int $id): void
    {
        $page = Page::findOrFail($id);
        $page->status = $page->status === 'published' ? 'draft' : 'published';
        $page->save();
    }

    public function render(): View
    {
        $pages = Page::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('slug', 'like', "%{$this->search}%"))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(12);

        return view('livewire.page-list', ['pages' => $pages])
            ->layout('components.layouts.app', ['title' => 'Page Builder']);
    }
}
