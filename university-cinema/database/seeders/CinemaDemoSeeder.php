<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;
use App\Models\Showtime;

class CinemaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $movies = [
            ['Title' => 'Inception', 'Description' => 'A skilled thief enters dreams to steal secrets.', 'Duration' => 148],
            ['Title' => 'Interstellar', 'Description' => 'A journey through space to save humanity.', 'Duration' => 169],
            ['Title' => 'Shutter Island', 'Description' => 'A U.S. Marshal investigates a disappearance at a psychiatric facility.', 'Duration' => 138],
        ];

        foreach ($movies as $data) {
            $movie = Movie::firstOrCreate(
                ['Title' => $data['Title']],
                $data
            );

            $showtimes = match ($data['Title']) {
                'Inception' => [
                    ['Show_Date' => '2026-12-20', 'Show_Time' => '16:00:00', 'Total_Seats' => 50],
                    ['Show_Date' => '2026-12-20', 'Show_Time' => '19:00:00', 'Total_Seats' => 50],
                ],
                'Interstellar' => [
                    ['Show_Date' => '2026-12-21', 'Show_Time' => '17:00:00', 'Total_Seats' => 40],
                ],
                'Shutter Island' => [
                    ['Show_Date' => '2026-12-22', 'Show_Time' => '18:00:00', 'Total_Seats' => 45],
                ],
            };

            foreach ($showtimes as $showtime) {
                Showtime::firstOrCreate(
                    [
                        'Movie_ID' => $movie->Movie_ID,
                        'Show_Date' => $showtime['Show_Date'],
                        'Show_Time' => $showtime['Show_Time'],
                    ],
                    $showtime + ['Movie_ID' => $movie->Movie_ID]
                );
            }
        }
    }
}
