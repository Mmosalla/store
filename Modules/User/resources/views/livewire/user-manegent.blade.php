<div>
    @assets
    <link rel="stylesheet" href="{{asset('Panel/User/style.css')}}">
    <link rel="stylesheet" href="{{asset('Public/Loader/style.css')}}">
    <script src="{{asset('Panel/User/script.js')}}"></script>
    @endassets
    @include('dashboard::components.layouts.loader')
    <main class="main">
        <section class="panel">

            <div class="panel-head">
                <div>
                    <h3>لیست کاربران</h3>
                    <p>{{$this->users->count()}} کاربر در سیستم ثبت شده است.</p>
                </div>
                <div class="toolbar">
                    <div class="search-box">
                        <svg class="ico"><use href="#i-search"/></svg>
                        <input wire:model="search" @keyup.enter="$wire.searchData" type="text" placeholder="جستجو در کاربران...">
                    </div>

                </div>
            </div>

            <div data-users-view>

                <div class="tbl-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th class="center" style="width:70px">ردیف</th>
                            <th>نام کاربری</th>
                            <th>تاریخ پیوستن</th>
                            <th>شماره تلفن</th>

                            <th class="center" style="width:300px">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>

                        @forelse($this->users as $index => $user)
                            <tr>
                                <td class="center"><span class="row-num">{{$this->users->firstItem() + $index}}</span></td>
                                <td>
                                    <div class="cell-user">
                                        <div class="u-info">
                                            <strong>{{$user->username}}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="cell-date">
                                        <svg class="ico"><use href="#i-calendar"/></svg>
                                        {{\Hekmatinasser\Verta\Verta::instance($user->created_at)->formatJalaliDate()}}
                                    </span>
                                </td>
                                <td><span class="phone" dir="ltr">{{$user->mobile}}</span></td>

                                <td class="center">
                                    <div class="actions">
                                        <button type="button" class="act-btn"
                                                data-open-modal="ordersModal"
                                                data-user-name="علی رضایی">
                                            <svg class="ico"><use href="#i-shopping-bag"/></svg>
                                            سفارشات
                                        </button>
                                        <button type="button" class="act-btn ghost"
                                                data-open-modal="addressesModal"
                                                data-user-name="علی رضایی">
                                            <svg class="ico"><use href="#i-map-pin"/></svg>
                                            آدرس‌ها
                                        </button>
                                        <button type="button" class="act-btn ghost">
                                            <svg class="ico"><use href="#i-pencil"/></svg>
                                            ویرایش
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <div class="empty-state" id="usersEmptyState" >
                                <div class="empty-icon">
                                    <svg class="ico"><use href="#i-inbox"/></svg>
                                </div>
                                <h4>هنوز هیچ کاربری ثبت‌نام نکرده است</h4>
                                <p>در حال حاضر هیچ کاربری در سیستم وجود ندارد. با کلیک روی دکمه زیر اولین کاربر را به سیستم اضافه کنید.</p>

                            </div>
                        @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- ══════════════════════════════════════════════════════
                     پیجینیشن
                     برای داینامیک کردن:
                     - عدد صفحه فعال: کلاس active را روی li بگذار
                     - غیرفعال کردن قبلی/بعدی: کلاس disabled یا aria-disabled="true"
                     - <li>ها را با حلقه لوپ تولید کن
                     ══════════════════════════════════════════════════════ -->
                <div class="pagination-bar">{{$this->users->links('vendor.livewire.custom_pagination')}}</div>

            </div><!-- /data-users-view -->


        </section>

    </main>
</div>
@script
<script>
    // $wire.on('', () => {
    //     $.toast.warning('', { duration: 8000 });
    // })
</script>
@endscript

