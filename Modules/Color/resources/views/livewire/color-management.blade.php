<div>
    @assets
    <link rel="stylesheet" href="{{asset('Panel/Color/style.css')}}">
    @endassets

    <!-- ════════════ فرم افزودن رنگ ════════════ -->
    <section class="panel form-panel">
        <div class="form-head">
            <div class="form-head-ico">
                <svg class="ico">
                    <use href="#i-plus"/>
                </svg>
            </div>
            @if($editIndex)
                <div>
                    <h3>ویرایش رنگ جدید</h3>
                    <p>کد رنگ (HEX) و نام آن را ویرایش کنید</p>
                </div>
            @else
                <div>
                    <h3>افزودن رنگ جدید</h3>
                    <p>کد رنگ (HEX) و نام آن را وارد کنید</p>
                </div>
            @endif

        </div>

        <form class="color-form" data-color-form novalidate>
            <div class="form-grid">

                <!-- کد رنگ (با پیش‌نمایش دایره‌ای) -->
                <!-- ⚠️ [PAGE-COLOR] برای به‌روزرسانی زنده پیش‌نمایش:
                     previewEl.style.setProperty('--preview', colorCode) -->
                <div class="form-field" data-field>
                    <label for="colorCode">کد رنگ</label>
                    <div class="color-input-wrap">
                        <span class="color-preview" data-color-preview style="--preview:{{$code}};"></span>
                        <input
                            wire:ignore
                            wire:model.live="code"
                            type="text"
                            id="colorCode"
                            name="color_code"
                            class="form-input"
                            placeholder="#F5B31E"
                            autocomplete="off"
                            dir="ltr"
                            maxlength="9"
                        >
                    </div>
                    @error('code')
                    <span class="field-error has-error">{{$message}}</span>
                    @enderror
                </div>
                <!-- نام رنگ -->
                <div class="form-field" data-field>
                    <label for="colorName">نام رنگ</label>
                    <input
                        wire:model="name"
                        type="text"
                        id="colorName"
                        name="name"
                        class="form-input"
                        placeholder="مثلاً طلایی"
                        autocomplete="off"
                    >
                    @error('name')
                    <span class="field-error has-error">{{$message}}</span>
                    @enderror                </div>

                <!-- دکمه ثبت -->
                <div class="form-field form-field-btn">
                    @if($editIndex)
                        <label>&nbsp;</label>
                        <button wire:click.prevent="updateRow" class="btn-gold">
                            ویرایش رنگ
                        </button>
                    @else
                        <label>&nbsp;</label>
                        <button wire:click.prevent="createRow" class="btn-gold">
                            <svg class="ico">
                                <use href="#i-check"/>
                            </svg>
                            ذخیره رنگ
                        </button>
                    @endif

                </div>
            </div>
        </form>
    </section>

    <!-- ════════════ لیست رنگ‌ها ════════════ -->
    <section class="panel">

        <div class="panel-head">
            <div>
                <h3>لیست رنگ‌ها</h3>
                <p>{{$this->colors->count()}} رنگ در سیستم ثبت شده است.</p>
            </div>
            <div class="toolbar">
                <div class="search-box">
                    <svg class="ico">
                        <use href="#i-search"/>
                    </svg>
                    <input wire:model="search" @keyup.enter="$wire.searchData" type="text"
                           placeholder="جستجو در رنگ‌ها...">
                </div>
            </div>
        </div>

        <!-- ══════════════════════════════════════════════════════
             نمای رنگ‌ها (جدول + پیجینیشن)
             برای حالت Empty این والد را hidden کن
             و #colorsEmptyState را نمایش بده
             ══════════════════════════════════════════════════════ -->
        <div data-colors-view>

            <div class="tbl-wrap">
                <table>
                    <thead>
                    <tr>
                        <th class="center" style="width:70px">ردیف</th>
                        <th>نام رنگ</th>
                        <th>کد رنگ</th>
                        <th class="center" style="width:220px">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>


                    @forelse($this->colors as $index=>$color)
                        <tr>
                            <td class="center"><span class="row-num">{{$this->colors->firstItem() + $index}}</span></td>
                            <td>
                                <div class="cell-color">
                                    <span class="color-swatch" style="--swatch: {{$color->code}};" aria-hidden="true"></span>
                                    <div class="color-info">
                                        <strong>{{$color->name}}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="color-code">{{$color->code}}</span>
                            </td>
                            <td class="center">
                                <div class="actions">
                                    <button wire:click.prevent="editRow({{$color->id}})" class="act-btn ghost">
                                        <svg class="ico">
                                            <use href="#i-pencil"/>
                                        </svg>
                                        ویرایش
                                    </button>
                                    <button wire:click="$dispatch('delete' , {'id':{{$color->id}}})"  class="act-btn danger"
                                            data-open-modal="deleteColorModal"
                                            data-color-name="طلایی">
                                        <svg class="ico">
                                            <use href="#i-trash"/>
                                        </svg>
                                        حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <div class="empty-state" id="colorsEmptyState" hidden>
                            <div class="empty-icon">
                                <svg class="ico">
                                    <use href="#i-palette"/>
                                </svg>
                            </div>
                            <h4>هنوز هیچ رنگی ثبت نشده است</h4>
                            <p>برای شروع، اولین رنگ خود را با استفاده از فرم بالا اضافه کنید.</p>
                            <button type="button" class="btn-gold"
                                    onclick="document.getElementById('colorCode').focus()">
                                <svg class="ico">
                                    <use href="#i-plus"/>
                                </svg>
                                افزودن اولین رنگ
                            </button>
                        </div>
                    @endforelse


                    </tbody>
                </table>
            </div>
            <div class="pagination-bar">{{$this->colors->links('vendor.livewire.custom_pagination')}}</div>
        </div>

    </section>
</div>
@script
<script>

    $wire.on('colorUpdated', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
    $wire.on('colorCreated', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
    $wire.on('colorNotFound', (event) => {
        $.toast.error(event.message, {
            duration: 8000
        });
    });
    $wire.on('delete', (event) => {
        $.toast.confirm('آیا از حذف این رنگ اطمینان دارید؟', {

            onConfirm: () => {
                $wire.dispatch('deleteColor', {color_id: event.id});
            },

            onCancel: () => {
                $.toast.info('حذف لغو شد.');
            }

        });
    });
    $wire.on('colorDeleted', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
</script>
@endscript
