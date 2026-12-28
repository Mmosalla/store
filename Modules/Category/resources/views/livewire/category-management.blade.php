<div>
    @assets
    <link rel="stylesheet" href="{{ asset('Panel/Category/style.css') }}">
    <script src="{{ asset('Panel/Category/script.js') }}"></script>
    @endassets
    @include('dashboard::components.layouts.loader')
    <!-- ════════════ فرم ثبت دسته‌بندی ════════════ -->
    <section class="panel form-panel">
        <div class="form-head">
            <div class="form-head-ico">
                <svg class="ico">
                    <use href="#i-plus"/>
                </svg>
            </div>
            @if($EditIndex)
                <div>
                    <h3>ویرایش دسته‌بندی</h3>
                    <p>اطلاعات دسته‌بندی را وارد و ویرایش کنید</p>
                </div>
            @else
                <div>
                    <h3>افزودن دسته‌بندی جدید</h3>
                    <p>اطلاعات دسته‌بندی را وارد و ثبت کنید</p>
                </div>
            @endif
        </div>

        <form class="cat-form" data-cat-form>
            <div class="form-grid">
                <div class="form-field">
                    <label for="catName">نام دسته‌بندی</label>
                    <input
                        wire:model="title"
                        type="text"
                        id="catName"
                        class="form-input"
                        placeholder="مثلاً الکترونیک"

                    >
                </div>

                <div class="form-field">
                    <label for="catParent">دسته‌بندی والد</label>
                    <select wire:model="parent_category" id="catParent" class="select2-parent" dir="rtl">
                        <option value="0">دسته بندی اصلی</option>
                        @foreach($categories as $key => $value)
                            <option value="{{$key}}">{{$value}}</option>
                        @endforeach
                    </select>
                </div>
                @if($EditIndex)
                    <div class="form-field form-field-btn">
                        <button wire:click.prevent="updateCategory" class="btn-gold">
                            ویرایش دسته‌بندی
                        </button>
                    </div>
                @else
                    <div class="form-field form-field-btn">
                        <button wire:click.prevent="createCategory" class="btn-gold">
                            <svg class="ico">
                                <use href="#i-plus"/>
                            </svg>
                            ثبت دسته‌بندی
                        </button>
                    </div>
                @endif


            </div>
        </form>
    </section>

    <!-- ════════════ لیست دسته‌بندی‌ها ════════════ -->
    <section class="panel">

        <div class="panel-head">
            <div>
                <h3>لیست دسته‌بندی‌ها</h3>
                <p>{{$this->categories->count()}}دسته‌بندی در سیستم ثبت شده است.</p>
            </div>
            <button type="button" class="btn-ghost">
                <svg class="ico">
                    <use href="#i-tag"/>
                </svg>
                ویژگی‌های دسته‌بندی
            </button>
        </div>

        <!-- ══════════════════════════════════════════════════════
             نمای دسته‌بندی‌ها (جدول + پیجینیشن)
             برای حالت Empty این والد را hidden کن
             و #catsEmptyState را نمایش بده.
             ══════════════════════════════════════════════════════ -->
        <div data-cats-view>

            <div class="tbl-wrap">
                <table>
                    <thead>
                    <tr>
                        <th class="center" style="width:70px">ردیف</th>
                        <th>نام دسته‌بندی</th>
                        <th>دسته‌بندی والد</th>
                        <th>تاریخ ایجاد</th>
                        <th class="center" style="width:300px">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($this->categories as $index => $category)
                        <tr>
                            <td class="center"><span class="row-num">{{$this->categories->firstItem() + $index}}</span>
                            </td>
                            <td>
                                <div class="cell-cat">
                                    <div class="cat-avatar">
                                        <svg class="ico">
                                            <use href="#i-folder"/>
                                        </svg>
                                    </div>
                                    <div class="u-info">
                                        <strong>{{$category->title}}</strong>
                                        <small>{{$category->slug}}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="parent-chip"><svg class="ico"><use href="#i-folder"/></svg> {{$category->parentCategory->title}}</span>
                            </td>
                            <td>
                                    <span class="cell-date">
                                        <svg class="ico"><use href="#i-calendar"/></svg>
                                        {{\Hekmatinasser\Verta\Verta::instance($category->created_at)->formatJalaliDate()}}
                                    </span>
                            </td>
                            <td class="center">
                                <div class="actions">
                                    <button type="button" class="act-btn">
                                        <svg class="ico">
                                            <use href="#i-tag"/>
                                        </svg>
                                        ویژگی‌ها
                                    </button>
                                    <button wire:click.prevent="editCategory({{$category->id}})" class="act-btn ghost">
                                        <svg class="ico">
                                            <use href="#i-pencil"/>
                                        </svg>
                                        ویرایش
                                    </button>
                                    <button wire:click="$dispatch('delete' , {'id':{{$category->id}}})"
                                            class="act-btn danger"
                                            data-open-modal="deleteCatModal"
                                            data-cat-name="الکترونیک">
                                        <svg class="ico">
                                            <use href="#i-trash"/>
                                        </svg>
                                        حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <div class="empty-state" id="catsEmptyState">
                            <div class="empty-icon">
                                <svg class="ico">
                                    <use href="#i-inbox"/>
                                </svg>
                            </div>
                            <h4>هنوز هیچ دسته‌بندی‌ای ثبت نشده است</h4>
                            <p>برای سازمان‌دهی محتوای سایت، اولین دسته‌بندی را با استفاده از فرم بالا ایجاد کنید.</p>
                        </div>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-bar">{{$this->categories->links('vendor.livewire.custom_pagination')}}</div>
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
        $.toast.confirm('آیا از حذف این دسته‌بندی اطمینان دارید؟', {

            onConfirm: () => {
                $wire.dispatch('deleteCategory', {categoryId:event.id});
            },

            onCancel: () => {
                $.toast.info('حذف لغو شد.');
            }

        });
    });
    $wire.on('categoryDeleted', (event) => {
        $.toast.success(event.message, {
            duration: 8000
        });
    });
</script>
@endscript
