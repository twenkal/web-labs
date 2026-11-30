<?php
$location = "Україна, м. Рівне, вул. Соборна, 10";

function renderAboutSection(): string {
    return '
    <section class="about-block">
        <div class="container">
            <h2>Про нас</h2>
            <p>Ми допомагаємо підібрати сучасні будинки та котеджі. Інформація на цій сторінці формується динамічно за допомогою PHP.</p>
        </div>
    </section>
    ';
}

class House {
    public float $price;
    public string $title;
    public string $address;
    public string $phone;
    public string $image;
    public int $bedrooms;
    public int $bathrooms;

    public function __construct(
        float $price,
        string $title,
        string $address,
        string $phone,
        string $image,
        int $bedrooms,
        int $bathrooms
    ) {
        $this->price = $price;
        $this->title = $title;
        $this->address = $address;
        $this->phone = $phone;
        $this->image = $image;
        $this->bedrooms = $bedrooms;
        $this->bathrooms = $bathrooms;
    }
}

function getDiscountPercent(): int {
    return rand(0, 30);
}

$houses = [
    new House(
        120000,
        "Будинок «Сонячний»",
        "м. Рівне, вул. Київська, 45",
        "+380671234567",
        "https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=800&q=80",
        3,
        2
    ),
    new House(
        185000,
        "Котедж «Лісовий»",
        "с. Колоденка, вул. Зелена, 12",
        "+380509876543",
        "https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80",
        4,
        3
    ),
    new House(
        95000,
        "Таунхаус «Затишок»",
        "м. Рівне, вул. Дубенська, 80",
        "+380635554433",
        "https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=800&q=80",
        2,
        1
    )
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторна робота №6 — PHP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f5f5; color: #222; }
        .container { max-width: 1100px; margin: 0 auto; padding: 20px; }
        header { background: #222; color: #fff; padding: 20px 0; text-align: center; }
        .about-block { background: #fff; border-bottom: 1px solid #ddd; padding: 20px 0; }
        .houses-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }
        .card { background: #fff; border-radius: 8px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .card img { width: 100%; height: 190px; object-fit: cover; border-radius: 6px; }
        .old-price { text-decoration: line-through; color: #777; margin-right: 8px; font-size: 16px; }
        .sale-price { color: red; font-size: 22px; font-weight: bold; }
        .normal-price { font-size: 18px; font-weight: bold; }
        footer { background: #222; color: #fff; margin-top: 40px; padding: 15px 0; }
        .footer-box { display: flex; justify-content: space-between; align-items: center; gap: 15px; }
    </style>
</head>
<body>

<header>
    <div class="container">
        <h1>Каталог будинків</h1>
    </div>
</header>

<?= renderAboutSection(); ?>

<main class="container">
    <h2>Наші будинки</h2>
    <div class="houses-grid">
        <?php foreach ($houses as $house): ?>
            <?php
                $discount = getDiscountPercent();
                $finalPrice = $house->price * (1 - $discount / 100);
            ?>
            <div class="card">
                <img src="<?= htmlspecialchars($house->image); ?>" alt="<?= htmlspecialchars($house->title); ?>">
                <h3><?= htmlspecialchars($house->title); ?></h3>
                <p>Адреса: <?= htmlspecialchars($house->address); ?></p>
                <p>Телефон: <?= htmlspecialchars($house->phone); ?></p>
                <p>Спалень: <?= $house->bedrooms; ?>, Ванн: <?= $house->bathrooms; ?></p>
                <div>
                    <?php if ($discount > 0): ?>
                        <span class="old-price">$<?= number_format($house->price, 0, '.', ' '); ?></span>
                        <span class="sale-price">$<?= number_format($finalPrice, 0, '.', ' '); ?></span>
                        <span>(-<?= $discount; ?>%)</span>
                    <?php else: ?>
                        <span class="normal-price">$<?= number_format($house->price, 0, '.', ' '); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<footer>
    <div class="container footer-box">
        <div><?= htmlspecialchars($location); ?></div>
        <div>&copy; <?= date('Y'); ?></div>
    </div>
</footer>

</body>
</html>