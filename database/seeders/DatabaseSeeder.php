<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Challenge;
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
        // Seed a regular user
        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'role' => 'user',
            'total_points' => 0,
        ]);

        // Seed an admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'total_points' => 0,
        ]);

        // Seed Categories
        $cat1 = Category::create([
            'name' => 'Web Exploitation',
            'description' => 'Exploração de falhas em aplicações web (SQLi, XSS, CSRF, etc.)',
        ]);

        $cat2 = Category::create([
            'name' => 'Reverse Engineering',
            'description' => 'Análise de código compilado e binários para entender seu funcionamento',
        ]);

        $cat3 = Category::create([
            'name' => 'Forensics',
            'description' => 'Análise de arquivos, memória e logs para encontrar pistas escondidas',
        ]);

        $cat4 = Category::create([
            'name' => 'Network',
            'description' => 'Análise de tráfego de rede e protocolos de comunicação',
        ]);

        $cat5 = Category::create([
            'name' => 'Cryptography',
            'description' => 'Criptografia e descriptografia de dados e mensagens',
        ]);

        $cat6 = Category::create([
            'name' => 'Linux Privilege Escalation',
            'description' => 'Exploração de falhas em ambientes Linux para obter privilégios elevados',
        ]);

        // Seed Challenges
        Challenge::create([
            'title' => 'SQL Injection Basics',
            'description' => 'Encontra o bypass de login vulnerável a SQL Injection.',
            'category_id' => $cat1->id,
            'difficulty' => 'easy',
            'points' => 100,
            'flag' => 'CTF{sqli_is_very_fun}',
        ]);

        Challenge::create([
            'title' => 'Command Injection Advanced',
            'description' => 'Executa comandos arbitrários no servidor contornando o filtro de caracteres.',
            'category_id' => $cat1->id,
            'difficulty' => 'medium',
            'points' => 200,
            'flag' => 'CTF{rce_via_cmd_injection}',
        ]);

        Challenge::create([
            'title' => 'XSS Stored Attack',
            'description' => 'Armazena um script malicioso para roubar os cookies do administrador.',
            'category_id' => $cat1->id,
            'difficulty' => 'hard',
            'points' => 350,
            'flag' => 'CTF{stored_xss_cookie_stealer}',
        ]);

        Challenge::create([
            'title' => 'Easy Assembly',
            'description' => 'Analisa o fluxo de controlo de um binário simples em C.',
            'category_id' => $cat2->id,
            'difficulty' => 'easy',
            'points' => 100,
            'flag' => 'CTF{asm_basic_flow}',
        ]);

        Challenge::create([
            'title' => 'Crakme V1',
            'description' => 'Descobre a chave correta que valida o binário compilado.',
            'category_id' => $cat2->id,
            'difficulty' => 'medium',
            'points' => 250,
            'flag' => 'CTF{reverse_crackme_done}',
        ]);

        Challenge::create([
            'title' => 'Metadata Secret',
            'description' => 'Encontra a informação escondida nos metadados de uma imagem PNG.',
            'category_id' => $cat3->id,
            'difficulty' => 'easy',
            'points' => 50,
            'flag' => 'CTF{exif_metadata_hidden}',
        ]);

        Challenge::create([
            'title' => 'Wireshark Pacotes',
            'description' => 'Analisa o ficheiro PCAP e localiza a palavra-passe enviada por HTTP simples.',
            'category_id' => $cat4->id,
            'difficulty' => 'medium',
            'points' => 150,
            'flag' => 'CTF{pcap_sniffing_http}',
        ]);

        Challenge::create([
            'title' => 'Cifra de César Clássica',
            'description' => 'Descriptografa a cifra: "Wkh iodj lv fxwh".',
            'category_id' => $cat5->id,
            'difficulty' => 'easy',
            'points' => 50,
            'flag' => 'CTF{the_flag_is_cute}',
        ]);
    }
}
