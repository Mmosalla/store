<?php

namespace Modules\Category\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Category\Models\Category;

class CategoryManagement extends Component
{
    use WithPagination;

    public $EditIndex;
    public $search;
    public $title;
    public $parent_category;

    public function createCategory(): void
    {
        $this->validate([
            'title' => [
                'required',
                'unique:categories,title',
            ],
            'parent_category' => 'nullable',
        ]);
        Category::query()->create([
            'title' => $this->title,
            'slug' => make_slug($this->title),
            'parent_id' => $this->parent_category,
        ]);
        $this->reset(['title', 'parent_category']);
        $this->dispatch('categoryCreated' , message : 'دسته بندی با موفقیت ساخته شد');
    }

    public function editCategory($categoryId): void
    {
        $this->EditIndex = $categoryId;
        $category = Category::query()->findOrFail($categoryId);
        $this->title = $category->title;
        $this->parent_category = $category->parentCategory->id;
    }

    public function updateCategory(): void
    {
        $category = Category::query()
            ->findOrFail($this->EditIndex);
        if ($category) {
            $this->validate([
                'title' => [
                    'required',
                    'unique:categories,title,' . $category->id,
                ]
            ]);
            $category->update([
                'title' => $this->title,
                'slug' => make_slug($this->title),
                'parent_id' => $this->parent_category,
            ]);
            $this->reset(['title', 'parent_category', 'EditIndex']);
            $this->dispatch('categoryUpdated', message: 'دسته بندی ویرایش شد');
            return;
        }else{
            $this->dispatch('categoryNotFound', 'دسته بندی پیدا نشد');
            return;
        }
    }

    #[On('deleteCategory')]
    public function delete($categoryId): void
    {
        $category = Category::query()->findOrFail($categoryId);
        if ($category) {
            $category->delete();
            $this->reset(['title', 'parent_category' , 'EditIndex']);
            $this->dispatch('categoryDeleted', message:'دسته بندی حذف شد');

            return;
        }else{
            $this->dispatch('categoryNotFound', message:'دسته بندی پیدا نشد');
            return;
        }
    }

    public function searchData(): void
    {
        $this->categories = Category::query()
            ->where('title', 'like', '%' . $this->search . '%')
            ->paginate('10');
    }
    #[Computed]
    public function categories()
    {
        return Category::query()
            ->with('parentCategory')
            ->paginate(10);
    }

    #[Layout('dashboard::components.layouts.master'), Title('مدیریت دسته بندی ها')]
    public function render(): view
    {
        $categories = Category::getCategories();
        return view('category::livewire.category-management' , compact('categories'));
    }
}
