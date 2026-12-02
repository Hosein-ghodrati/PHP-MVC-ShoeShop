<?php
require_once("client/views/templates/header.php");
?>

<style>

.sb-page-wrapper {
    direction: rtl;
    text-align: right;
    padding-top: 40px; 
}

.sb-header-box {
    max-width: 1200px;
    margin: 0 auto 30px auto;
    padding: 0 20px;
}

.sb-main-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto 40px auto;
    padding: 0 20px;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #333;
}

.sb-header-box h2 {
    font-size: 2rem;
    color: #111;
    margin-bottom: 10px;
}

.sb-header-box p {
    color: #666;
    line-height: 1.6;
}

.sb-post-list {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.sb-post {
    display: flex;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #eaeaea;
}

.sb-post:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
}

.sb-post-image {
    flex: 0 0 260px;
    overflow: hidden;
    position: relative;
}

.sb-post-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.sb-post:hover .sb-post-image img {
    transform: scale(1.05);
}

.sb-post-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex: 1;
}

.sb-post-tag {
    display: inline-block;
    background: #f0f4ff;
    color: #0056b3;
    font-size: 0.8rem;
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: 600;
    width: max-content;
    margin-bottom: 8px;
}

.sb-post-content h3 a {
    text-decoration: none;
    color: #222;
    font-size: 1.25rem;
    font-weight: 700;
    transition: color 0.2s;
}

.sb-post-content h3 a:hover {
    color: #0056b3;
}

.sb-post-content p {
    font-size: 0.95rem;
    color: #555;
    margin: 10px 0;
}

.sb-post-meta {
    font-size: 0.85rem;
    color: #888;
}

.sb-read-more {
    text-decoration: none;
    color: #0056b3;
    font-weight: 600;
    font-size: 0.9rem;
    margin-top: 10px;
    display: inline-block;
    transition: color 0.2s;
}

.sb-read-more:hover {
    color: #003d82;
}

.sb-empty-search {
    display: none;
    text-align: center;
    padding: 40px;
    background: #f9f9f9;
    border-radius: 8px;
    color: #777;
    font-weight: 500;
}

