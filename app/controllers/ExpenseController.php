<?php
namespace MVC\Controllers;

use MVC\Models\Expense;
use MVC\Models\Category;

class ExpenseController
{
    public function index(): void
    {
        // sécurité
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];

        // 🔹 ADD expense (form POST depuis la page expenses)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title       = $_POST['title'] ?? '';
            $amount      = (float) ($_POST['amount'] ?? 0);
            $date        = $_POST['date'] ?? date('Y-m-d');
            $categoryId  = (int) ($_POST['category_id'] ?? 0);

            if ($title !== '' && $amount >= 0) {
                Expense::create($userId, $title, $amount, $date, $categoryId);
            }

            // redirection pour éviter re-post sur F5
            header('Location: index.php?page=expenses');
            exit;
        }

        // 🔥 DELETE depuis la page "expenses" : ?page=expenses&delete=ID
        if (isset($_GET['delete'])) {
            $expenseId = (int) $_GET['delete'];
            Expense::delete($userId, $expenseId);

            header('Location: index.php?page=expenses');
            exit;
        }

        // 📋 LISTE des dépenses (pour la vue expenses.php)
        $expenses = Expense::allByUser($userId);

        // 🔹 Fetch categories from DB
        $categories = Category::all();

        require __DIR__ . '/../views/expenses.php';
    }
}
