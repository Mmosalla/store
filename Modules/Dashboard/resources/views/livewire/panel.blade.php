<div>
    <main class="main">

        <!-- Hero -->
        <section class="panel hero">
            <div class="hero-content">
                <span class="hero-badge"><svg class="ico"><use href="#i-star"/></svg> خلاصه امروز</span>
                <h2>خوش آمدی، <em>مهدی</em> 👋</h2>
                <p>امروز ۲۴ بازدیدکننده جدید داشتی و ۳ سفارش در انتظار بررسی است. همه‌چیز تحت کنترل است.</p>
            </div>
            <div class="hero-actions">
                <a href="#" class="btn-gold"><svg class="ico"><use href="#i-plus"/></svg> افزودن کاربر</a>
                <a href="#" class="btn-ghost"><svg class="ico"><use href="#i-chart"/></svg> گزارش کامل</a>
            </div>
        </section>

        <!-- Stats -->
        <section class="grid grid-stats">

            <article class="panel stat">
                <div class="stat-top">
                    <span class="stat-ico"><svg class="ico"><use href="#i-user"/></svg></span>
                    <span class="stat-label">کاربران فعال</span>
                </div>
                <div class="stat-value">۱٬۲۴۸</div>
                <div class="stat-foot">
                    <span class="delta up"><svg class="ico"><use href="#i-arrow-up"/></svg> ۱۲٫۴٪</span>
                    <svg class="spark" width="86" height="30" viewBox="0 0 86 30" fill="none" aria-hidden="true">
                        <polyline points="0,24 12,20 24,22 36,14 48,17 60,9 72,12 86,4"
                                  stroke="#F5B31E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity=".85"/>
                    </svg>
                </div>
            </article>

            <article class="panel stat">
                <div class="stat-top">
                    <span class="stat-ico"><svg class="ico"><use href="#i-eye"/></svg></span>
                    <span class="stat-label">بازدید امروز</span>
                </div>
                <div class="stat-value">۸٬۴۳۲</div>
                <div class="stat-foot">
                    <span class="delta up"><svg class="ico"><use href="#i-arrow-up"/></svg> ۷٫۸٪</span>
                    <svg class="spark" width="86" height="30" viewBox="0 0 86 30" fill="none" aria-hidden="true">
                        <polyline points="0,18 12,22 24,12 36,16 48,8 60,14 72,7 86,10"
                                  stroke="#D7AE76" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity=".85"/>
                    </svg>
                </div>
            </article>

            <article class="panel stat">
                <div class="stat-top">
                    <span class="stat-ico"><svg class="ico"><use href="#i-card"/></svg></span>
                    <span class="stat-label">درآمد این ماه</span>
                </div>
                <div class="stat-value">۴۸٫۲ <small>میلیون تومان</small></div>
                <div class="stat-foot">
                    <span class="delta up"><svg class="ico"><use href="#i-arrow-up"/></svg> ۱۸٫۱٪</span>
                    <svg class="spark" width="86" height="30" viewBox="0 0 86 30" fill="none" aria-hidden="true">
                        <polyline points="0,26 12,21 24,23 36,15 48,18 60,10 72,13 86,5"
                                  stroke="#F5B31E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity=".85"/>
                    </svg>
                </div>
            </article>

            <article class="panel stat">
                <div class="stat-top">
                    <span class="stat-ico"><svg class="ico"><use href="#i-cart"/></svg></span>
                    <span class="stat-label">سفارشات جدید</span>
                </div>
                <div class="stat-value">۳۲۶</div>
                <div class="stat-foot">
                    <span class="delta down"><svg class="ico"><use href="#i-arrow-down"/></svg> ۳٫۱٪</span>
                    <svg class="spark" width="86" height="30" viewBox="0 0 86 30" fill="none" aria-hidden="true">
                        <polyline points="0,10 12,8 24,14 36,11 48,17 60,15 72,21 86,19"
                                  stroke="#D88A13" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" opacity=".85"/>
                    </svg>
                </div>
            </article>

        </section>

        <!-- Chart + Donut -->
        <section class="grid grid-main">

            <article class="panel">
                <div class="panel-head">
                    <div>
                        <h3>نمودار فروش و بازدید</h3>
                        <p>روند عملکرد در ۷ روز گذشته</p>
                    </div>
                    <div class="seg" id="chartSeg">
                        <button type="button" class="active">هفته</button>
                        <button type="button">ماه</button>
                        <button type="button">سال</button>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="legend" style="margin-bottom:16px">
                        <span><i style="background:linear-gradient(135deg,#F5B31E,#D88A13)"></i> فروش</span>
                        <span><i style="background:#D7AE76"></i> بازدید</span>
                    </div>

                    <div class="chart-wrap">
                        <svg viewBox="0 0 640 240" preserveAspectRatio="none" aria-label="نمودار فروش">
                            <defs>
                                <linearGradient id="areaFill" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#F5B31E" stop-opacity=".26"/>
                                    <stop offset="60%" stop-color="#F5B31E" stop-opacity=".06"/>
                                    <stop offset="100%" stop-color="#F5B31E" stop-opacity="0"/>
                                </linearGradient>
                                <linearGradient id="lineStroke" x1="0" y1="0" x2="1" y2="0">
                                    <stop offset="0%" stop-color="#D88A13"/>
                                    <stop offset="50%" stop-color="#F5B31E"/>
                                    <stop offset="100%" stop-color="#D7AE76"/>
                                </linearGradient>
                            </defs>

                            <g stroke="#292735" stroke-width="1" stroke-dasharray="4 6" opacity=".85">
                                <line x1="0" y1="40" x2="640" y2="40"/>
                                <line x1="0" y1="90" x2="640" y2="90"/>
                                <line x1="0" y1="140" x2="640" y2="140"/>
                                <line x1="0" y1="190" x2="640" y2="190"/>
                            </g>

                            <path d="M0,190 C60,175 90,120 140,130 C190,140 210,175 260,150 C310,125 330,80 380,92 C430,104 450,140 500,110 C545,84 580,70 640,58 L640,240 L0,240 Z"
                                  fill="url(#areaFill)"/>

                            <path class="chart-line-alt"
                                  d="M0,205 C60,200 95,170 140,178 C190,186 215,160 260,168 C310,176 335,140 380,150 C430,160 455,130 500,142 C545,152 585,120 640,126"
                                  fill="none" stroke="#D7AE76" stroke-width="2" stroke-linecap="round"
                                  stroke-dasharray="6 7" opacity=".55"/>

                            <path class="chart-line"
                                  d="M0,190 C60,175 90,120 140,130 C190,140 210,175 260,150 C310,125 330,80 380,92 C430,104 450,140 500,110 C545,84 580,70 640,58"
                                  fill="none" stroke="url(#lineStroke)" stroke-width="3" stroke-linecap="round"/>

                            <circle cx="140" cy="130" r="4" fill="#080914" stroke="#F5B31E" stroke-width="2.5"/>
                            <circle cx="380" cy="92" r="4" fill="#080914" stroke="#F5B31E" stroke-width="2.5"/>
                            <circle cx="640" cy="58" r="5" fill="#F5B31E" opacity=".18"/>
                            <circle cx="640" cy="58" r="3.4" fill="#F5B31E"/>
                        </svg>
                    </div>

                    <div class="chart-x">
                        <span>شنبه</span>
                        <span>یکشنبه</span>
                        <span>دوشنبه</span>
                        <span>سه‌شنبه</span>
                        <span class="active">چهارشنبه</span>
                        <span>پنجشنبه</span>
                        <span>جمعه</span>
                    </div>
                </div>
            </article>

            <article class="panel">
                <div class="panel-head">
                    <div>
                        <h3>ترافیک دستگاه‌ها</h3>
                        <p>سهم هر پلتفرم از بازدیدها</p>
                    </div>
                </div>
                <div class="panel-body donut-box">
                    <div class="donut">
                        <div class="donut-center">
                            <strong>۸٬۴۳۲</strong>
                            <span>بازدید کل</span>
                        </div>
                    </div>
                    <ul class="donut-list">
                        <li><i style="background:#F5B31E"></i> موبایل <b>۴۴٪</b></li>
                        <li><i style="background:#D88A13"></i> دسکتاپ <b>۲۵٪</b></li>
                        <li><i style="background:#D7AE76"></i> تبلت <b>۱۸٪</b></li>
                        <li><i style="background:#3B2F2E"></i> سایر <b>۱۳٪</b></li>
                    </ul>
                </div>
            </article>

        </section>

        <!-- Users + Timeline -->
        <section class="grid grid-main">

            <article class="panel">
                <div class="panel-head">
                    <div>
                        <h3>آخرین کاربران</h3>
                        <p>۵ کاربر تازه‌وارد سیستم</p>
                    </div>
                    <a href="index.html" class="mini-action">همه کاربران <svg class="ico"><use href="#i-angle-left"/></svg></a>
                </div>
                <div class="panel-body" style="padding-top:10px">
                    <div class="tbl-wrap">
                        <table>
                            <thead>
                            <tr>
                                <th>کاربر</th>
                                <th>نقش</th>
                                <th>وضعیت</th>
                                <th>تاریخ</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <div class="cell-user">
                                        <div class="u-avatar">ع ر</div>
                                        <div>
                                            <strong>علی رضایی</strong>
                                            <small>ali@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>مدیر</td>
                                <td><span class="badge active">فعال</span></td>
                                <td>۱۴۰۳/۰۵/۱۲</td>
                                <td><a href="index.html" class="mini-action">ویرایش</a></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="cell-user">
                                        <div class="u-avatar">س م</div>
                                        <div>
                                            <strong>سارا محمدی</strong>
                                            <small>sara@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>ویرایشگر</td>
                                <td><span class="badge active">فعال</span></td>
                                <td>۱۴۰۳/۰۵/۱۸</td>
                                <td><a href="index.html" class="mini-action">ویرایش</a></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="cell-user">
                                        <div class="u-avatar">ر ک</div>
                                        <div>
                                            <strong>رضا کریمی</strong>
                                            <small>reza@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>کاربر</td>
                                <td><span class="badge pending">در انتظار</span></td>
                                <td>۱۴۰۳/۰۶/۰۲</td>
                                <td><a href="index.html" class="mini-action">ویرایش</a></td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="cell-user">
                                        <div class="u-avatar">ن ا</div>
                                        <div>
                                            <strong>نیلوفر احمدی</strong>
                                            <small>niloo@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>کاربر</td>
                                <td><span class="badge active">فعال</span></td>
                                <td>۱۴۰۳/۰۶/۱۰</td>
                                <td><a href="index.html" class="mini-action">ویرایش</a></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </article>

            <article class="panel">
                <div class="panel-head">
                    <div>
                        <h3>فعالیت‌های اخیر</h3>
                        <p>آخرین رویدادهای سیستم</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="timeline">
                        <div class="tl-item hot">
                            <strong>ساخت کاربر جدید</strong>
                            <p>حساب «علی رضایی» با نقش مدیر ساخته شد.</p>
                            <time>۱۲ دقیقه پیش</time>
                        </div>
                        <div class="tl-item hot">
                            <strong>مقاله جدید منتشر شد</strong>
                            <p>«راهنمای طراحی رابط کاربری لوکس» توسط سارا.</p>
                            <time>۴۵ دقیقه پیش</time>
                        </div>
                        <div class="tl-item">
                            <strong>ویرایش تنظیمات سایت</strong>
                            <p>رنگ اصلی قالب و لوگو به‌روزرسانی شد.</p>
                            <time>۲ ساعت پیش</time>
                        </div>
                        <div class="tl-item">
                            <strong>پشتیبان‌گیری خودکار</strong>
                            <p>نسخه پشتیبان دیتابیس با موفقیت ذخیره شد.</p>
                            <time>دیروز — ۰۳:۰۰</time>
                        </div>
                    </div>
                </div>
            </article>

        </section>

        <!-- Quick actions -->
        <section class="quick-grid">
            <a href="#" class="quick">
                <span class="quick-ico"><svg class="ico"><use href="#i-user"/></svg></span>
                <div>
                    <strong>ساخت کاربر</strong>
                    <span>افزودن عضو جدید به سیستم</span>
                </div>
            </a>
            <a href="#" class="quick">
                <span class="quick-ico"><svg class="ico"><use href="#i-badge"/></svg></span>
                <div>
                    <strong>مدیریت نقش‌ها</strong>
                    <span>تعیین سطح دسترسی‌ها</span>
                </div>
            </a>
            <a href="#" class="quick">
                <span class="quick-ico"><svg class="ico"><use href="#i-pencil"/></svg></span>
                <div>
                    <strong>نوشتن مقاله</strong>
                    <span>انتشار محتوای جدید در مجله</span>
                </div>
            </a>
            <a href="#" class="quick">
                <span class="quick-ico"><svg class="ico"><use href="#i-settings"/></svg></span>
                <div>
                    <strong>تنظیمات سایت</strong>
                    <span>پیکربندی کلی و قالب</span>
                </div>
            </a>
        </section>

    </main>
</div>
