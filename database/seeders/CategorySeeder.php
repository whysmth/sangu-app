<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Kategori PEMASUKAN (type = income)
      $incomeCategories = [
    ['name' => 'Gaji', 'type' => 'income', 'icon' => 'fas fa-money-bill-wave', 'is_default' => true],
    ['name' => 'Bonus', 'type' => 'income', 'icon' => 'fas fa-gift', 'is_default' => true],
    ['name' => 'Freelance', 'type' => 'income', 'icon' => 'fas fa-laptop-code', 'is_default' => true],
    ['name' => 'Investasi', 'type' => 'income', 'icon' => 'fas fa-chart-line', 'is_default' => true],
    ['name' => 'Hadiah', 'type' => 'income', 'icon' => 'fas fa-trophy', 'is_default' => true],
];

$expenseCategories = [
    ['name' => 'Makan & Minum', 'type' => 'expense', 'icon' => 'fas fa-utensils', 'is_default' => true],
    ['name' => 'Transportasi (Bensin/Parkir/Tol)', 'type' => 'expense', 'icon' => 'fas fa-car', 'is_default' => true],
    ['name' => 'Belanja Bulanan', 'type' => 'expense', 'icon' => 'fas fa-shopping-cart', 'is_default' => true],
    ['name' => 'Hiburan', 'type' => 'expense', 'icon' => 'fas fa-film', 'is_default' => true],
    ['name' => 'Kesehatan', 'type' => 'expense', 'icon' => 'fas fa-heartbeat', 'is_default' => true],
    ['name' => 'Pendidikan', 'type' => 'expense', 'icon' => 'fas fa-graduation-cap', 'is_default' => true],
    ['name' => 'Tagihan (Listrik/Air/Internet)', 'type' => 'expense', 'icon' => 'fas fa-file-invoice-dollar', 'is_default' => true],
    ['name' => 'Cicilan/Hutang', 'type' => 'expense', 'icon' => 'fas fa-hand-holding-usd', 'is_default' => true],
    ['name' => 'Donasi/Sedekah', 'type' => 'expense', 'icon' => 'fas fa-hands-helping', 'is_default' => true],
    ['name' => 'Lainnya', 'type' => 'expense', 'icon' => 'fas fa-ellipsis-h', 'is_default' => true],
];

        foreach ($incomeCategories as $cat) {
            Category::create($cat);
        }

        foreach ($expenseCategories as $cat) {
            Category::create($cat);
        }

        $this->command->info('Kategori standar berhasil ditambahkan!');
    }
}