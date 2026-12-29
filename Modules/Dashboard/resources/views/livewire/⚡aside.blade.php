<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <aside class="sidebar" id="sidebar" aria-label="منوی کناری">
        <div class="brand">
            <div class="brand-logo">L</div>
            <div class="brand-text">
                <strong>پنل مدیریت</strong>
                <span>مدیریت محتوا و کاربران</span>
            </div>
        </div>

        <div class="side-scroll">
            <div class="side-group-title">اصلی</div>
            <ul>
                <li class="side-item">
                    <a href="{{route('admin.dashboard')}}" wire:navigate class="side-link" wire:current="active">
                        <span class="side-ico"><svg class="ico"><use href="#i-grid"/></svg></span>
                        <span class="side-label">داشبورد</span>
                    </a>
                </li>

            </ul>

            <div class="side-group-title">مدیریت</div>
            <ul>
                <li class="side-item" wire:current="open">
                    <button type="button" class="side-link" data-submenu>
                        <span class="side-ico"><svg class="ico"><use href="#i-user"/></svg></span>
                        <span class="side-label">مدیریت کاربران</span>
                        <svg class="ico side-caret">
                            <use href="#i-angle-down"/>
                        </svg>
                    </button>
                    <ul class="side-sub">
                        <li><a href="{{route('admin.users')}}" wire:navigate wire:current="active">لیست کاربران</a></li>
{{--                        <li><a href="#">ساخت کاربر</a></li>--}}
{{--                        <li><a href="#">ویرایش پروفایل</a></li>--}}
                    </ul>
                </li>

                <li class="side-item">
                    <a href="#" class="side-link">
                        <span class="side-ico"><svg class="ico"><use href="#i-badge"/></svg></span>
                        <span class="side-label">مدیریت نقش‌ها</span>
                    </a>
                </li>

                <li class="side-item" wire:current="open">
                    <button type="button" class="side-link" data-submenu>
                        <span class="side-ico"><svg class="ico"><use href="#i-book"/></svg></span>
                        <span class="side-label">مدیریت جانبی محصولات</span>
                        <svg class="ico side-caret">
                            <use href="#i-angle-down"/>
                        </svg>
                    </button>
                    <ul class="side-sub">
                        <li><a href="{{route('admin.category-management')}}" wire:navigate wire:current="active">دسته بندی ها</a></li>
                        <li><a href="{{route('admin.brand')}}" wire:navigate wire:current="active">برند</a></li>
                        <li><a href="{{route('admin.guaranties')}}" wire:navigate wire:current="active">گارانتی</a></li>
                        <li><a href="{{route('admin.colors')}}" wire:navigate wire:current="active">رنگ</a></li>
                    </ul>
                </li>

                <li class="side-item">
                    <a href="#" class="side-link">
                        <span class="side-ico"><svg class="ico"><use href="#i-image"/></svg></span>
                        <span class="side-label">مدیریت رسانه</span>
                    </a>
                </li>

                <li class="side-item">
                    <a href="#" class="side-link">
                        <span class="side-ico"><svg class="ico"><use href="#i-comments"/></svg></span>
                        <span class="side-label">دیدگاه‌ها</span>
                    </a>
                </li>
            </ul>

            <div class="side-group-title">سیستم</div>
            <ul>
                <li class="side-item">
                    <a href="#" class="side-link">
                        <span class="side-ico"><svg class="ico"><use href="#i-settings"/></svg></span>
                        <span class="side-label">تنظیمات سایت</span>
                    </a>
                </li>
                <li class="side-item">
                    <a href="#" class="side-link">
                        <span class="side-ico"><svg class="ico"><use href="#i-shield"/></svg></span>
                        <span class="side-label">امنیت و دسترسی</span>
                    </a>
                </li>
            </ul>

            <div class="side-promo">
                <strong>نسخه حرفه‌ای</strong>
                <p>گزارش‌های پیشرفته، پشتیبان‌گیری خودکار و پشتیبانی اختصاصی.</p>
                <a href="#">
                    <svg class="ico">
                        <use href="#i-crown"/>
                    </svg>
                    ارتقا حساب</a>
            </div>
        </div>

        <div class="side-foot">
            <ul>
                <li class="side-item">
                    <a href="login.html" class="side-link">
                        <span class="side-ico"><svg class="ico"><use href="#i-power"/></svg></span>
                        <span class="side-label">خروج از حساب</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>
</div>
