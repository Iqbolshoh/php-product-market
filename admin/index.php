<?php
session_start();

// Redirect to login if the user is not authenticated
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login/");
    exit;
}

if (!isset($_SESSION['user']['role']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../");
    exit;
}

include '../db.php';
$db = new Database();
$db->generate_csrf_token();

// Store totals for the dashboard cards
$stats = [
    ['label' => 'Products', 'value' => $db->count('products'), 'link' => 'products.php'],
    ['label' => 'Categories', 'value' => $db->count('categories'), 'link' => 'categories.php'],
    ['label' => 'Customers', 'value' => $db->count('users', "role = 'user'"), 'link' => null],
    ['label' => 'Items in carts', 'value' => (int)$db->execute('SELECT COALESCE(SUM(quantity), 0) AS total FROM carts')->fetch()['total'], 'link' => null],
];

$latestProducts = $db->execute('
    SELECT p.id, p.name, p.price, p.discount_price, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    ORDER BY p.id DESC
    LIMIT 5
')->fetchAll();
?>

<?php include 'components/header.php'; ?>

<div class="max-w-6xl mx-auto">
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-white">Dashboard</h2>
        <p class="text-gray-400 mt-2">A quick look at your store</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <?php foreach ($stats as $stat): ?>
            <div class="glass-panel rounded-2xl p-6 border border-gray-700/50">
                <p class="text-sm text-gray-400 mb-2"><?= htmlspecialchars($stat['label']) ?></p>
                <p class="text-4xl font-extrabold text-white"><?= (int)$stat['value'] ?></p>
                <?php if ($stat['link']): ?>
                    <a href="<?= $stat['link'] ?>" class="inline-block mt-3 text-sm text-blue-400 hover:text-blue-300">Manage &rarr;</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Latest Products -->
    <div class="glass-panel rounded-3xl overflow-hidden shadow-2xl border border-gray-700/50">
        <div class="flex justify-between items-center px-8 py-5 border-b border-gray-700/50">
            <h3 class="text-lg font-bold text-white">Latest products</h3>
            <a href="add_product.php" class="text-sm font-semibold text-blue-400 hover:text-blue-300">+ Add Product</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <tbody class="divide-y divide-gray-700/50">
                    <?php foreach ($latestProducts as $product): ?>
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-8 py-4 font-semibold text-white"><?= htmlspecialchars($product['name']) ?></td>
                            <td class="px-8 py-4 text-gray-400"><?= htmlspecialchars($product['category_name'] ?? 'No category') ?></td>
                            <td class="px-8 py-4 text-blue-400 font-bold text-right">$<?= number_format($product['discount_price'] ?: $product['price'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>