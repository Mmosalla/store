<div>
    @assets
    <link rel="stylesheet" href="{{asset('Panel/Brand/style.css')}}">
    @endassets
    @include('dashboard::components.layouts.loader')


        <!-- ════════════ فرم افزودن برند ════════════ -->
        <section class="panel form-panel">
            <div class="form-head">
                @if($EditIndex)
                    <div>
                        <h3>ویرایش برند </h3>
                        <p>نام برند و تصویر آن را ویرایش کنید</p>
                    </div>
                @else
                    <div class="form-head-ico">
                        <svg class="ico">
                            <use href="#i-plus"/>
                        </svg>
                    </div>
                    <div>
                        <h3>افزودن برند جدید</h3>
                        <p>نام برند و تصویر آن را وارد کنید</p>
                    </div>
                @endif

            </div>

            <form class="brand-form" data-brand-form novalidate>
                <div class="form-grid">

                    <!-- نام برند -->
                    <div class="form-field" data-field>
                        <label for="brandName">نام برند</label>
                        <input
                            wire:model="title"
                            type="text"
                            id="brandName"
                            name="name"
                            class="form-input"
                            placeholder="مثلاً سامسونگ"
                        >
                        @error('title')
                        <span class="field-error has-error">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="form-field" data-field>
                        <label for="brandImage">تصویر برند</label>
                        <div class="uploader" data-uploader>
                            <input
                                wire:model="image"
                                type="file"
                                id="brandImage"
                                name="image"
                                class="uploader-input"
                                accept="image/png,image/jpeg,image/webp,image/"
                            >
                            @if($image)
                                <div class="uploader-preview">
                                    <img class="uploader-preview-img" data-preview-img="" src="{{$image->temporaryUrl()}}" alt="">
                                </div>
                            @else
                                <div class="uploader-drop">
                                <span class="uploader-drop-ico">
                                    <svg class="ico"><use href="#i-upload"/></svg>
                                </span>
                                    <div class="uploader-drop-text">
                                        <strong>برای آپلود کلیک کنید</strong>
                                        <span>یا فایل را اینجا رها کنید — PNG, JPG, WebP</span>
                                    </div>
                                </div>
                            @endif

                        </div>
                        @error('image')
                        <span class="field-error has-error">{{$message}}</span>
                        @enderror
                    </div>

                    <!-- دکمه ذخیره -->
                    <div class="form-field form-field-btn">
                        @if($EditIndex)
                            <label>&nbsp;</label>
                            <button wire:click.prevent="updateBrand" class="btn-gold">
                                ویرایش برند
                            </button>
                        @else
                            <label>&nbsp;</label>
                            <button wire:click.prevent="createBrand" class="btn-gold">
                                <svg class="ico">
                                    <use href="#i-check"/>
                                </svg>
                                ذخیره برند
                            </button>
                        @endif

                    </div>
                </div>
            </form>
        </section>

        <!-- ════════════ لیست برندها ════════════ -->
        <section class="panel">

            <div class="panel-head">
                <div>
                    <h3>لیست برندها</h3>
                    <p>{{$this->brands->count()}} برند در سیستم ثبت شده است.</p>
                </div>
                <div class="toolbar">
                    <div class="search-box">
                        <svg class="ico">
                            <use href="#i-search"/>
                        </svg>
                        <input wire:model="search" @keyup.enter="$wire.searchData" type="text"
                               placeholder="جستجو در برندها...">
                    </div>
                </div>
            </div>

            <!-- ══════════════════════════════════════════════════════
                 نمای برندها (جدول + پیجینیشن)
                 برای حالت Empty این والد را hidden کن
                 و #brandsEmptyState را نمایش بده
                 ══════════════════════════════════════════════════════ -->
            <div data-brands-view>

                <div class="tbl-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th class="center" style="width:70px">ردیف</th>
                            <th>برند</th>
                            <th class="center" style="width:220px">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($this->brands as $index => $brand)
                            <tr>
                                <td class="center"><span class="row-num">{{$this->brands->firstItem() + $index}}</span></td>
                                <td>
                                    <div class="cell-brand">
                                        <div class="brand-avatar">
                                            <!-- نمونه: img واقعی -->
                                            <img src="{{asset('Images/Brands/' . $brand->image)}}" alt="{{$brand->title}}">
                                        </div>
                                        <div class="brand-info">
                                            <strong>{{$brand->title}}</strong>
                                            <small>{{$brand->slug}}</small>
                                        </div>
                                    </div>
                                </td>

                                <td class="center">
                                    <div class="actions">
                                        <button wire:click.prevent="editBrand({{$brand->id}})"  class="act-btn ghost">
                                            <svg class="ico">
                                                <use href="#i-pencil"/>
                                            </svg>
                                            ویرایش
                                        </button>
                                        <button wire:click="$dispatch('delete' , {'id':{{$brand->id}}})" class="act-btn danger"
                                                data-open-modal="deleteBrandModal"
                                                data-brand-name="سامسونگ">
                                            <svg class="ico">
                                                <use href="#i-trash"/>
                                            </svg>
                                            حذف
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <div class="empty-state" id="brandsEmptyState" >
                                <div class="empty-icon">
                                    <svg class="ico">
                                        <use href="#i-inbox"/>
                                    </svg>
                                </div>
                                <h4>هنوز هیچ برندی ثبت نشده است</h4>
                                <p>برای شروع، اولین برند خود را با استفاده از فرم بالا اضافه کنید.</p>
                            </div>
                        @endforelse

                        </tbody>
                    </table>
                </div>
                <div class="pagination-bar">{{$this->brands->links('vendor.livewire.custom_pagination')}}</div>
            </div>
        </section>
</div>
@script
<script>

    $wire.on('categoryUpdated', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
    $wire.on('categoryCreated', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
    $wire.on('categoryNotFound', (event) => {
        $.toast.error(event.message, {
            duration: 8000
        });
    });
    $wire.on('delete', (event) => {
        $.toast.confirm('آیا از حذف این برند اطمینان دارید؟', {

            onConfirm: () => {
                $wire.dispatch('deleteBrand', {brandId: event.id});
            },

            onCancel: () => {
                $.toast.info('حذف لغو شد.');
            }

        });
    });
    $wire.on('brandDeleted', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
</script>
@endscript
