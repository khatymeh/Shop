<?php

require_once 'config/functions.php';

include 'includes/header.php';
?>

<main>
    <section style="background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-white) 100%); padding: 80px 0;">
        <div class="container">
            <div style="max-width: 700px; margin: 0 auto; text-align: center;">
                <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 20px;">درباره ما</h1>
                <p style="color: var(--color-text-light); font-size: 1.1rem; line-height: 1.8;">
                    ما با عشق به طبیعت و سلامتی، بهترین دمنوش‌های گیاهی را از دل کوه‌های ایران برای شما فراهم می‌کنیم
                </p>
            </div>
        </div>
    </section>
    
    <section class="section">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                <div>
                    <img src="https://placehold.co/500x400/f5f1eb/4a7c59?text=داستان+ما" alt="داستان ما" 
                         style="border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);">
                </div>
                <div>
                    <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 20px;">داستان ما</h2>
                    <p style="color: var(--color-text-light); line-height: 2; margin-bottom: 20px;">
                        فروشگاه دمنوش گیاهی از سال ۱۳۹۵ با هدف ارائه بهترین و طبیعی‌ترین دمنوش‌های گیاهی به هم‌وطنان عزیز تأسیس شد. ما معتقدیم که طبیعت بهترین درمانگر است و تلاش می‌کنیم این هدیه طبیعت را به شکل خالص‌ترین حالت به دست شما برسانیم.
                    </p>
                    <p style="color: var(--color-text-light); line-height: 2;">
                        تمام محصولات ما از گیاهان دارویی ارگانیک و طبیعی مناطق مختلف ایران تهیه می‌شوند. ما با کشاورزان محلی همکاری می‌کنیم تا بهترین کیفیت را به شما ارائه دهیم.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section" style="background: var(--color-secondary);">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">ارزش‌های ما</h2>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
                <div style="background: var(--color-white); padding: 40px 30px; border-radius: var(--radius-md); text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 30px;">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 15px;">۱۰۰٪ طبیعی</h3>
                    <p style="color: var(--color-text-light); line-height: 1.8;">
                        تمام محصولات ما بدون هیچ افزودنی شیمیایی و کاملاً طبیعی هستند
                    </p>
                </div>
                
                <div style="background: var(--color-white); padding: 40px 30px; border-radius: var(--radius-md); text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 30px;">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 15px;">سلامت محور</h3>
                    <p style="color: var(--color-text-light); line-height: 1.8;">
                        هدف اصلی ما ارتقای سلامت و آرامش شما از طریق محصولات طبیعی است
                    </p>
                </div>
                
                <div style="background: var(--color-white); padding: 40px 30px; border-radius: var(--radius-md); text-align: center;">
                    <div style="width: 80px; height: 80px; background: var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; color: white; font-size: 30px;">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 15px;">حمایت از کشاورزان</h3>
                    <p style="color: var(--color-text-light); line-height: 1.8;">
                        با خرید مستقیم از کشاورزان، به اقتصاد محلی کمک می‌کنیم
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; text-align: center;">
                <div>
                    <div style="font-size: 3rem; font-weight: 800; color: var(--color-primary); margin-bottom: 10px;">+۵۰۰۰</div>
                    <div style="color: var(--color-text-light);">مشتری راضی</div>
                </div>
                <div>
                    <div style="font-size: 3rem; font-weight: 800; color: var(--color-primary); margin-bottom: 10px;">+۵۰</div>
                    <div style="color: var(--color-text-light);">محصول متنوع</div>
                </div>
                <div>
                    <div style="font-size: 3rem; font-weight: 800; color: var(--color-primary); margin-bottom: 10px;">۸</div>
                    <div style="color: var(--color-text-light);">سال تجربه</div>
                </div>
                <div>
                    <div style="font-size: 3rem; font-weight: 800; color: var(--color-primary); margin-bottom: 10px;">۳۱</div>
                    <div style="color: var(--color-text-light);">استان تحت پوشش</div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
