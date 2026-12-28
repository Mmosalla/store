<div>
    @include('auth::components.layouts.loader')
    @assets
    <link rel="stylesheet" href="{{asset('Auth/Login/style.css')}}">

    @endassets
    <svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true" focusable="false">
        <symbol id="i-user" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"/>
            <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
        </symbol>
        <symbol id="i-phone" viewBox="0 0 24 24">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
        </symbol>
        <symbol id="i-lock" viewBox="0 0 24 24">
            <rect x="4" y="11" width="16" height="10" rx="2"/>
            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
            <circle cx="12" cy="16" r="1.5"/>
        </symbol>
        <symbol id="i-check" viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12"/>
        </symbol>
        <symbol id="i-angle-left" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
        <symbol id="i-angle-right" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
        <symbol id="i-shield" viewBox="0 0 24 24">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            <polyline points="9 12 11 14 15 10"/>
        </symbol>
        <symbol id="i-zap" viewBox="0 0 24 24">
            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
        </symbol>
        <symbol id="i-star" viewBox="0 0 24 24">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
        </symbol>
        <symbol id="i-sparkle" viewBox="0 0 24 24">
            <path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1"/>
            <circle cx="12" cy="12" r="3"/>
        </symbol>
    </svg>
    <canvas id="liquidCanvas" aria-hidden="true"></canvas>
    <div class="liquid-overlay" aria-hidden="true"></div>
    <main class="auth-page">
        <div class="auth-shell">

            <!-- ════════════ فرم ورود (سمت راست در RTL) ════════════ -->
            <section class="auth-panel form-panel">
                <div class="panel-decor" aria-hidden="true"></div>

                <!-- لوگو -->
                <div class="logo logo-sm" aria-label="M&M">
                    <span class="logo-m">M</span>
                    <span class="logo-amp">&amp;</span>
                    <span class="logo-m">M</span>
                </div>

                <div class="form-view" data-form-view="login">
                    <h1 class="form-title">خوش آمدید</h1>
                    <p class="form-subtitle">برای ورود به پنل، نام کاربری و رمز عبور خود را وارد کنید</p>

                    <form class="auth-form" >

                        <!-- نام کاربری -->
                        <div class="form-field @error('username') has-error @enderror" >
                            <label for="loginUsername">نام کاربری</label>
                            <div class="input-wrap">
                                <svg class="ico"><use href="#i-user"/></svg>
                                <input
                                    wire:model="username"
                                    type="text"
                                    id="loginUsername"
                                    name="username"
                                    class="form-input"
                                    placeholder="نام کاربری خود را وارد کنید"
                                    autocomplete="username"
                                >
                            </div>
                            @error('username')
                            <span class="field-error has-error">{{$message}}</span>
                            @enderror
                        </div>

                        <!-- رمز عبور -->
                        <div class="form-field @error('password') has-error @enderror" >
                            <label for="loginPassword">رمز عبور</label>
                            <div class="input-wrap">
                                <svg class="ico"><use href="#i-lock"/></svg>
                                <input
                                    wire:model="password"
                                    type="password"
                                    id="loginPassword"
                                    name="password"
                                    class="form-input"
                                    placeholder="••••••••"
                                    autocomplete="current-password"
                                >
                            </div>
                            @error('password')
                            <span class="field-error has-error">{{$message}}</span>
                            @enderror
                        </div>

                        <!-- گزینه‌های کمکی -->
                        <div class="auth-options">
                            <label class="remember">
                                <input type="checkbox"  wire:model="remember" name="remember">
                                <span class="remember-box">
                                    <svg class="ico"><use href="#i-check"/></svg>
                                </span>
                                <span>مرا به خاطر بسپار</span>
                            </label>

                            <a href="#" class="forgot-link">رمز عبور را فراموش کردی؟</a>
                        </div>

                        <button wire:click.prevent="login" class="btn-submit">
                            <span>وارد شوید</span>
                            <svg class="ico"><use href="#i-angle-left"/></svg>
                        </button>
                    </form>

                    <div class="auth-footer">
                        حساب کاربری ندارید؟
                        <a href="{{route('register')}}">ثبت‌نام کنید</a>
                    </div>
                </div>

                <!-- شعر (همیشه نمایش داده می‌شود) -->
                <div class="poem">
                    <div class="poem-divider">
                        <span></span>
                        <svg class="ico"><use href="#i-sparkle"/></svg>
                        <span></span>
                    </div>
                    <p class="poem-text">
                        به جهان خرم از آنم که جهان خرم از اوست<br>
                        عاشقم بر همه عالم که همه عالم از اوست
                    </p>
                    <span class="poem-author">— سعدی</span>
                </div>
            </section>

            <!-- ════════════ درباره سایت (سمت چپ در RTL) ════════════ -->
            <aside class="auth-panel about-panel">
                <div class="logo logo-lg" aria-label="M&M">
                    <span class="logo-m">M</span>
                    <span class="logo-amp">&amp;</span>
                    <span class="logo-m">M</span>
                </div>

                <h2 class="about-title">پنل مدیریتی <em>مدرن</em> و امن</h2>

                <p class="about-text">
                    پنل لوکس یک پلتفرم کامل برای مدیریت محتوا، کاربران و فروشگاه شماست.
                    با طراحی مدرن، امنیت پیشرفته و تجربه‌ای بی‌نظیر، مدیریت کسب‌وکار خود را به سطح بالاتری ببرید.
                </p>

                <ul class="about-features">
                    <li class="feature">
                        <span class="feature-ico">
                            <svg class="ico"><use href="#i-shield"/></svg>
                        </span>
                        <div class="feature-body">
                            <strong>امنیت پیشرفته</strong>
                            <p>حفاظت کامل از داده‌ها با استانداردهای روز امنیتی</p>
                        </div>
                    </li>
                    <li class="feature">
                        <span class="feature-ico">
                            <svg class="ico"><use href="#i-zap"/></svg>
                        </span>
                        <div class="feature-body">
                            <strong>عملکرد سریع</strong>
                            <p>سرعت بالا در تمام بخش‌ها بدون افت کیفیت</p>
                        </div>
                    </li>
                    <li class="feature">
                        <span class="feature-ico">
                            <svg class="ico"><use href="#i-star"/></svg>
                        </span>
                        <div class="feature-body">
                            <strong>طراحی لوکس</strong>
                            <p>رابط کاربری زیبا و کاربرپسند با تجربه‌ای متفاوت</p>
                        </div>
                    </li>
                </ul>

                <div class="about-stats">
                    <div class="stat">
                        <strong>۱۰K+</strong>
                        <span>کاربر فعال</span>
                    </div>
                    <div class="stat">
                        <strong>۹۹٪</strong>
                        <span>رضایت کاربران</span>
                    </div>
                    <div class="stat">
                        <strong>۲۴/۷</strong>
                        <span>پشتیبانی</span>
                    </div>
                </div>
            </aside>

        </div>
    </main>
</div>
@script
<script>
    $wire.on('UserNotFound', () => {
        $.toast.error('شماره موبایل یا رمز عبور اشتباه است.', { duration: 8000 });
    })
</script>
@endscript
