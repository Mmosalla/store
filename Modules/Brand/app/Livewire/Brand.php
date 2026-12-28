<?php

namespace Modules\Brand\Livewire;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Modules\Category\Models\Category;
use Illuminate\Support\Facades\File;

class Brand extends Component
{
    use WithPagination, WithFileUploads;

    public $EditIndex;

    public $search;

    public $title;
    public $image;

    public function createBrand(): void
    {
        $this->validate([
            'title' => [
                'required',
                'unique:brands,title',
            ],
            'image' => 'required|mimes:jpeg,jpg,png,gif,webp,image|max:2024',
        ]);
        $image_name = $this->image->hashName();
        $this->image->storeAs('Images/Brands/', $image_name, 'public');
        \Modules\Brand\Models\Brand::query()->create([
            'title' => $this->title,
            'slug' => make_slug($this->title),
            'image' => $image_name,
        ]);
        $this->reset(['title', 'image']);
        $this->dispatch('brandCreated', message: 'برند با موفقیت ساخته شد');
    }

    public function editBrand($brandId): void
    {
        $this->EditIndex = $brandId;
        $brand = \Modules\Brand\Models\Brand::query()->findOrFail($brandId);
        $this->title = $brand->title;
    }

    public function updateBrand(): void
    {
        $brand = \Modules\Brand\Models\Brand::query()
            ->findOrFail($this->EditIndex);
        if ($brand) {
            $this->validate([
                'title' => [
                    'required',
                    'unique:brands,title,' . $brand->id,
                ],
                'image' => 'required|mimes:jpeg,jpg,png,gif,webp,image|max:2024',
            ]);
            if ($this->image) {
                $image_name = $this->image->hashName();
                $this->image->storeAs('Images/Brands/', $image_name, 'public');
            }
            $brand->update([
                'title' => $this->title,
                'slug' => make_slug($this->title),
                'image' => $this->image ? $image_name : $brand->image,
            ]);
            $this->reset(['title', 'image', 'EditIndex']);
            $this->dispatch('brandUpdated', message: 'برند ویرایش شد');
            return;
        } else {
            $this->dispatch('brandNotFound', message:'برند پیدا نشد');
            return;
        }
    }


    #[On('deleteBrand')]
    public function delete($brandId): void
    {
        $brand = \Modules\Brand\Models\Brand::query()->find($brandId);

        if (!$brand) {
            $this->dispatch('brandNotFound', message: 'برند پیدا نشد');
            return;
        }
        if ($brand->image && File::exists(public_path('Images/Brands/'.$brand->image))) {
            File::delete(public_path('Images/Brands/'.$brand->image));
        }
        $brand->delete();
        $this->reset(['title', 'image', 'EditIndex']);
        $this->dispatch('brandDeleted', message: 'برند حذف شد');
    }
    #[Computed]
    public function brands()
    {
        return \Modules\Brand\Models\Brand::query()
            ->paginate(10);
    }

    public function searchData(): void
    {
        $this->brands = \Modules\Brand\Models\Brand::query()
            ->where('title', 'like', '%' . $this->search . '%')
            ->paginate('10');
    }



    #[Layout('dashboard::components.layouts.master'), Title('مدیریت برند ها')]
    public function render(): view
    {
        return view('brand::livewire.brand');
    }
}
