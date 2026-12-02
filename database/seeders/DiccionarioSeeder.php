<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiccionarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        // Limpiar entradas viejas para evitar duplicados y datos invertidos.
        DB::table('diccionario')->delete();

        $entries = [
            [
                'tseltal' => 'Jol',
                'espanol' => 'Mi cabeza',
            ],
            [
                'tseltal' => "Jni'",
                'espanol' => 'Mi nariz',
            ],
            [
                'tseltal' => 'Stsotsil jol',
                'espanol' => 'Mi cabello',
            ],
            [
                'tseltal' => 'Kawa',
                'espanol' => 'Mi barbilla',
            ],
            [
                'tseltal' => "Stsotsil yak' ol sit",
                'espanol' => 'Mis cejas',
            ],
            [
                'tseltal' => "Sbak' sit",
                'espanol' => 'Mis iris',
            ],
            [
                'tseltal' => 'Stsotsil sit',
                'espanol' => 'Mis pestañas',
            ],
            [
                'tseltal' => "Yik'al sit",
                'espanol' => 'Mis pupilas',
            ],
            [
                'tseltal' => 'Kisim',
                'espanol' => 'Mis bigotes',
            ],
            [
                'tseltal' => "Spach'emal k'ab",
                'espanol' => 'La palma de mi mano',
            ],
            [
                'tseltal' => 'Spach’emal kok',
                'espanol' => 'La palma de mi pie',
            ],
            [
                'tseltal' => 'Sbakel kej',
                'espanol' => 'Mis dientes',
            ],
            [
                'tseltal' => 'Jchoj',
                'espanol' => 'Mis mejillas',
            ],
            [
                'tseltal' => 'Jchinam',
                'espanol' => 'Mi cerebro',
            ],
            [
                'tseltal' => "Sme' jk' ab",
                'espanol' => 'Pulgar de mi mano',
            ],
            [
                'tseltal' => 'Tiba',
                'espanol' => 'Mi frente',
            ],
            [
                'tseltal' => 'Jsit',
                'espanol' => 'Mis ojos',
            ],
            [
                'tseltal' => "Stsa' kok",
                'espanol' => 'Mi chamorro',
            ],
            [
                'tseltal' => "Jch'aj",
                'espanol' => 'Mi vesícula',
            ],
            [
                'tseltal' => "Sejk' ub",
                'espanol' => 'Mi hígado',
            ],
            [
                'tseltal' => 'Jbakel',
                'espanol' => 'Mi hueso',
            ],
            [
                'tseltal' => 'Jputs',
                'espanol' => 'Mis pulmones',
            ],
            [
                'tseltal' => 'Jchij',
                'espanol' => 'Mis vasos sanguíneos',
            ],
            [
                'tseltal' => "Jch' ich'",
                'espanol' => 'Mi sangre',
            ],
            [
                'tseltal' => 'Nit eil',
                'espanol' => 'Odontología',
            ],
            [
                'tseltal' => "Snajil mach'a ay bit' il ay y sole mach'a yich' ejchen",
                'espanol' => 'Ginecología cirugía general',
            ],
            [
                'tseltal' => 'snahul ta banka wich ilel',
                'espanol' => 'Consultorio de valoración',
            ],
            [
                'tseltal' => 'pak’ otanil',
                'espanol' => 'Departamento de salud mental',
            ],
            [
                'tseltal' => 'yatel yu un contayu slekil ateel',
                'espanol' => 'Coordinación de trabajo social departamento de calidad',
            ],
            [
                'tseltal' => 'tsobojibal poxtanej',
                'espanol' => 'Central de enfermeras',
            ],
            [
                'tseltal' => 'Lo kel ta anel',
                'espanol' => 'Ruta de evacuación',
            ],
            [
                'tseltal' => 'stup’ el cak',
                'espanol' => 'Extintor',
            ],
            [
                'tseltal' => 'snaul pox',
                'espanol' => 'Farmacia',
            ],
            [
                'tseltal' => 'Snaj Tsobejibal',
                'espanol' => 'Recepción',
            ],
            [
                'tseltal' => "Sna’ul ilel",
                'espanol' => 'Consultorio',
            ],
            [
                'tseltal' => "Taquin Co'tan",
                'espanol' => 'Tengo sed',
            ],
            [
                'tseltal' => "Ch'ay ta co'tan",
                'espanol' => 'Se me olvido',
            ],
            [
                'tseltal' => "C'ux jol",
                'espanol' => 'Dolor de cabeza',
            ],
            [
                'tseltal' => "Och ta co'tan",
                'espanol' => 'comprendí',
            ],
            [
                'tseltal' => 'Ya xbehenotic',
                'espanol' => 'caminamos',
            ],
            [
                'tseltal' => 'Ay bal awix',
                'espanol' => '¿Tienes hermana?',
            ],
            [
                'tseltal' => "A'bon",
                'espanol' => 'Dame',
            ],
            [
                'tseltal' => 'Ay bal alecol',
                'espanol' => '¿Tienes Novio/a?',
            ],
            [
                'tseltal' => 'Ya bal camulan',
                'espanol' => '¿Te gusta?',
            ],
            [
                'tseltal' => "Ma' jc'anix",
                'espanol' => 'Ya no quiero',
            ],
            [
                'tseltal' => "C'uhlejal",
                'espanol' => 'Riqueza',
            ],
            [
                'tseltal' => "C' ab",
                'espanol' => 'Manos',
            ],
            [
                'tseltal' => 'Mahcub',
                'espanol' => 'Cejas',
            ],
            [
                'tseltal' => 'Chiquin',
                'espanol' => 'Orejas',
            ],
            [
                'tseltal' => "Ni'",
                'espanol' => 'Nariz',
            ],
            [
                'tseltal' => 'Choh',
                'espanol' => 'Cachetes',
            ],
            [
                'tseltal' => 'Pat',
                'espanol' => 'Espalda',
            ],
            [
                'tseltal' => 'Sit',
                'espanol' => 'Ojos',
            ],
            [
                'tseltal' => 'Tsotsel sitil',
                'espanol' => 'Pestañas',
            ],
            [
                'tseltal' => "Ac'",
                'espanol' => 'Lengua',
            ],
            [
                'tseltal' => "Ye'tal ch'uhtul",
                'espanol' => 'Vientre',
            ],
            [
                'tseltal' => "Ehch'ac o ehc'ach",
                'espanol' => 'Uñas',
            ],
            [
                'tseltal' => "Yal c'abal",
                'espanol' => 'Dedos de la mano',
            ],
            [
                'tseltal' => 'Yal ocal',
                'espanol' => 'Dedos del pie',
            ],
            [
                'tseltal' => "Ch'uhtul",
                'espanol' => 'Estómago',
            ],
        ];

        foreach ($entries as $entry) {
            DB::table('diccionario')->updateOrInsert(
                ['tseltal' => $entry['tseltal']],
                [
                    'espanol' => $entry['espanol'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
