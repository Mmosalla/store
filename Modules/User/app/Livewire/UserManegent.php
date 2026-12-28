<?php

namespace Modules\User\Livewire;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Auth\Enums\UserStatusEnum;

class UserManegent extends Component
{
    use WithPagination;

    public $statuses=[] ;
    public $search;

protected $paginationTheme = 'bootstrap';


    #[Computed]
    public function users()
    {
        return User::query()
            ->paginate(10);
    }

    public function searchData(): void
    {
        $this->users = User::query()
            ->where('username', 'like', '%' . $this->search . '%')
            ->orWhere('mobile', 'like', '%' . $this->search . '%')
            ->paginate(10);
    }

    #[Layout('dashboard::components.layouts.master') , Title('مدیریت کاربران')]
    public function render(): view
    {
        return view('user::livewire.user-manegent');
    }
}
