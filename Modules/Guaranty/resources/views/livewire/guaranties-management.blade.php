@assets
<link rel="stylesheet" href="{{asset('Panel/Guaranty/style.css')}}">
<script src="">{{asset('Panel/Guaranty/script.js')}}</script>
@endassets
<div>
    @include('dashboard::components.layouts.loader')


    <!-- ════════════ فرم افزودن گارانتی ════════════ -->
    <section class="panel form-panel">
        <div class="form-head">
            <div class="form-head-ico">
                <svg class="ico">
                    <use href="#i-plus"/>
                </svg>
            </div>
            @if($EditIndex)
                <div>
                    <h3>ویرایش گارانتی </h3>
                    <p>نام گارانتی را وارد و ویرایش کنید</p>
                </div>
            @else
                <div>
                    <h3>افزودن گارانتی جدید</h3>
                    <p>نام گارانتی را وارد و ثبت کنید</p>
                </div>
            @endif

        </div>

        <!-- ══════════════════════════════════════════════════
             فرم ثبت گارانتی
             توجه: input دارای id/name="marker" است — همان‌طور که خواستی
             اعتبارسنجی به JS داینامیک خودت واگذار شده
             ══════════════════════════════════════════════════ -->
        <form class="guarantee-form" data-guarantee-form novalidate>
            <div class="form-grid">

                <!-- نام گارانتی -->
                <div class="form-field" data-field>
                    <label for="marker">نام گارانتی</label>
                    <input
                        wire:model="title"
                        type="text"
                        id="marker"
                        name="marker"
                        class="form-input"
                        placeholder="مثلاً گارانتی ۱۸ ماهه"
                    >
                    <!-- ⚠️ [PAGE-ERR] برای نمایش خطا:
                         کلاس has-error را به .form-field اضافه کن -->
                    @error('title')
                    <span class="field-error has-error">{{$message}}</span>
                    @enderror
                </div>

                <!-- دکمه ثبت -->
                <div class="form-field form-field-btn">
                    @if($EditIndex)
                        <label>&nbsp;</label>
                        <button wire:click.prevent="updateGuaranty" class="btn-gold">
                            ویرایش گارانتی
                        </button>
                    @else
                        <label>&nbsp;</label>
                        <button wire:click.prevent="createGuaranty" class="btn-gold">
                            <svg class="ico">
                                <use href="#i-check"/>
                            </svg>
                            ذخیره گارانتی
                        </button>
                    @endif

                </div>
            </div>
        </form>
    </section>

    <!-- ════════════ لیست گارانتی‌ها ════════════ -->
    <section class="panel">

        <div class="panel-head">
            <div>
                <h3>لیست گارانتی‌ها</h3>
                <p>{{$this->guaranties->count()}} گارانتی در سیستم ثبت شده است.</p>
            </div>
            <div class="toolbar">
                <div class="search-box">
                    <svg class="ico">
                        <use href="#i-search"/>
                    </svg>
                    <input wire:model="search" @keyup.enter="$wire.searchData" type="text"
                           placeholder="جستجو در گارانتی‌ها...">
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════════════════════
             نمای گارانتی‌ها (جدول + پیجینیشن)
             برای حالت Empty این والد را hidden کن
             و #guaranteesEmptyState را نمایش بده
             ══════════════════════════════════════════════════════ -->
        <div data-guarantees-view>

            <div class="tbl-wrap">
                <table>
                    <thead>
                    <tr>
                        <th class="center" style="width:70px">ردیف</th>
                        <th>نام گارانتی</th>
                        <th class="center" style="width:220px">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>

                    @forelse($this->guaranties as $index => $guaranty)
                        <tr>
                            <td class="center"><span class="row-num">{{$this->guaranties->count()}}</span></td>
                            <td>
                                <div class="cell-guarantee">
                                    <div class="guarantee-avatar">
                                        <svg class="ico">
                                            <use href="#i-award"/>
                                        </svg>
                                    </div>
                                    <div class="guarantee-info">
                                        <strong>{{$guaranty->title}}</strong>
                                    </div>
                                </div>
                            </td>
                            <td class="center">
                                <div class="actions">
                                    <button wire:click.prevent="editGuaranty({{$guaranty->id}})" class="act-btn ghost">
                                        <svg class="ico">
                                            <use href="#i-pencil"/>
                                        </svg>
                                        ویرایش
                                    </button>
                                    <button wire:click="$dispatch('delete' , {'id':{{$guaranty->id}}})"
                                            class="act-btn danger"
                                            data-open-modal="deleteGuaranteeModal"
                                            data-guarantee-name="گارانتی اصلی">
                                        <svg class="ico">
                                            <use href="#i-trash"/>
                                        </svg>
                                        حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <div class="empty-state" id="guaranteesEmptyState">
                            <div class="empty-icon">
                                <svg class="ico">
                                    <use href="#i-award"/>
                                </svg>
                            </div>
                            <h4>هنوز گارانتی ثبت نشده است</h4>
                            <p>برای شروع، اولین گارانتی خود را با استفاده از فرم بالا اضافه کنید.</p>
                        </div>
                    @endforelse

                    </tbody>
                </table>
            </div>

            <div class="pagination-bar">{{$this->guaranties->links('vendor.livewire.custom_pagination')}}</div>

        </div>

    </section>
</div>
@script
<script>

    $wire.on('guarantyUpdated', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
    $wire.on('guarantyCreated', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
    $wire.on('guarantyNotFound', (event) => {
        $.toast.error(event.message, {
            duration: 8000
        });
    });
    $wire.on('delete', (event) => {
        $.toast.confirm('آیا از حذف این برند اطمینان دارید؟', {

            onConfirm: () => {
                $wire.dispatch('deleteGuaranty', {guarantyId: event.id});
            },

            onCancel: () => {
                $.toast.info('حذف لغو شد.');
            }

        });
    });
    $wire.on('guarantyDeleted', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
</script>
@endscript
