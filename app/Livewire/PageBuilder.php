<?php

namespace App\Livewire;

use App\Models\Page;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Component;

class PageBuilder extends Component
{
    public ?Page $page = null;

    public int|string|null $pageId = null;

    public string $name = '';

    public string $slug = '';

    public string $html = '';

    public string $css = '';

    public string $js = '';

    public array $gjsData = [];

    public string $status = 'draft';

    public string $metaTitle = '';

    public string $metaDescription = '';

    public bool $isSaving = false;

    public bool $savedSuccess = false;

    protected $rules = [
        'name' => ['required', 'string', 'max:255'],
        'slug' => ['required', 'string', 'max:255'],
        'status' => ['required', 'in:draft,published'],
        'metaTitle' => ['nullable', 'string', 'max:255'],
        'metaDescription' => ['nullable', 'string', 'max:500'],
    ];

    public function mount(?int $pageId = null): void
    {
        if ($pageId) {
            $this->page = Page::findOrFail($pageId);
            $this->pageId = $pageId;
            $this->name = $this->page->name;
            $this->slug = $this->page->slug;
            $this->html = $this->page->html ?? '';
            $this->css = $this->page->css ?? '';
            $this->js = $this->page->js ?? '';
            $this->gjsData = $this->page->gjsData ?? [];
            $this->status = $this->page->status;
            $this->metaTitle = $this->page->meta_title ?? '';
            $this->metaDescription = $this->page->meta_description ?? '';
        }
    }

    public function updatedName(string $value): void
    {
        if (! $this->pageId) {
            $this->slug = Str::slug($value);
        }
    }

    /**
     * Called by Alpine/GrapeJS via $wire.saveContent(...)
     */
    public function saveContent(string $html, string $css, string $js, array $gjsData): void
    {
        $this->html = $html;
        $this->css = $css;
        $this->js = $js;
        $this->gjsData = $gjsData;
    }

    public function save(): void
    {
        if (empty($this->name)) {
            $this->name = 'Untitled Page ' . uniqid();
        }
        if (empty($this->slug)) {
            $this->slug = Str::slug($this->name);
        }

        $this->validate();

        $this->isSaving = true;

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'html' => $this->html,
            'css' => $this->css,
            'js' => $this->js,
            'gjsData' => $this->gjsData,
            'status' => $this->status,
            'meta_title' => $this->metaTitle,
            'meta_description' => $this->metaDescription,
        ];

        if ($this->page) {
            $this->page->update($data);
        } else {
            $this->page = Page::create($data);
            $this->pageId = $this->page->id;
        }

        $this->isSaving = false;
        $this->savedSuccess = true;

        $this->dispatch('page-saved', pageId: $this->page->id);
    }

    public function render(): View
    {
        return view('livewire.page-builder')
            ->layout('components.layouts.builder');
    }
}
