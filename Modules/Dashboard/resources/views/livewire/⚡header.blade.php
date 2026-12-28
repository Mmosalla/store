<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <header class="topbar">
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="باز و بسته کردن منو">
            <svg class="ico"><use href="#i-menu"/></svg>
        </button>


        <div class="topbar-actions">
            <a href="#" class="visit-btn" title="مشاهده وب‌سایت">
                <svg class="ico"><use href="#i-world"/></svg>
                <span>مشاهده وب‌سایت</span>
            </a>

            <div class="has-dropdown" data-dropdown>
                <button class="icon-btn" type="button" aria-label="پیام‌ها">
                    <svg class="ico"><use href="#i-comment"/></svg>
                    <span class="count">۳</span>
                </button>
                <div class="dropdown">
                    <div class="dropdown-head">
                        <strong>پیام‌ها</strong>
                        <span>۳ جدید</span>
                    </div>
                    <a href="#" class="dd-item">
                        <div class="dd-avatar">س</div>
                        <div class="dd-body">
                            <strong>سارا محمدی</strong>
                            <p>سلام، در مورد سفارش جدید یه سوال داشتم…</p>
                        </div>
                        <time class="dd-time">۲ دقیقه</time>
                    </a>
                    <a href="#" class="dd-item">
                        <div class="dd-avatar">ر</div>
                        <div class="dd-body">
                            <strong>رضا کریمی</strong>
                            <p>فایل‌های پروژه رو براتون ارسال کردم.</p>
                        </div>
                        <time class="dd-time">۱۸ دقیقه</time>
                    </a>
                    <a href="#" class="dd-item">
                        <div class="dd-avatar">ن</div>
                        <div class="dd-body">
                            <strong>نیلوفر احمدی</strong>
                            <p>ممنون از پیگیری‌تون، همه‌چیز عالیه.</p>
                        </div>
                        <time class="dd-time">۱ ساعت</time>
                    </a>
                    <a href="#" class="dd-footer">مشاهده همه پیام‌ها</a>
                </div>
            </div>

            <div class="has-dropdown" data-dropdown>
                <button class="icon-btn" type="button" aria-label="اعلان‌ها">
                    <svg class="ico"><use href="#i-bell"/></svg>
                    <span class="dot"></span>
                </button>
                <div class="dropdown">
                    <div class="dropdown-head">
                        <strong>اعلان‌ها</strong>
                        <span>امروز</span>
                    </div>
                    <a href="#" class="dd-item">
                        <div class="dd-avatar"><svg class="ico"><use href="#i-user"/></svg></div>
                        <div class="dd-body">
                            <strong>کاربر جدید ثبت‌نام کرد</strong>
                            <p>علی رضایی به نقش «ویرایشگر» اضافه شد.</p>
                        </div>
                        <time class="dd-time">۰۹:۱۲</time>
                    </a>
                    <a href="#" class="dd-item">
                        <div class="dd-avatar"><svg class="ico"><use href="#i-card"/></svg></div>
                        <div class="dd-body">
                            <strong>پرداخت موفق</strong>
                            <p>تراکنش شماره ۱۴۰۲۲ با موفقیت انجام شد.</p>
                        </div>
                        <time class="dd-time">۰۸:۴۰</time>
                    </a>
                    <a href="#" class="dd-item">
                        <div class="dd-avatar"><svg class="ico"><use href="#i-shield"/></svg></div>
                        <div class="dd-body">
                            <strong>ورود از دستگاه جدید</strong>
                            <p>آخرین ورود از مرورگر Chrome — تهران.</p>
                        </div>
                        <time class="dd-time">دیروز</time>
                    </a>
                    <a href="#" class="dd-footer">مشاهده همه اعلان‌ها</a>
                </div>
            </div>

            <div class="has-dropdown" data-dropdown>
                <button class="profile-btn" type="button" aria-label="حساب کاربری">
                    <span class="profile-avatar">م</span>
                    <span class="profile-name">
                        مهدی رضایی
                        <small>مدیر ارشد</small>
                    </span>
                    <svg class="ico"><use href="#i-angle-down"/></svg>
                </button>
                <div class="dropdown profile-dropdown">
                    <a href="#" class="dd-item">
                        <svg class="ico"><use href="#i-user"/></svg><span>پروفایل من</span>
                    </a>
                    <a href="#" class="dd-item">
                        <svg class="ico"><use href="#i-settings"/></svg><span>تنظیمات حساب</span>
                    </a>
                    <a href="#" class="dd-item">
                        <svg class="ico"><use href="#i-world"/></svg><span>مشاهده وب‌سایت</span>
                    </a>
                    <a href="login.html" class="dd-item danger">
                        <svg class="ico"><use href="#i-power"/></svg><span>خروج</span>
                    </a>
                </div>
            </div>
        </div>
    </header>
</div>
