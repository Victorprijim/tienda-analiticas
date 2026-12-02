<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Informática' => [
                ['Portátil Ultraligero 14"', 749.90, 'Portátil de 14 pulgadas con 16 GB de RAM, SSD de 512 GB y batería para todo el día.'],
                ['Ratón Inalámbrico Ergonómico', 24.95, 'Ratón ergonómico con conexión Bluetooth y receptor USB, autonomía de seis meses.'],
                ['Teclado Mecánico Compacto', 59.90, 'Teclado mecánico en formato 75 % con interruptores silenciosos y retroiluminación.'],
                ['Monitor 27" Full HD', 189.00, 'Monitor IPS de 27 pulgadas con 75 Hz y entradas HDMI y DisplayPort.'],
                ['Disco SSD Externo 1 TB', 94.50, 'Unidad SSD portátil con USB-C y velocidades de hasta 1.000 MB/s.'],
            ],
            'Hogar' => [
                ['Lámpara de Mesa LED', 32.50, 'Lámpara de escritorio con tres temperaturas de luz y regulación táctil.'],
                ['Cafetera de Cápsulas', 79.00, 'Cafetera compacta con presión de 19 bares y depósito extraíble de 0,6 litros.'],
                ['Juego de Sartenes Antiadherentes', 45.90, 'Set de tres sartenes con base de inducción y mangos de silicona.'],
                ['Aspirador Escoba Sin Cables', 129.00, 'Aspirador ligero con 40 minutos de autonomía y filtro lavable.'],
                ['Set de Toallas de Algodón', 29.95, 'Pack de cuatro toallas de algodón 100 % de gran absorción.'],
            ],
            'Deportes' => [
                ['Zapatillas de Running', 84.90, 'Zapatillas ligeras con amortiguación reactiva para entrenamientos diarios.'],
                ['Esterilla de Yoga Antideslizante', 19.99, 'Esterilla de 6 mm de grosor con superficie antideslizante y correa de transporte.'],
                ['Mancuernas Ajustables 20 kg', 109.00, 'Par de mancuernas con discos intercambiables y cierre de seguridad.'],
                ['Balón de Fútbol Profesional', 27.50, 'Balón talla 5 con costuras térmicas y gran resistencia al agua.'],
                ['Botella Térmica de Acero 750 ml', 18.90, 'Botella de acero inoxidable que mantiene el frío 24 horas y el calor 12 horas.'],
            ],
            'Libros' => [
                ['Cien Años de Soledad', 15.95, 'La novela cumbre de Gabriel García Márquez en edición de bolsillo.'],
                ['El Quijote Ilustrado', 29.90, 'Edición ilustrada de la obra de Miguel de Cervantes con notas del editor.'],
                ['Manual de Programación en PHP', 34.50, 'Guía práctica para aprender PHP moderno desde cero con ejemplos reales.'],
                ['La Sombra del Viento', 12.95, 'El clásico de Carlos Ruiz Zafón ambientado en la Barcelona de posguerra.'],
                ['Atlas Ilustrado de España', 39.00, 'Atlas con mapas físicos y políticos, e información de cada provincia.'],
            ],
        ];

        foreach ($catalog as $categoryName => $products) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            foreach ($products as [$name, $price, $description]) {
                Product::updateOrCreate(
                    ['name' => $name],
                    ['category_id' => $category->id, 'price' => $price, 'description' => $description, 'stock' => random_int(15, 80), 'active' => true],
                );
            }
        }

        $moda = Category::where('name', 'Moda')->firstOrFail();

        foreach ([
            ['Chaqueta Impermeable', 69.90, 'Chaqueta ligera e impermeable con capucha plegable y bolsillos con cremallera.'],
            ['Camiseta de Algodón Orgánico', 16.50, 'Camiseta básica de corte regular en algodón orgánico certificado.'],
            ['Vaqueros Slim Fit', 49.95, 'Pantalón vaquero de corte ajustado con elastano para mayor comodidad.'],
            ['Gorra Deportiva Transpirable', 14.00, 'Gorra ajustable con tejido técnico de secado rápido.'],
            ['Mochila Urbana 25 L', 39.90, 'Mochila con compartimento acolchado para portátil y tejido resistente al agua.'],
        ] as [$name, $price, $description]) {
            Product::updateOrCreate(
                ['name' => $name],
                ['category_id' => $moda->id, 'price' => $price, 'description' => $description, 'stock' => random_int(15, 80), 'active' => true],
            );
        }
    }
}
