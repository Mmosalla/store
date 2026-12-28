<div>
    @include('auth::components.layouts.loader')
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
        <symbol id="i-eye" viewBox="0 0 24 24">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
            <circle cx="12" cy="12" r="3"/>
        </symbol>
        <symbol id="i-eye-off" viewBox="0 0 24 24">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
            <line x1="1" y1="1" x2="23" y2="23"/>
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
        <symbol id="i-clock" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"/>
            <polyline points="12 6 12 12 16 14"/>
        </symbol>
        <symbol id="i-refresh" viewBox="0 0 24 24">
            <polyline points="23 4 23 10 17 10"/>
            <polyline points="1 20 1 14 7 14"/>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10"/>
            <path d="M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
        </symbol>
    </svg>
    <canvas id="liquidCanvas" aria-hidden="true"></canvas>
    <div class="liquid-overlay" aria-hidden="true"></div>
    <main class="auth-page">
        <div class="auth-shell">

            <!-- ════════════ فرم ثبت‌نام ════════════ -->
            <section class="auth-panel form-panel">
                <div class="panel-decor" aria-hidden="true"></div>

                <!-- لوگو -->
                <div class="logo logo-sm" aria-label="M&M">
                    <span class="logo-m">M</span>
                    <span class="logo-amp">&amp;</span>
                    <span class="logo-m">M</span>
                </div>

                <!-- ══════════════════════════════════════════════════
                     فرم ۱: اطلاعات ثبت‌نام (پیش‌فرض نمایش)
                     ══════════════════════════════════════════════════ -->
                @if(!$CodeMode)
                    <div class="form-view">
                        <h1 class="form-title">ایجاد حساب کاربری</h1>
                        <p class="form-subtitle">برای شروع ثبت‌نام، اطلاعات خود را وارد کنید</p>

                        <form class="auth-form" >

                            <!-- نام کاربری -->
                            <div class="form-field" >
                                <label for="regUsername">نام کاربری</label>
                                <div class="input-wrap @error('username') has-error @enderror">
                                    <svg class="ico"><use href="#i-user"/></svg>
                                    <input
                                        wire:model="username"
                                        type="text"
                                        id="regUsername"
                                        name="username"
                                        class="form-input"
                                        placeholder="نام کاربری خود را وارد کنید"
                                        autocomplete="username"
                                    >
                                </div>
                                @error('username')
                                <span class="field-error">{{$message}}</span>
                                @enderror
                            </div>

                            <!-- شماره موبایل -->
                            <div class="form-field" >
                                <label for="regPhone">شماره موبایل</label>
                                <div class="input-wrap @error('mobile') has-error @enderror">
                                    <svg class="ico"><use href="#i-phone"/></svg>
                                    <input
                                        wire:model="mobile"
                                        type="tel"
                                        id="regPhone"
                                        name="phone"
                                        class="form-input"
                                        placeholder="09121234567"
                                        autocomplete="tel"
                                        inputmode="numeric"
                                        dir="ltr"
                                    >
                                </div>
                                @error('mobile')
                                <span class="field-error  has-error">{{$message}}</span>
                                @enderror
                            </div>

                            <!-- رمز عبور -->
                            <div class="form-field" >
                                <label for="regPassword">رمز عبور</label>
                                <div class="input-wrap input-wrap--toggle @error('password') has-error @enderror">
                                    <svg class="ico"><use href="#i-lock"/></svg>
                                    <input
                                        wire:model="password"
                                        type="password"
                                        id="regPassword"
                                        name="password"
                                        class="form-input"
                                        placeholder="••••••••"
                                        autocomplete="new-password"
                                    >
                                    <button type="button"
                                            class="password-toggle"
                                            data-password-toggle
                                            aria-label="نمایش رمز عبور"
                                            aria-controls="regPassword">
                                        <svg class="ico ico-eye"><use href="#i-eye"/></svg>
                                        <svg class="ico ico-eye-off"><use href="#i-eye-off"/></svg>
                                    </button>
                                </div>
                                @error('password')
                                <span class="field-error  has-error">{{$message}}</span>
                                @enderror
                            </div>

                            <!-- تکرار رمز عبور -->
                            <div class="form-field" >
                                <label for="regPasswordConfirm">تکرار رمز عبور</label>
                                <div class="input-wrap input-wrap--toggle @error('password_confirmation') has-error @enderror">
                                    <svg class="ico"><use href="#i-lock"/></svg>
                                    <input
                                        wire:model="password_confirmation"
                                        type="password"
                                        id="regPasswordConfirm"
                                        name="password_confirm"
                                        class="form-input"
                                        placeholder="••••••••"
                                        autocomplete="new-password"
                                    >
                                    <button type="button"
                                            class="password-toggle"
                                            data-password-toggle
                                            aria-label="نمایش رمز عبور"
                                            aria-controls="regPasswordConfirm">
                                        <svg class="ico ico-eye"><use href="#i-eye"/></svg>
                                        <svg class="ico ico-eye-off"><use href="#i-eye-off"/></svg>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                <span class="field-error has-error">{{$message}}</span>
                                @enderror
                            </div>

                            <button wire:click.prevent="sendOtp" class="btn-submit">
                                <span>ارسال کد تأیید</span>
                                <svg class="ico"><use href="#i-angle-left"/></svg>
                            </button>
                        </form>

                        <div class="auth-footer">
                            قبلاً ثبت‌نام کرده‌اید؟
                            <a href="{{route('login')}}">وارد شوید</a>
                        </div>
                    </div>
                @endif

                <!-- ══════════════════════════════════════════════════
                     فرم ۲: تأیید OTP (پیش‌فرض مخفی)
                     برای نمایش، hidden را بردار و [data-form-view="register"] را hidden کن
                     ══════════════════════════════════════════════════ -->
                @if($CodeMode)
                    <div class="form-view"  >
                        <h1 class="form-title">تأیید شماره موبایل</h1>
                        <p class="form-subtitle">کد ۶ رقمی ارسال شده را در کادر زیر وارد کنید</p>

                        <form class="otp-form" data-otp-form novalidate>
                            <div class="otp-inputs @error('otp') has-error @enderror @error('all_otp') has-error @enderror">
                                <input wire:model="otp1" type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" aria-label="رقم ۱">
                                <input wire:model="otp2" type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="رقم ۲">
                                <input wire:model="otp3" type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="رقم ۳">
                                <input wire:model="otp4" type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="رقم ۴">
                                <input wire:model="otp5" type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="رقم ۵">
                                <input wire:model="otp6" type="text" class="otp-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" aria-label="رقم ۶">
                            </div>

                            @error('otp')
                            <span wire:ignore class="field-error otp-error has-error">{{$message}}</span>
                            @enderror
                            @error('all_otp')
                            <span wire:ignore class="field-error otp-error has-error">{{$message}}</span>
                            @enderror


                            <p class="resend-row" wire:poll.1s="updateResendTimer">
                                کد را دریافت نکردید؟

                                @if ($resendSeconds > 0)
                                    <span class="timer">
            {{ sprintf('%02d:%02d', intdiv($resendSeconds, 60), $resendSeconds % 60) }}
        </span>
                                @endif

                                <button
                                    type="button"
                                    wire:click="resendOtp"
                                    wire:loading.attr="disabled"
                                    wire:target="resendOtp"
                                    @disabled($resendSeconds > 0)
                                    style="{{ $resendSeconds > 0
            ? 'opacity: 0.4; pointer-events: none;'
            : 'opacity: 1; pointer-events: auto;' }}"
                                >
        <span wire:loading.remove wire:target="resendOtp">
            ارسال مجدد
        </span>

                                    <span wire:loading wire:target="resendOtp">
            در حال ارسال...
        </span>
                                </button>
                            </p>
                            <button wire:click.prevent="creatUser" class="btn-submit">
                                <span>ثبت‌نام</span>
                                <svg class="ico"><use href="#i-check"/></svg>
                            </button>
                        </form>

                        <a wire:click.prevent="editMobile" class="otp-back" data-otp-back>
                            <svg class="ico"><use href="#i-angle-right"/></svg>
                            بازگشت به فرم ثبت‌نام
                        </a>
                    </div>
                @endif

                <!-- شعر (در دسکتاپ و موبایل نمایش داده می‌شود) -->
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

            <!-- ════════════ درباره سایت (فقط دسکتاپ) ════════════ -->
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
        $wire.on('UserAlreadyRegistered', () => {
            $.toast.warning('این کاربر وجود دارد، لطفا وارد شوید', { duration: 8000 });
        })
        $wire.on('OtpCodeSent', () => {
            $.toast.success('کد اعتبار سنجی به شماره شما ارسال شد', { title: 'موفق', duration: 10000 });
        })
        $wire.on('codeExpired', () => {
            $.toast.error('کد معتبر نیست', {  duration: 8000 });
        })
        $wire.on('send_good', () => {
            $.toast.success('درخواست شما با موفقیت ارسال شد', { title: 'موفق', duration: 8000 });
        })
        $wire.on('userNotExists', () => {
            $.toast.error('کاربر وجود ندارد ', { title: 'موفق', duration: 8000 });
        })
    </script>
@endscript
