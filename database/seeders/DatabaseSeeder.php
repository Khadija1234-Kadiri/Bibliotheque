<?php
 
namespace Database\Seeders;
 
use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;
 
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Comptes de test (à changer avant toute mise en ligne)
        User::create([
            'name'       => 'Admin',
            'first_name' => 'Bibliothèque',
            'email'      => 'admin@bibliotheque.test',
            'password'   => 'admin1234',     // haché automatiquement par le modèle
            'role'       => 'admin',
        ]);
 
        User::create([
            'name'       => 'Alaoui',
            'first_name' => 'Sara',
            'email'      => 'sara@bibliotheque.test',
            'password'   => 'visiteur1234',
            'role'       => 'visiteur',
        ]);
 
        $livres = [
            ['Le Petit Prince', 'Antoine de Saint-Exupéry', 'Un pilote échoué dans le désert rencontre un petit garçon venu d\'une autre planète.', 'Roman', true],
            ['L\'Étranger', 'Albert Camus', 'Meursault, employé à Alger, est jugé moins pour son crime que pour son indifférence.', 'Roman', true],
            ['Les Misérables', 'Victor Hugo', 'Le destin de Jean Valjean, ancien forçat, dans la France du XIXe siècle.', 'Classique', true],
            ['Germinal', 'Émile Zola', 'La vie et la révolte des mineurs dans le nord de la France.', 'Classique', false],
            ['Le Passé simple', 'Driss Chraïbi', 'Un jeune Marocain se révolte contre l\'autorité de son père et de la tradition.', 'Roman', true],
            ['La Boîte à merveilles', 'Ahmed Sefrioui', 'L\'enfance d\'un garçon dans la médina de Fès.', 'Roman', true],
            ['Clean Code', 'Robert C. Martin', 'Les bonnes pratiques pour écrire du code lisible et maintenable.', 'Informatique', true],
            ['Introduction à l\'algorithmique', 'Thomas H. Cormen', 'Un ouvrage de référence sur les algorithmes et les structures de données.', 'Informatique', false],
        ];
 
        foreach ($livres as [$titre, $auteur, $description, $categorie, $disponible]) {
            Book::create(compact('titre', 'auteur', 'description', 'categorie', 'disponible'));
        }
    }
}
 