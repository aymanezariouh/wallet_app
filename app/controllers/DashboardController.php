<?php
namespace MVC\Controllers;

use MVC\Models\Expense;
use MVC\Models\User;

class DashboardController
{
    public function index(): void
    {
        // Sécurité
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];

        // 🔥 Suppression depuis le dashboard : ?page=dashboard&delete=ID
        if (isset($_GET['delete'])) {
            $expenseId = (int) $_GET['delete'];
            Expense::delete($userId, $expenseId);

            // éviter re-soumission sur F5
            header('Location: index.php?page=dashboard');
            exit;
        }

        // 🧍 Récupérer l'utilisateur (avec budget)
        $user = User::findById($userId);
        $totalBudget = isset($user['budget']) ? (float) $user['budget'] : 0.0;

        // 💸 Total dépensé (toutes les dépenses)
        $totalSpent = Expense::getTotalByUser($userId);

        // 💰 Budget disponible
        $remaining = $totalBudget - $totalSpent;
        if ($remaining < 0) {
            $remaining = 0;
        }

        // 📋 Dernières dépenses pour le tableau du dashboard
        $expenses = Expense::allByUser($userId); // déjà limité à 6 dans ton model

        // variables dispo dans dashboard.php :
        // $totalBudget, $totalSpent, $remaining, $expenses
        require __DIR__ . '/../views/dashboard.php';
    }
}
