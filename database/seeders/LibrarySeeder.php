<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Book;
use App\Models\Category;
use App\Models\Challenge;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        // Create admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@library.rw',
            'password' => bcrypt('password'),
            'phone' => '+250788000001',
        ]);
        $admin->assignRole('admin');
        NotificationPreference::create(['user_id' => $admin->id]);

        // Create librarian
        $librarian = User::create([
            'name' => 'Librarian User',
            'email' => 'librarian@library.rw',
            'password' => bcrypt('password'),
            'phone' => '+250788000002',
        ]);
        $librarian->assignRole('librarian');
        NotificationPreference::create(['user_id' => $librarian->id]);

        // Create students
        $students = [];
        foreach (range(1, 10) as $i) {
            $student = User::create([
                'name' => "Student {$i}",
                'email' => "student{$i}@school.rw",
                'password' => bcrypt('password'),
                'phone' => "+25078800001{$i}",
                'student_id' => 'STU-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'grade' => 'S'.rand(1, 6),
            ]);
            $student->assignRole('client');
            NotificationPreference::create(['user_id' => $student->id]);
            $students[] = $student;
        }

        // Create parent
        $parent = User::create([
            'name' => 'Parent User',
            'email' => 'parent@school.rw',
            'password' => bcrypt('password'),
            'phone' => '+250788000100',
        ]);
        $parent->assignRole('parent');
        NotificationPreference::create(['user_id' => $parent->id]);

        // Link first student to parent
        if (isset($students[0])) {
            $students[0]->update(['parent_id' => $parent->id]);
        }

        // Create categories
        $categories = [
            ['name' => 'Fiction', 'slug' => 'fiction', 'description' => 'Fictional novels and stories'],
            ['name' => 'Non-Fiction', 'slug' => 'non-fiction', 'description' => 'Informational and factual books'],
            ['name' => 'Science', 'slug' => 'science', 'description' => 'Scientific literature and textbooks'],
            ['name' => 'Mathematics', 'slug' => 'mathematics', 'description' => 'Mathematics textbooks and references'],
            ['name' => 'History', 'slug' => 'history', 'description' => 'Historical books and accounts'],
            ['name' => 'Literature', 'slug' => 'literature', 'description' => 'Classic and modern literature'],
            ['name' => 'Technology', 'slug' => 'technology', 'description' => 'Technology and computer science'],
            ['name' => 'Arts', 'slug' => 'arts', 'description' => 'Art, music, and creative works'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create books
        $books = [
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'isbn' => '9780061120084', 'category_id' => 1, 'quantity' => 5, 'publisher' => 'HarperCollins', 'published_year' => 1960, 'language' => 'English', 'pages' => 281],
            ['title' => '1984', 'author' => 'George Orwell', 'isbn' => '9780451524935', 'category_id' => 1, 'quantity' => 4, 'publisher' => 'Signet Classic', 'published_year' => 1949, 'language' => 'English', 'pages' => 328],
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'isbn' => '9780743273565', 'category_id' => 1, 'quantity' => 3, 'publisher' => 'Scribner', 'published_year' => 1925, 'language' => 'English', 'pages' => 180],
            ['title' => 'A Brief History of Time', 'author' => 'Stephen Hawking', 'isbn' => '9780553380163', 'category_id' => 3, 'quantity' => 2, 'publisher' => 'Bantam', 'published_year' => 1988, 'language' => 'English', 'pages' => 212],
            ['title' => 'The Origin of Species', 'author' => 'Charles Darwin', 'isbn' => '9780451529060', 'category_id' => 3, 'quantity' => 2, 'publisher' => 'Signet', 'published_year' => 1859, 'language' => 'English', 'pages' => 477],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'isbn' => '9780132350884', 'category_id' => 7, 'quantity' => 3, 'publisher' => 'Prentice Hall', 'published_year' => 2008, 'language' => 'English', 'pages' => 464],
            ['title' => 'The Art of Computer Programming', 'author' => 'Donald Knuth', 'isbn' => '9780201896831', 'category_id' => 7, 'quantity' => 1, 'publisher' => 'Addison-Wesley', 'published_year' => 1968, 'language' => 'English', 'pages' => 672],
            ['title' => 'Sapiens: A Brief History of Humankind', 'author' => 'Yuval Noah Harari', 'isbn' => '9780062316110', 'category_id' => 5, 'quantity' => 4, 'publisher' => 'Harper', 'published_year' => 2015, 'language' => 'English', 'pages' => 443],
            ['title' => 'Things Fall Apart', 'author' => 'Chinua Achebe', 'isbn' => '9780385474542', 'category_id' => 6, 'quantity' => 3, 'publisher' => 'Anchor', 'published_year' => 1958, 'language' => 'English', 'pages' => 209],
            ['title' => 'Half of a Yellow Sun', 'author' => 'Chimamanda Ngozi Adichie', 'isbn' => '9780307455925', 'category_id' => 1, 'quantity' => 3, 'publisher' => 'Anchor', 'published_year' => 2006, 'language' => 'English', 'pages' => 448],
            ['title' => 'Introduction to Algorithms', 'author' => 'Thomas H. Cormen', 'isbn' => '9780262033848', 'category_id' => 7, 'quantity' => 2, 'publisher' => 'MIT Press', 'published_year' => 2009, 'language' => 'English', 'pages' => 1312],
            ['title' => 'The Rwandan Civil War', 'author' => 'James K. Gasana', 'isbn' => '9789997754231', 'category_id' => 5, 'quantity' => 2, 'publisher' => 'East African Publishers', 'published_year' => 2002, 'language' => 'English', 'pages' => 312],
            ['title' => 'Calculus: Early Transcendentals', 'author' => 'James Stewart', 'isbn' => '9781285741550', 'category_id' => 4, 'quantity' => 3, 'publisher' => 'Cengage Learning', 'published_year' => 2015, 'language' => 'English', 'pages' => 1368],
            ['title' => 'The Catcher in the Rye', 'author' => 'J.D. Salinger', 'isbn' => '9780316769488', 'category_id' => 1, 'quantity' => 4, 'publisher' => 'Little, Brown', 'published_year' => 1951, 'language' => 'English', 'pages' => 277],
            ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'isbn' => '9780141439518', 'category_id' => 6, 'quantity' => 3, 'publisher' => 'Penguin Classics', 'published_year' => 1813, 'language' => 'English', 'pages' => 432],
        ];

        foreach ($books as $bookData) {
            $bookData['available_quantity'] = $bookData['quantity'];
            $bookData['location'] = 'Shelf '.chr(rand(65, 90)).'-'.rand(1, 50);
            Book::create($bookData);
        }

        // Create badges
        $badges = [
            ['name' => 'First Book', 'slug' => 'first-book', 'description' => 'Borrow your first book', 'icon' => '📚', 'criteria_type' => 'borrows_count', 'criteria_value' => 1, 'points' => 10, 'tier' => 'bronze'],
            ['name' => 'Bookworm', 'slug' => 'bookworm', 'description' => 'Borrow 10 books', 'icon' => '🐛', 'criteria_type' => 'borrows_count', 'criteria_value' => 10, 'points' => 50, 'tier' => 'silver'],
            ['name' => 'Bibliophile', 'slug' => 'bibliophile', 'description' => 'Borrow 25 books', 'icon' => '📖', 'criteria_type' => 'borrows_count', 'criteria_value' => 25, 'points' => 100, 'tier' => 'gold'],
            ['name' => 'Book Master', 'slug' => 'book-master', 'description' => 'Borrow 50 books', 'icon' => '👑', 'criteria_type' => 'borrows_count', 'criteria_value' => 50, 'points' => 200, 'tier' => 'platinum'],
            ['name' => 'Early Bird', 'slug' => 'early-bird', 'description' => 'Return 5 books on time', 'icon' => '🐦', 'criteria_type' => 'on_time_returns', 'criteria_value' => 5, 'points' => 30, 'tier' => 'bronze'],
            ['name' => 'Punctual Reader', 'slug' => 'punctual-reader', 'description' => 'Return 15 books on time', 'icon' => '⏰', 'criteria_type' => 'on_time_returns', 'criteria_value' => 15, 'points' => 75, 'tier' => 'silver'],
            ['name' => 'Critic', 'slug' => 'critic', 'description' => 'Write 5 book reviews', 'icon' => '✍️', 'criteria_type' => 'reviews_count', 'criteria_value' => 5, 'points' => 40, 'tier' => 'bronze'],
            ['name' => 'Master Reviewer', 'slug' => 'master-reviewer', 'description' => 'Write 20 book reviews', 'icon' => '⭐', 'criteria_type' => 'reviews_count', 'criteria_value' => 20, 'points' => 100, 'tier' => 'silver'],
            ['name' => 'Wishful Thinker', 'slug' => 'wishful-thinker', 'description' => 'Add 10 books to wishlist', 'icon' => '🌟', 'criteria_type' => 'wishlist_count', 'criteria_value' => 10, 'points' => 25, 'tier' => 'bronze'],
            ['name' => 'Genre Explorer', 'slug' => 'genre-explorer', 'description' => 'Borrow books from 5 different categories', 'icon' => '🌍', 'criteria_type' => 'categories_count', 'criteria_value' => 5, 'points' => 60, 'tier' => 'silver'],
            ['name' => 'Book Club Member', 'slug' => 'book-club-member', 'description' => 'Join a book club', 'icon' => '🤝', 'criteria_type' => 'club_joined', 'criteria_value' => 1, 'points' => 20, 'tier' => 'bronze'],
            ['name' => 'Social Reader', 'slug' => 'social-reader', 'description' => 'Get 10 recommendations', 'icon' => '📢', 'criteria_type' => 'recommendations_received', 'criteria_value' => 10, 'points' => 50, 'tier' => 'silver'],
            ['name' => 'Fine-Free', 'slug' => 'fine-free', 'description' => 'Go 3 months without a fine', 'icon' => '💎', 'criteria_type' => 'days_no_fine', 'criteria_value' => 90, 'points' => 100, 'tier' => 'gold'],
            ['name' => 'Challenge Champion', 'slug' => 'challenge-champion', 'description' => 'Complete 3 reading challenges', 'icon' => '🏆', 'criteria_type' => 'challenges_completed', 'criteria_value' => 3, 'points' => 150, 'tier' => 'gold'],
            ['name' => 'Night Owl', 'slug' => 'night-owl', 'description' => 'Borrow a book after 8 PM', 'icon' => '🦉', 'criteria_type' => 'night_borrow', 'criteria_value' => 1, 'points' => 15, 'tier' => 'bronze'],
            ['name' => 'Diverse Reader', 'slug' => 'diverse-reader', 'description' => 'Read books in 3 different languages', 'icon' => '🌐', 'criteria_type' => 'languages_count', 'criteria_value' => 3, 'points' => 80, 'tier' => 'silver'],
            ['name' => 'Page Turner', 'slug' => 'page-turner', 'description' => 'Read a book with 500+ pages', 'icon' => '📕', 'criteria_type' => 'long_book_read', 'criteria_value' => 1, 'points' => 30, 'tier' => 'bronze'],
            ['name' => 'Knowledge Seeker', 'slug' => 'knowledge-seeker', 'description' => 'Borrow 5 non-fiction books', 'icon' => '🔍', 'criteria_type' => 'non_fiction_count', 'criteria_value' => 5, 'points' => 45, 'tier' => 'silver'],
            ['name' => 'Library Legend', 'slug' => 'library-legend', 'description' => 'Reach 100 total borrows', 'icon' => '🏅', 'criteria_type' => 'borrows_count', 'criteria_value' => 100, 'points' => 500, 'tier' => 'platinum'],
            ['name' => 'Green Reader', 'slug' => 'green-reader', 'description' => 'Contribute to 50 tree plantings through reading', 'icon' => '🌳', 'criteria_type' => 'trees_planted', 'criteria_value' => 50, 'points' => 200, 'tier' => 'platinum'],
        ];

        foreach ($badges as $badge) {
            Badge::create($badge);
        }

        // Create challenges
        $challenges = [
            ['name' => 'Summer Reading Challenge', 'slug' => 'summer-reading-2026', 'description' => 'Read 10 books during summer break', 'icon' => '☀️', 'start_date' => '2026-06-01', 'end_date' => '2026-08-31', 'criteria_type' => 'borrows_count', 'criteria_value' => 10, 'reward_type' => 'badge', 'reward_value' => 5, 'points' => 100],
            ['name' => 'Science Explorer', 'slug' => 'science-explorer', 'description' => 'Read 5 science books this term', 'icon' => '🔬', 'start_date' => '2026-01-15', 'end_date' => '2026-06-15', 'criteria_type' => 'category_borrows', 'criteria_value' => 5, 'reward_type' => 'badge', 'reward_value' => 3, 'points' => 75],
            ['name' => 'Poetry Month', 'slug' => 'poetry-month', 'description' => 'Read 3 poetry collections in April', 'icon' => '📝', 'start_date' => '2026-04-01', 'end_date' => '2026-04-30', 'criteria_type' => 'genre_borrows', 'criteria_value' => 3, 'reward_type' => 'badge', 'reward_value' => 2, 'points' => 50],
            ['name' => 'African Authors', 'slug' => 'african-authors', 'description' => 'Read 5 books by African authors', 'icon' => '🌍', 'start_date' => '2026-05-01', 'end_date' => '2026-07-31', 'criteria_type' => 'author_region', 'criteria_value' => 5, 'reward_type' => 'badge', 'reward_value' => 4, 'points' => 80],
            ['name' => 'Book Review Marathon', 'slug' => 'review-marathon', 'description' => 'Write 10 book reviews this month', 'icon' => '✏️', 'start_date' => '2026-03-01', 'end_date' => '2026-03-31', 'criteria_type' => 'reviews_count', 'criteria_value' => 10, 'reward_type' => 'badge', 'reward_value' => 1, 'points' => 60],
        ];

        foreach ($challenges as $challenge) {
            Challenge::create($challenge);
        }
    }
}
