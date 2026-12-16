<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $settings = [
            'headline' => 'Computer Software Engineer | Full-Stack Web Developer | Customer Support Specialist | Copywriter',
            'hero_intro' => 'I’m a Computer Software Engineering graduate with a Bachelor’s degree, awarded Second Class Upper Division in 2026. I bring 3 years of reported web development experience, 2 years of reported e-commerce development experience and 2 years of reported copywriting experience. As a full-stack web developer, customer support specialist and copywriter, I build practical digital solutions, solve technical problems and help businesses grow through reliable technology and clear communication.',
            'about' => "My name is MANYI-JI BIH FRU, and I am a Computer Software Engineering graduate of the National Polytechnic Institute, Bamenda, Cameroon. I earned a Bachelor’s degree in Computer Software Engineering in 2026, graduating with Second Class Upper Division.\n\nI am a technology-driven professional with practical experience in frontend and backend development, e-commerce website development, customer support, copywriting, IT support and digital administration. My technical background includes full-stack web development, database fundamentals, web application development and software project work.\n\nI build digital solutions, solve technical problems, communicate effectively and contribute to business growth. I am interested in opportunities where I can combine technology, communication, creativity and problem-solving to create useful, reliable experiences for users and organisations.",
        ];

        foreach ($settings as $key => $value) {
            $this->upsertRow('settings', ['key' => $key], ['value' => $value]);
        }

        DB::table('educations')
            ->where('title', 'like', '%HIGHER NATIONAL DIPLOMA%')
            ->orWhere('title', 'like', '%HND%')
            ->delete();

        $this->upsertRow('educations', [
            'title' => 'BACHELOR’S DEGREE IN COMPUTER SOFTWARE ENGINEERING',
            'institution' => 'National Polytechnic Institute, Bamenda, Cameroon',
            'period' => '2026',
        ], [
            'details' => 'Classification: Second Class Upper Division. Status: Graduated.',
            'sort_order' => 0,
        ]);
    }

    public function down(): void
    {
        // Portfolio content changed before this migration cannot be restored reliably.
    }

    private function upsertRow(string $table, array $attributes, array $values): void
    {
        $query = DB::table($table);

        foreach ($attributes as $column => $value) {
            $query->where($column, $value);
        }

        if ($query->exists()) {
            $query->update($values + ['updated_at' => now()]);

            return;
        }

        DB::table($table)->insert($attributes + $values + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
