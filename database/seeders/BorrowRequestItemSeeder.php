<?php

namespace Database\Seeders;

use App\Models\BorrowRequestItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BorrowRequestItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BorrowRequestItem::factory(10)->create();
    }
}
