<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\GranthaBook::query()->updateOrCreate(
            ['book_title' => 'Title 1'],
            [
                'book_title' => 'Title 1',
                'author_name' => 'Author 1',
                'shelf_code' => 'Shelf 1',
                'borrowed_on' => '2026-12-02',
                'borrower' => 'Borrower 1',
                'returned' => true,
                'subject' => 'Notes for subject on record 1.'
            ]
        );
        \App\Models\GranthaBook::query()->updateOrCreate(
            ['book_title' => 'Title 2'],
            [
                'book_title' => 'Title 2',
                'author_name' => 'Author 2',
                'shelf_code' => 'Shelf 2',
                'borrowed_on' => '2026-12-03',
                'borrower' => 'Borrower 2',
                'returned' => false,
                'subject' => 'Notes for subject on record 2.'
            ]
        );
        \App\Models\GranthaBook::query()->updateOrCreate(
            ['book_title' => 'Title 3'],
            [
                'book_title' => 'Title 3',
                'author_name' => 'Author 3',
                'shelf_code' => 'Shelf 3',
                'borrowed_on' => '2026-12-04',
                'borrower' => 'Borrower 3',
                'returned' => true,
                'subject' => 'Notes for subject on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Granthashala Temple',
                'reach' => 'desk1@hindu-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Granthashala Temple',
                'reach' => 'desk2@hindu-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Granthashala Temple',
                'reach' => 'desk3@hindu-book-library.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
