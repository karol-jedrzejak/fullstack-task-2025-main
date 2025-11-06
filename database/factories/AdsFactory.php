<?php

namespace Database\Factories;
use App\Models\Ads;

use Illuminate\Database\Eloquent\Factories\Factory;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

use App\Http\Services\AdGeneratorService;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class AdsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'text' => fake()->sentence(),
        ];
    }

    /**
     * Download random Image after Creating
     */
    public function configure()
    {
        return $this->afterCreating(function (Ads $ad) {

            // Create ad folder
            Storage::disk('ads')->makeDirectory($ad->id);

            // Download random image from Picsum
            $response = Http::get('https://picsum.photos/600/300');
            $file_path = $ad->id."/"."image.jpg";

            if ($response->successful()) {
                // Save to storage
                Storage::disk('ads')->put($file_path, $response->body());
            } else {
                // If error in connection copy placeholder image
                 Storage::disk('ads')->copy('placeholder.jpg', $file_path);
            }

            // Generate HTML & JS
            AdGeneratorService::generate($ad->id,$ad->text);

        });
    }
}
