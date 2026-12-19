<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Customer;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Dados de DEMONSTRAÇÃO para ambiente local. Títulos de domínio público;
 * os ISBNs são gerados aleatoriamente e NÃO correspondem a edições reais.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedBooks();
        $this->seedLoans();
    }

    private function seedUsers(): void
    {
        $adminPassword = env('SEED_ADMIN_PASSWORD') ?: Str::random(16);
        $employeePassword = env('SEED_EMPLOYEE_PASSWORD') ?: Str::random(16);

        $this->createUser('Administrador', 'admin@biblioteca.test', User::ROLE_ADMIN, $adminPassword);
        $this->createUser('Funcionário', 'funcionario@biblioteca.test', User::ROLE_EMPLOYEE, $employeePassword);

        $this->command?->info('Usuários de demonstração criados:');
        $this->command?->line("  admin@biblioteca.test        senha: {$adminPassword}");
        $this->command?->line("  funcionario@biblioteca.test  senha: {$employeePassword}");
    }

    private function createUser(string $name, string $email, string $role, string $password): void
    {
        $user = new User();
        // forceFill porque 'role' não é mass assignable (evita escalonamento de privilégio)
        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => $password, // o cast 'hashed' do model aplica o hash
            'role' => $role,
            'email_verified_at' => now(),
        ])->save();
    }

    private function seedBooks(): void
    {
        $books = [
            ['Dom Casmurro', 'Machado de Assis', 'Romance', 1899, 39.90, 4],
            ['Memórias Póstumas de Brás Cubas', 'Machado de Assis', 'Romance', 1881, 42.50, 3],
            ['O Alienista', 'Machado de Assis', 'Conto', 1882, 24.90, 2],
            ['Iracema', 'José de Alencar', 'Romance', 1865, 29.90, 5],
            ['O Cortiço', 'Aluísio Azevedo', 'Romance', 1890, 34.90, 0], // indisponível
            ['Triste Fim de Policarpo Quaresma', 'Lima Barreto', 'Romance', 1915, 37.00, 2],
            ['Os Sertões', 'Euclides da Cunha', 'Ensaio', 1902, 59.90, 1],
            ['A Moreninha', 'Joaquim Manuel de Macedo', 'Romance', 1844, 27.50, 3],
        ];

        // Capas de demonstração (ilustrações originais) versionadas em public/covers
        // e copiadas para storage na semeadura (storage é ignorado pelo Git)
        $this->copyDemoCovers();
        $covers = [
            'Dom Casmurro' => 'dom-casmurro', 'Memórias Póstumas de Brás Cubas' => 'memorias-postumas',
            'O Alienista' => 'o-alienista', 'Iracema' => 'iracema', 'O Cortiço' => 'o-cortico',
            'Triste Fim de Policarpo Quaresma' => 'policarpo-quaresma', 'Os Sertões' => 'os-sertoes',
            'A Moreninha' => 'a-moreninha',
        ];

        foreach ($books as [$title, $author, $genre, $year, $price, $copies]) {
            Book::create([
                'cover_path' => isset($covers[$title]) ? "covers/{$covers[$title]}.png" : null,
                'title' => $title,
                'author' => $author,
                'isbn' => fake()->unique()->isbn13(),
                'genre' => $genre,
                'publication_year' => $year,
                'price' => $price,
                'copies' => $copies,
            ]);
        }
    }


    private function copyDemoCovers(): void
    {
        $source = public_path('covers');
        $target = storage_path('app/public/covers');
        if (!File::isDirectory($source)) {
            return;
        }
        File::ensureDirectoryExists($target);
        foreach (File::files($source) as $file) {
            File::copy($file->getPathname(), $target.'/'.$file->getFilename());
        }
    }

    /** Clientes e empréstimos FICTÍCIOS (e-mails em example.com) para demonstração. */
    private function seedLoans(): void
    {
        $customers = [
            ['Ana Souza', 'ana.souza@example.com', '(11) 91234-5678'],
            ['Bruno Lima', 'bruno.lima@example.com', '(21) 99876-5432'],
            ['Carla Mendes', 'carla.mendes@example.com', '(31) 98765-4321'],
        ];
        foreach ($customers as [$name, $email, $phone]) {
            Customer::create(compact('name', 'email', 'phone'));
        }

        // [índice do livro, índice do cliente, dias desde a retirada, dias de prazo, devolvido?]
        $loans = [[0, 0, 5, 14, false], [3, 1, 30, 14, false], [6, 2, 20, 14, true]];
        $books = Book::orderBy('id')->get();
        $people = Customer::orderBy('id')->get();

        foreach ($loans as [$b, $c, $ago, $days, $returned]) {
            $loanedAt = today()->subDays($ago);
            Loan::create([
                'book_id' => $books[$b]->id,
                'customer_id' => $people[$c]->id,
                'loaned_at' => $loanedAt,
                'due_at' => $loanedAt->copy()->addDays($days),
                'returned_at' => $returned ? $loanedAt->copy()->addDays(10) : null,
            ]);
            if (! $returned) {
                $books[$b]->decrement('copies');
            }
        }
    }
}
