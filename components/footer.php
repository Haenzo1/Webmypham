    <footer class="fk-footer">
        <div class="fk-newsletter">
            <p class="fk-newsletter-label">Sign up for updates:</p>
            <form class="fk-newsletter-form" onsubmit="event.preventDefault(); this.querySelector('input').value=''; alert('Cảm ơn bạn đã đăng ký nhận tin từ Flower Knows Atelier!');">
                <input type="email" placeholder="Nhập email để nhận ưu đãi 15%..." required>
                <button type="submit" aria-label="Đăng ký">&#8594;</button>
            </form>
        </div>

        <div class="fk-footer-grid">
            <div>
                <h4>ABOUT FLOWER KNOWS</h4>
                <ul>
                    <li><a href="index.php?page=collections">Our Fairytale Story</a></li>
                    <li><a href="index.php?page=products&collection=swan-ballet">Swan Ballet Universe</a></li>
                    <li><a href="index.php?page=products&collection=strawberry-rococo">Strawberry Rococo</a></li>
                    <li><a href="index.php?page=products&collection=moonlight-mermaid">Moonlight Mermaid</a></li>
                </ul>
            </div>
            <div>
                <h4>CUSTOMER CARE</h4>
                <ul>
                    <li><a href="index.php?page=cart">Shopping Bag &amp; Shipping</a></li>
                    <li><a href="index.php?page=gift_sets">All-In Gift Sets</a></li>
                    <li><a href="search.php">Product Search</a></li>
                    <li><a href="index.php?page=products">Shop All Cosmetics</a></li>
                </ul>
            </div>
            <div>
                <h4>ACCOUNT &amp; RBAC</h4>
                <ul>
                    <li><a href="login.php">Sign In / Register</a></li>
                    <li><a href="profile.php">My Profile</a></li>
                    <li><a href="permissions.php">RBAC Tables</a></li>
                    <li><a href="admin/index.php">Admin Portal</a></li>
                </ul>
            </div>
            <div>
                <h4>FOLLOW US</h4>
                <p class="fk-footer-note">Live Your Fairytales · Mỹ phẩm nghệ thuật chạm nổi cổ điển.</p>
                <div class="fk-social-row">
                    <a href="index.php?page=collections" aria-label="Instagram">IG</a>
                    <a href="index.php?page=collections" aria-label="TikTok">TT</a>
                    <a href="index.php?page=collections" aria-label="YouTube">YT</a>
                    <a href="index.php?page=collections" aria-label="Facebook">FB</a>
                </div>
            </div>
        </div>

        <div class="fk-footer-bottom">
            <span>© 2026, Flower Knows Inspired Store · PHP &amp; MySQL PDO</span>
            <div class="fk-payment-badges">
                <span>VISA</span>
                <span>Mastercard</span>
                <span>MOMO</span>
                <span>ZaloPay</span>
                <span>COD</span>
            </div>
        </div>
    </footer>

    <!-- Persistent Flower Knows-style Floating Tabs -->
    <a href="register.php" class="fk-float-offer">Get 15% Off</a>
    <a href="index.php?page=gift_sets" class="fk-float-reward" title="Ưu đãi & Quà tặng">
        <span>♛</span>
        <small>3</small>
    </a>
</div>

<script>
const fkAnnouncements = [
    'Snow Ballet Collection: Mua Set Quà Tặng Hộp Nhạc — <a href="index.php?page=gift_sets">Shop Now</a>',
    'Best Deals: Giảm đến 45% cho Set Quà Tặng All-In — <a href="index.php?page=products">Shop Now</a>',
    'Miễn phí vận chuyển toàn quốc cho đơn hàng từ 699.000₫ — <a href="index.php?page=cart">Xem Giỏ Hàng</a>'
];
let fkAnnounceIdx = 0;
function fkSlideAnnounce(step) {
    fkAnnounceIdx = (fkAnnounceIdx + step + fkAnnouncements.length) % fkAnnouncements.length;
    const el = document.getElementById('fk-announce-text');
    if (el) el.innerHTML = '<span>' + fkAnnouncements[fkAnnounceIdx] + '</span>';
}
const fkHeroSlides = document.querySelectorAll('.fk-hero-slide');
const fkHeroDots = document.querySelectorAll('.fk-hero-dots button');
let fkHeroIdx = 0;
function fkGoHero(idx) {
    if (!fkHeroSlides.length) return;
    fkHeroSlides[fkHeroIdx].classList.remove('active');
    if (fkHeroDots[fkHeroIdx]) fkHeroDots[fkHeroIdx].classList.remove('active');
    fkHeroIdx = (idx + fkHeroSlides.length) % fkHeroSlides.length;
    fkHeroSlides[fkHeroIdx].classList.add('active');
    if (fkHeroDots[fkHeroIdx]) fkHeroDots[fkHeroIdx].classList.add('active');
}
if (fkHeroSlides.length > 1) {
    setInterval(() => fkGoHero(fkHeroIdx + 1), 5500);
}
function fkToggleDrawer(force) {
    if (typeof force === 'boolean') {
        document.body.classList.toggle('drawer-open', force);
    } else {
        document.body.classList.toggle('drawer-open');
    }
}
</script>
</body>
</html>
