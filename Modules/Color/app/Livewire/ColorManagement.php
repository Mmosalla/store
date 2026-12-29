<?php

namespace Modules\Color\Livewire;

use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Color\Models\Color;

class ColorManagement extends Component
{
    use WithPagination;
    #[Validate('required|unique:colors,name')]
    public $name;
    #[Validate('required|unique:colors,code')]
    public $code;
    public $search;
    public $editIndex;

    public function createRow(): void
    {
        $this->validate();

        Color::query()->create([
            'name' => $this->name,
            'code' => $this->code,
        ]);

        $this->dispatch('colorCreated', message: 'رنگ ایجاد شد');
        $this->reset(['name', 'code']);

    }

    public function editRow($id): void
    {
        $this->editIndex = $id;
        $color = Color::query()->findOrFail($id);
        $this->name = $color->name;
        $this->code = $color->code;
    }

    public function updateRow(): void
    {

        $this->validate();
        $color = Color::query()->findOrFail($this->editIndex);
        $color->update([
            'name' => $this->name,
            'code' => $this->code,
        ]);
        $this->dispatch('colorDeleted', message: 'رنگ ویرایش شد');
        $this->reset(['name', 'code' , 'editIndex']);
    }

    #[Computed()]
    public function colors():Paginator
    {
        return Color::query()->paginate(10);
    }

    #[On('deleteColor')]
    public function destroyRow($color_id): void
    {
        Color::destroy($color_id);
    }

    public function searchData(): void
    {
        $this->colors = Color::query()
            ->where('name', 'like', '%'.$this->search.'%')
            ->paginate(10);
    }

    #[Layout('dashboard::components.layouts.master'), Title('مدیریت رنگ ها ها')]
    public function render(): view
    {
        return view('color::livewire.color-management');
    }
}
