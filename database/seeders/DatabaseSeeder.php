<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Extracurricular;
use App\Models\Grade;
use App\Models\LessonMaterial;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = collect(['Fiksi', 'Non-Fiksi', 'Teknologi', 'Sejarah'])->map(function ($name) {
            return Category::create(['name' => $name]);
        });

        // Buku-buku Teknologi
        $booksData = [
            // Teknologi
            ['title' => 'Belajar Laravel 13', 'author' => 'Andi Setiawan', 'publisher' => 'PT Buku Pintar', 'year' => '2025', 'category' => 'Teknologi', 'status' => 'available'],
            ['title' => 'PHP Modern untuk Pemula', 'author' => 'Bambang Riyanto', 'publisher' => 'Elexmedia Komputindo', 'year' => '2024', 'category' => 'Teknologi', 'status' => 'available'],
            ['title' => 'Mastering Vue.js 3', 'author' => 'Citra Dewi', 'publisher' => 'Toko Buku Online', 'year' => '2024', 'category' => 'Teknologi', 'status' => 'borrowed'],
            ['title' => 'Python untuk Data Science', 'author' => 'Dwi Hartono', 'publisher' => 'PT Informatika', 'year' => '2023', 'category' => 'Teknologi', 'status' => 'available'],
            ['title' => 'REST API Design Best Practices', 'author' => 'Eko Wardoyo', 'publisher' => 'Elex Media', 'year' => '2023', 'category' => 'Teknologi', 'status' => 'available'],
            ['title' => 'Clean Code: A Handbook of Agile Software Craftsmanship', 'author' => 'Robert C. Martin', 'publisher' => 'Prentice Hall', 'year' => '2008', 'category' => 'Teknologi', 'status' => 'borrowed'],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt & David Thomas', 'publisher' => 'Addison-Wesley', 'year' => '1999', 'category' => 'Teknologi', 'status' => 'available'],
            ['title' => 'SQL Performance Explained', 'author' => 'Markus Winand', 'publisher' => 'SQL Performance Explained', 'year' => '2021', 'category' => 'Teknologi', 'status' => 'available'],
            
            // Fiksi
            ['title' => 'Laskar Pelangi', 'author' => 'Andrea Hirata', 'publisher' => 'Bentang Pustaka', 'year' => '2005', 'category' => 'Fiksi', 'status' => 'available'],
            ['title' => 'Negeri 5 Menara', 'author' => 'Ahmad Fuadi', 'publisher' => 'Gramedia Pustaka Utama', 'year' => '2009', 'category' => 'Fiksi', 'status' => 'available'],
            ['title' => 'Ayah', 'author' => 'Sindhunata', 'publisher' => 'Penerbit Gramedia', 'year' => '1994', 'category' => 'Fiksi', 'status' => 'borrowed'],
            ['title' => 'Habibie & Ainun', 'author' => 'Habibie', 'publisher' => 'Gramedia Pustaka Utama', 'year' => '2012', 'category' => 'Fiksi', 'status' => 'available'],
            ['title' => 'Sang Pemimpi', 'author' => 'Andrea Hirata', 'publisher' => 'Bentang Pustaka', 'year' => '2006', 'category' => 'Fiksi', 'status' => 'available'],
            ['title' => 'Wiro Sableng 212: Pahala Budi di Tanah Laksemana', 'author' => 'Bastian Tito Sudarso', 'publisher' => 'Gramedia Pustaka Utama', 'year' => '2008', 'category' => 'Fiksi', 'status' => 'borrowed'],
            ['title' => 'Si Anak Badai', 'author' => 'Marga T.', 'publisher' => 'Penerbit Gramedia', 'year' => '2004', 'category' => 'Fiksi', 'status' => 'available'],
            ['title' => 'Senyum Karyamin', 'author' => 'Dwi Agus Suprijanto', 'publisher' => 'Penerbit Grasindo', 'year' => '2000', 'category' => 'Fiksi', 'status' => 'available'],
            ['title' => 'Bumi Manusia', 'author' => 'Pramoedya Ananta Toer', 'publisher' => 'Hasta Mitra', 'year' => '1980', 'category' => 'Fiksi', 'status' => 'borrowed'],
            
            // Non-Fiksi
            ['title' => 'Sapiens: Riwayat Singkat Umat Manusia', 'author' => 'Yuval Noah Harari', 'publisher' => 'Gramedia Pustaka Utama', 'year' => '2014', 'category' => 'Non-Fiksi', 'status' => 'available'],
            ['title' => 'Thinking, Fast and Slow', 'author' => 'Daniel Kahneman', 'publisher' => 'Farrar, Straus and Giroux', 'year' => '2011', 'category' => 'Non-Fiksi', 'status' => 'borrowed'],
            ['title' => 'Mindset: The New Psychology of Success', 'author' => 'Carol S. Dweck', 'publisher' => 'Random House', 'year' => '2006', 'category' => 'Non-Fiksi', 'status' => 'available'],
            ['title' => 'Habit Stacking', 'author' => 'BJ Fogg', 'publisher' => 'Houghton Mifflin Harcourt', 'year' => '2020', 'category' => 'Non-Fiksi', 'status' => 'available'],
            ['title' => 'Start with Why', 'author' => 'Simon Sinek', 'publisher' => 'Portfolio', 'year' => '2009', 'category' => 'Non-Fiksi', 'status' => 'borrowed'],
            ['title' => 'Lean Startup', 'author' => 'Eric Ries', 'publisher' => 'Crown Publishing', 'year' => '2011', 'category' => 'Non-Fiksi', 'status' => 'available'],
            ['title' => 'Emotional Intelligence', 'author' => 'Daniel Goleman', 'publisher' => 'Bantam Books', 'year' => '1995', 'category' => 'Non-Fiksi', 'status' => 'available'],
            ['title' => 'The Power of Now', 'author' => 'Eckhart Tolle', 'publisher' => 'Namaste Publishing', 'year' => '1997', 'category' => 'Non-Fiksi', 'status' => 'borrowed'],
            
            // Sejarah
            ['title' => 'Sejarah Dunia Modern', 'author' => 'Siti Fatimah', 'publisher' => 'Gramedia', 'year' => '2023', 'category' => 'Sejarah', 'status' => 'borrowed'],
            ['title' => 'Indonesia dalam Sejarah Dunia', 'author' => 'Bambang Sugono', 'publisher' => 'Kementerian Pendidikan', 'year' => '2020', 'category' => 'Sejarah', 'status' => 'available'],
            ['title' => 'Sejarah Peradaban Dunia', 'author' => 'Charles Freeman', 'publisher' => 'Oxford University Press', 'year' => '2004', 'category' => 'Sejarah', 'status' => 'available'],
            ['title' => 'Permulaan Era Modern', 'author' => 'Kuntowijoyo', 'publisher' => 'Universitas Indonesia Press', 'year' => '2012', 'category' => 'Sejarah', 'status' => 'borrowed'],
            ['title' => 'Sejarah Indonesia Komprehensif', 'author' => 'Nugroho Notosusanto', 'publisher' => 'Balai Pustaka', 'year' => '1984', 'category' => 'Sejarah', 'status' => 'available'],
            ['title' => 'Revolusi Prancis dan Dampaknya', 'author' => 'Simon Schama', 'publisher' => 'Knopf', 'year' => '1989', 'category' => 'Sejarah', 'status' => 'available'],
            ['title' => 'Perang Dunia II: Kronologi Lengkap', 'author' => 'Richard Overy', 'publisher' => 'Thames and Hudson', 'year' => '2014', 'category' => 'Sejarah', 'status' => 'borrowed'],
            ['title' => 'Kerajaan Majapahit hingga Runtuh', 'author' => 'Slamet Mulyana', 'publisher' => 'PT Ichtiar Baru', 'year' => '1979', 'category' => 'Sejarah', 'status' => 'available'],
        ];

        foreach ($booksData as $data) {
            Book::create([
                'title' => $data['title'],
                'author' => $data['author'],
                'publisher' => $data['publisher'],
                'year' => $data['year'],
                'category_id' => $categories->firstWhere('name', $data['category'])->id,
                'status' => $data['status'],
                'loan_duration' => $data['loan_duration'] ?? 14,
                'fine_per_day' => $data['fine_per_day'] ?? 2000,
            ]);
        }

        $teacher = Teacher::create([
            'name' => 'Budi Santoso',
            'subject_name' => 'Matematika',
            'email' => 'budi.santoso@example.com',
            'phone' => '081234567890',
        ]);

        $english = Teacher::create([
            'name' => 'Ani Hapsari',
            'subject_name' => 'Bahasa Inggris',
            'email' => 'ani.hapsari@example.com',
            'phone' => '081298765432',
        ]);

        $science = Teacher::create([
            'name' => 'Fajar Nugroho',
            'subject_name' => 'IPA',
            'email' => 'fajar.nugroho@example.com',
            'phone' => '081266677788',
        ]);

        $history = Teacher::create([
            'name' => 'Sri Mulyani',
            'subject_name' => 'Sejarah',
            'email' => 'sri.mulyani@example.com',
            'phone' => '081255544433',
        ]);

        $art = Teacher::create([
            'name' => 'Titin Rahayu',
            'subject_name' => 'Seni Budaya',
            'email' => 'titin.rahayu@example.com',
            'phone' => '081233322211',
        ]);

        $subject1 = Subject::create([
            'name' => 'Matematika',
            'teacher_id' => $teacher->id,
            'description' => 'Pelajaran matematika untuk dasar hitung dan aljabar.',
        ]);

        $subject2 = Subject::create([
            'name' => 'Bahasa Inggris',
            'teacher_id' => $english->id,
            'description' => 'Pelajaran bahasa Inggris dasar komunikasi dan grammar.',
        ]);

        $student1 = Student::create([
            'nis' => 'S001',
            'name' => 'Rina Putri',
            'klass' => '10A',
            'email' => 'rina.putri@example.com',
            'phone' => '081377788899',
        ]);

        $student2 = Student::create([
            'nis' => 'S002',
            'name' => 'Dedi Pratama',
            'klass' => '10B',
            'email' => 'dedi.pratama@example.com',
            'phone' => '081322233344',
        ]);

        $student3 = Student::create([
            'nis' => 'S003',
            'name' => 'Maya Sari',
            'klass' => '10C',
            'email' => 'maya.sari@example.com',
            'phone' => '081299988877',
        ]);

        $student4 = Student::create([
            'nis' => 'S004',
            'name' => 'Aditya Saputra',
            'klass' => '10A',
            'email' => 'aditya.saputra@example.com',
            'phone' => '081300011122',
        ]);

        $student5 = Student::create([
            'nis' => 'S005',
            'name' => 'Lina Marlina',
            'klass' => '10D',
            'email' => 'lina.marlina@example.com',
            'phone' => '081344455566',
        ]);

        LessonMaterial::create([
            'subject_id' => $subject1->id,
            'title' => 'Persamaan Linear Satu Variabel',
            'content' => 'Pelajari cara menyelesaikan persamaan linear dan grafik garis lurus.',
            'published_at' => now(),
        ]);

        LessonMaterial::create([
            'subject_id' => $subject2->id,
            'title' => 'Present Simple Tense',
            'content' => 'Pelajari penggunaan present simple untuk menyatakan kebiasaan dan fakta.',
            'published_at' => now(),
        ]);

        $extracurricular = Extracurricular::create([
            'name' => 'Paskibra',
            'coach' => 'Pak Arif',
            'schedule' => 'Senin dan Kamis, 15:00 - 17:00',
        ]);

        Grade::create([
            'student_id' => $student1->id,
            'subject_id' => $subject1->id,
            'type' => 'Ulangan Harian',
            'score' => 88.5,
            'note' => 'Perlu latihan soal tambahan.',
        ]);

        Grade::create([
            'student_id' => $student2->id,
            'subject_id' => $subject2->id,
            'type' => 'Tugas',
            'score' => 92.0,
            'note' => 'Sangat baik.',
        ]);

        $student1->extracurriculars()->attach($extracurricular->id, ['status' => 'active']);

        $this->call(BookEbookSeeder::class);
    }
}
