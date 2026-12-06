<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160)->unique();
            $table->timestamps();
        });

        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->string('name', 200);
            $table->timestamps();
            $table->unique(['faculty_id', 'name']);
        });

        // Catálogo inicial basado en la oferta académica pública de la UTP.
        $catalog = [
            'Facultad de Ingeniería Civil' => [
                'Licenciatura en Ingeniería en Administración de Proyectos de Construcción',
                'Licenciatura en Ingeniería Ambiental',
                'Licenciatura en Ingeniería Civil',
                'Licenciatura en Ingeniería Geológica',
                'Licenciatura en Ingeniería Geomática',
                'Licenciatura en Ingeniería Marítima Portuaria',
                'Licenciatura en Dibujo Automatizado',
                'Licenciatura en Edificaciones',
                'Licenciatura en Operaciones Marítimas y Portuarias',
                'Licenciatura en Saneamiento y Ambiente',
                'Licenciatura en Topografía',
            ],
            'Facultad de Ingeniería Eléctrica' => [
                'Licenciatura en Ingeniería Eléctrica',
                'Licenciatura en Ingeniería Eléctrica y Electrónica',
                'Licenciatura en Ingeniería Electromecánica',
                'Licenciatura en Ingeniería Electrónica Industrial',
                'Licenciatura en Ingeniería Electrónica y Telecomunicaciones',
                'Técnico en Ingeniería con especialización en Electrónica Biomédica',
                'Técnico en Ingeniería con especialización en Sistemas Eléctricos',
                'Técnico en Ingeniería con especialización en Telecomunicaciones',
                'Técnico en Ingeniería Electromecánica Industrial',
            ],
            'Facultad de Ingeniería Industrial' => [
                'Licenciatura en Ingeniería Industrial',
                'Licenciatura en Ingeniería Logística y Cadena de Suministro',
                'Licenciatura en Ingeniería Mecánica Industrial',
                'Licenciatura en Ingeniería en Seguridad Industrial e Higiene Ocupacional',
                'Licenciatura en Gestión Administrativa',
                'Licenciatura en Gestión de la Producción Industrial',
                'Licenciatura en Logística y Transporte Multimodal',
                'Licenciatura en Mercadeo y Negocios Internacionales',
                'Licenciatura en Recursos Humanos y Gestión de la Productividad',
            ],
            'Facultad de Ingeniería Mecánica' => [
                'Licenciatura en Ingeniería Aeronáutica',
                'Licenciatura en Ingeniería de Energía y Ambiente',
                'Licenciatura en Ingeniería de Mantenimiento',
                'Licenciatura en Ingeniería Mecánica',
                'Licenciatura en Ingeniería Naval',
                'Licenciatura en Administración de Aviación',
                'Licenciatura en Administración de Aviación con opción a vuelo (Piloto)',
                'Licenciatura en Mecánica Automotriz',
                'Licenciatura en Mecánica Industrial',
                'Licenciatura en Refrigeración y Aire Acondicionado',
                'Licenciatura en Soldadura',
                'Técnico en Ingeniería de Mantenimiento de Aeronaves con especialización en Motores y Fuselajes',
            ],
            'Facultad de Ingeniería de Sistemas Computacionales' => [
                'Licenciatura en Ingeniería de Sistemas de Información',
                'Licenciatura en Ingeniería de Sistemas de Información Gerencial',
                'Licenciatura en Ingeniería de Sistemas y Computación',
                'Licenciatura en Ingeniería de Software',
                'Licenciatura en Ciberseguridad',
                'Licenciatura en Ciencias de la Computación',
                'Licenciatura en Desarrollo y Gestión de Software',
                'Licenciatura en Informática Aplicada a la Educación',
                'Licenciatura en Redes Informáticas',
                'Técnico en Informática para la Gestión Empresarial',
            ],
            'Facultad de Ciencias y Tecnología' => [
                'Licenciatura en Ingeniería en Alimentos',
                'Licenciatura en Ingeniería Forestal',
                'Licenciatura en Ingeniería Química',
                'Licenciatura en Comunicación Ejecutiva Bilingüe',
            ],
        ];

        $now = now();

        foreach ($catalog as $facultyName => $careerNames) {
            $facultyId = DB::table('faculties')->insertGetId([
                'name' => $facultyName,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $rows = [];
            foreach ($careerNames as $careerName) {
                $rows[] = [
                    'faculty_id' => $facultyId,
                    'name' => $careerName,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('careers')->insert($rows);
        }

        Schema::table('students', function (Blueprint $table) {
            $table->string('document_type', 30)->default('panamanian_id');
            $table->string('document_number', 40)->nullable()->unique();
            $table->timestamp('document_verified_at')->nullable();
            $table->foreignId('faculty_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('career_id')->nullable()->constrained()->nullOnDelete();
        });

        // Conserva los CIP ya registrados como documentos panameños existentes.
        DB::table('students')
            ->whereNull('document_number')
            ->update(['document_number' => DB::raw('cip')]);
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['career_id']);
            $table->dropForeign(['faculty_id']);
            $table->dropUnique(['document_number']);
            $table->dropColumn(['career_id', 'faculty_id', 'document_verified_at', 'document_number', 'document_type']);
        });

        Schema::dropIfExists('careers');
        Schema::dropIfExists('faculties');
    }
};
