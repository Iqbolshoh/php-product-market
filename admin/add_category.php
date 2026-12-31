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

// Edit mode: ?id=<category id> loads an existing category into the form
$categoryId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = null;

if ($categoryId) {
    $category = $db->select('categories', '*', 'id = ?', [$categoryId])[0] ?? null;

    if (!$category) {
        header("Location: categories.php");
        exit;
    }
}

$name = $category['name'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid CSRF token. Please reload the page and try again.';
    } elseif ($name === '') {
        $error = 'Category name is required.';
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $error = 'Category name must be between 2 and 100 characters.';
    } elseif (!empty($db->select('categories', 'id', 'name = ? AND id <> ?', [$name, $categoryId]))) {
        $error = 'A category with this name already exists.';
    } else {
        if ($category) {
            $db->update('categories', ['name' => $name], 'id = ?', [$category['id']]);
        } else {
            $db->insert('categories', ['name' => $name]);
        }

        header("Location: categories.php?notice=" . ($category ? 'updated' : 'added'));
        exit;
    }
}
?>

<?php include 'components/header.php'; ?>

<div class="max-w-2xl mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-white"><?= $category ? 'Edit Category' : 'Add New Category' ?></h2>
        <p class="text-gray-400 mt-2"><?= $category ? 'Rename this category' : 'Create a category to group your products' ?></p>
    </div>

    <?php if ($error): ?>
        <div class="mb-6 p-4 rounded-xl text-sm text-center bg-red-500/20 text-red-400 border border-red-500/20"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Form Container -->
    <div class="glass-panel rounded-3xl overflow-hidden shadow-2xl border border-gray-700/50 p-8">
        <form id="categoryForm" method="POST">
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Category Name</label>
                <input type="text"
                    id="name"
                    name="name"
                    required
                    maxlength="100"
                    value="<?= htmlspecialchars($name) ?>"
                    class="w-full px-4 py-3 bg-gray-800/50 border border-gray-600/50 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition-all"
                    placeholder="e.g. Electronics">
            </div>

            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="flex items-center space-x-4">
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-500/20">
                    <?= $category ? 'Save Changes' : 'Add Category' ?>
                </button>
                <a href="categories.php"
                    class="px-6 py-3 bg-gray-700/50 hover:bg-gray-600/50 text-gray-300 font-semibold rounded-xl transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'components/footer.php'; ?>
