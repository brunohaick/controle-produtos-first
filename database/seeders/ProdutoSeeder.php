<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produto;

class ProdutoSeeder extends Seeder
{
    public function run(): void
    {
        $produtos = [
            [
                'nome' => 'Smartphone Samsung Galaxy S23',
                'descricao' => 'Smartphone Android com tela de 6.1 polegadas, 128GB de armazenamento e câmera de 50MP.',
                'preco' => 2999.99,
                'quantidade_estoque' => 15,
            ],
            [
                'nome' => 'Notebook Dell Inspiron 15',
                'descricao' => 'Notebook com processador Intel i5, 8GB RAM, 256GB SSD e tela de 15.6 polegadas.',
                'preco' => 2499.00,
                'quantidade_estoque' => 8,
            ],
            [
                'nome' => 'Fone de Ouvido Bluetooth Sony WH-1000XM4',
                'descricao' => 'Fone de ouvido sem fio com cancelamento de ruído ativo e bateria de 30 horas.',
                'preco' => 1299.90,
                'quantidade_estoque' => 25,
            ],
            [
                'nome' => 'Smartwatch Apple Watch Series 8',
                'descricao' => 'Relógio inteligente com GPS, monitoramento de saúde e resistência à água.',
                'preco' => 3299.00,
                'quantidade_estoque' => 12,
            ],
            [
                'nome' => 'Tablet iPad Air 5ª Geração',
                'descricao' => 'Tablet com tela de 10.9 polegadas, chip M1 e suporte para Apple Pencil.',
                'preco' => 3999.00,
                'quantidade_estoque' => 6,
            ],
            [
                'nome' => 'Câmera Canon EOS R6 Mark II',
                'descricao' => 'Câmera mirrorless full-frame com sensor de 24.2MP e gravação em 4K.',
                'preco' => 12999.00,
                'quantidade_estoque' => 3,
            ],
            [
                'nome' => 'Monitor LG UltraWide 34WN80C',
                'descricao' => 'Monitor ultrawide de 34 polegadas com resolução 3440x1440 e USB-C.',
                'preco' => 1899.00,
                'quantidade_estoque' => 10,
            ],
            [
                'nome' => 'Teclado Mecânico Logitech MX Keys',
                'descricao' => 'Teclado sem fio com retroiluminação e teclas de baixo perfil.',
                'preco' => 399.90,
                'quantidade_estoque' => 20,
            ],
            [
                'nome' => 'Mouse Logitech MX Master 3S',
                'descricao' => 'Mouse sem fio ergonômico com sensor de 8000 DPI e bateria de 70 dias.',
                'preco' => 299.90,
                'quantidade_estoque' => 18,
            ],
            [
                'nome' => 'SSD Samsung 980 PRO 1TB',
                'descricao' => 'SSD NVMe PCIe 4.0 com velocidade de leitura de até 7000 MB/s.',
                'preco' => 599.90,
                'quantidade_estoque' => 30,
            ],
        ];

        foreach ($produtos as $produto) {
            Produto::create($produto);
        }
    }
}