.sb-sidebar {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.sb-sidebar-box {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    border: 1px solid #eaeaea;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
}

.sb-sidebar-box h4 {
    font-size: 1.1rem;
    margin-bottom: 15px;
    color: #222;
    border-bottom: 2px solid #f0f4ff;
    padding-bottom: 8px;
}

.sb-search {
    display: flex;
    gap: 8px;
}

.sb-search input {
    flex: 1;
    padding: 10px 14px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.9rem;
    outline: none;
    transition: border-color 0.2s;
    direction: rtl;
}

.sb-search input:focus {
    border-color: #0056b3;
}

.sb-search button {
    background: #0056b3;
    color: #fff;
    border: none;
    padding: 0 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1.2rem;
    transition: background 0.2s;
}

.sb-search button:hover {
    background: #003d82;
}

.sb-category-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sb-category-list li {
    border-bottom: 1px solid #f2f2f2;
}

.sb-category-list li:last-child {
    border-bottom: none;
}

.sb-category-list a {
    display: flex;
    justify-content: space-between;
    text-decoration: none;
    color: #555;
    padding: 10px 0;
    font-size: 0.95rem;
    transition: color 0.2s;
}

.sb-category-list a span:last-child {
    background: #f0f4ff;
    color: #0056b3;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
}

.sb-category-list a:hover {
    color: #0056b3;
}

.sb-tip {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    padding: 20px;
    border-radius: 12px;
    border-right: 4px solid #0056b3;
}

.sb-tip h4 {
    margin-bottom: 8px;
    color: #222;
    font-size: 1.05rem;
}

.sb-tip p {
    font-size: 0.9rem;
    color: #555;
    margin: 0;
}

@media (max-width: 768px) {
    .sb-main-grid {
        grid-template-columns: 1fr;
    }
    
    .sb-post {
        flex-direction: column;
    }
    
    .sb-post-image {
        flex: unset;
        height: 200px;
    }
}
</style>

<main class="sb-page-wrapper" style="padding-top: 130px;">
    <div class="sb-header-box">
        <h2>آخرین مطالب</h2>
        <p>نکته‌هایی کاربردی برای اینکه کفش بهتری انتخاب کنی و بهتر از آن نگهداری کنی.</p>
    </div>

    <div class="sb-main-grid">
        <section class="sb-post-list">
            <article class="sb-post" data-search="راهنمای انتخاب کفش روزمره خرید راحتی سایز">
                <a class="sb-post-image" href="/index.php?path=blog" aria-label="راهنمای انتخاب کفش روزمره">
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=85" alt="کفش اسپرت قرمز">
                </a>
                <div class="sb-post-content">
                    <span class="sb-post-tag">راهنمای خرید</span>
                    <h3><a href="/index.php?path=blog">چطور یک کفش روزمره راحت و مناسب انتخاب کنیم؟</a></h3>
                    <p>برای خرید کفش روزمره فقط ظاهر را در نظر نگیر. قالب مناسب، فضای کافی برای انگشتان، زیره منعطف و کیفیت دوخت از نکته‌هایی هستند که ارزش توجه دارند.</p>
                    <div class="sb-post-meta">راهنمای انتخاب کفش</div><br>
                    <a class="sb-read-more" href="/index.php?path=blog">ادامه مطلب</a>
                </div>
            </article>

            <article class="sb-post" data-search="تمیز کردن کفش کتانی سفید نگهداری شستشو">
                <a class="sb-post-image" href="/index.php?path=blog" aria-label="تمیز کردن کفش کتانی">
                    <img src="https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=900&q=85" alt="کفش کتانی">
                </a>
                <div class="sb-post-content">
                    <span class="sb-post-tag">مراقبت از کفش</span>
                    <h3><a href="/index.php?path=blog">چند روش ساده برای تمیز نگه داشتن کفش کتانی</a></h3>
                    <p>تمیز کردن منظم، استفاده از برس نرم و خشک کردن کفش در هوای آزاد می‌تواند ظاهر کفش را بهتر حفظ کند. روش تمیزکاری را همیشه با جنس رویه هماهنگ کن.</p>
                    <div class="sb-post-meta">نکته‌های نگهداری</div><br>
                    <a class="sb-read-more" href="/index.php?path=blog">ادامه مطلب</a>
                </div>
            </article>

            <article class="sb-post" data-search="سایز کفش اندازه پا خرید اینترنتی">
                <a class="sb-post-image" href="/index.php?path=blog" aria-label="انتخاب سایز کفش">
                    <img src="https://images.unsplash.com/photo-1543163521-1bf539c55dd2?auto=format&fit=crop&w=900&q=85" alt="کفش و استایل">
                </a>
                <div class="sb-post-content">
                    <span class="sb-post-tag">راهنمای خرید</span>
                    <h3><a href="/index.php?path=blog">قبل از خرید اینترنتی کفش، چطور سایز درست را پیدا کنیم؟</a></h3>
                    <p>اندازه پا را در پایان روز و در حالت ایستاده بگیر؛ طول هر دو پا ممکن است کمی متفاوت باشد. جدول سایزبندی همان محصول را بررسی کن و فقط به عدد سایز کفش قبلی اکتفا نکن.</p>
                    <div class="sb-post-meta">راهنمای سایزبندی</div><br>
                    <a class="sb-read-more" href="/index.php?path=blog">ادامه مطلب</a>
                </div>
            </article>

            <article class="sb-post" data-search="کفش ورزشی پیاده روی دویدن تفاوت">
                <a class="sb-post-image" href="/index.php?path=blog" aria-label="کفش ورزشی">
                    <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=900&q=85" alt="کفش ورزشی" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=900&q=85';">
                </a>
                <div class="sb-post-content">
                    <span class="sb-post-tag">ورزش و فعالیت</span>
                    <h3><a href="/index.php?path=blog">کفش پیاده‌روی با کفش دویدن چه تفاوتی دارد؟</a></h3>
                    <p>نوع فعالیت، مدت استفاده و سطحی که روی آن راه می‌روی یا می‌دوی، در انتخاب کفش اهمیت دارد. کفشی را انتخاب کن که برای کاربرد اصلی تو طراحی شده باشد.</p>
                    <div class="sb-post-meta">آشنایی با انواع کفش</div><br>
                    <a class="sb-read-more" href="/index.php?path=blog">ادامه مطلب</a>
                </div>
            </article>

            <div class="sb-empty-search">مطلبی با این عبارت پیدا نشد.</div>
        </section>

        <aside class="sb-sidebar">
            <div class="sb-sidebar-box">
                <h4>جستجو در مجله</h4>
                <form class="sb-search" id="sb-search-form">
                    <input type="search" id="sb-search-input" placeholder="مثلاً کفش کتانی..." aria-label="جستجو در مطالب">
                    <button type="submit" aria-label="جستجو">⌕</button>
                </form>
            </div>

            <div class="sb-sidebar-box">
                <h4>دسته‌بندی مطالب</h4>
                <ul class="sb-category-list">
                    <li><a href="#sb-posts"><span>راهنمای خرید</span><span>02</span></a></li>
                    <li><a href="#sb-posts"><span>مراقبت از کفش</span><span>01</span></a></li>
                    <li><a href="#sb-posts"><span>استایل و ترند</span><span>01</span></a></li>
                    <li><a href="#sb-posts"><span>ورزش و فعالیت</span><span>01</span></a></li>
                </ul>
            </div>

            <div class="sb-tip">
                <h4>یک نکته قبل از خرید</h4>
                <p>بهترین کفش، لزوماً گران‌ترین یا پرطرفدارترین مدل نیست؛ کفشی است که با فرم پای تو و نوع استفاده‌ات هماهنگ باشد.</p>
            </div>
        </aside>
    </div>
</main>

<script>
(function () {
    var form = document.getElementById('sb-search-form');
    var input = document.getElementById('sb-search-input');
    if (!form || !input) return;

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        var query = input.value.trim().toLowerCase();
        var posts = document.querySelectorAll('.sb-post');
        var visibleCount = 0;

        posts.forEach(function (post) {
            var content = (post.innerText + ' ' + (post.getAttribute('data-search') || '')).toLowerCase();
            var match = !query || content.indexOf(query) !== -1;
            post.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });

        var emptyMessage = document.querySelector('.sb-empty-search');
        if (emptyMessage) emptyMessage.style.display = visibleCount ? 'none' : 'block';
    });
})();
</script>

<?php
require_once("client/views/templates/footer.php");
?>