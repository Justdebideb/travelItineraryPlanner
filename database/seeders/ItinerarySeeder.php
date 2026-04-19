<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Itinerary;
use App\Models\Destination;
use App\Models\Activity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ItinerarySeeder extends Seeder
{
    public function run(): void
    {
        // Create sample images first
        $this->createSampleImages();

        // Get the test users
        $admin = User::where('email', 'admin@example.com')->first();
        $traveler = User::where('email', 'traveler@example.com')->first();

        // Create sample itineraries for both admin and traveler
        $itineraries = [
            // Admin itineraries
            [
                'title' => 'Team bogart',
                'description' => 'This is a trip for a friendship',
                'start_date' => '2026-04-20',
                'end_date' => '2026-04-30',
                'status' => 'published',
                'user_id' => $admin->id,
                'cover_image' => 'itinerary-covers/team-bogart.jpg',
            ],
            [
                'title' => 'Business Trip to New York',
                'description' => 'Annual business conference and networking event',
                'start_date' => '2026-05-15',
                'end_date' => '2026-05-20',
                'status' => 'published',
                'user_id' => $admin->id,
                'cover_image' => 'itinerary-covers/nyc-business.jpg',
            ],
            [
                'title' => 'Tech Summit 2026',
                'description' => 'Latest technology trends and innovations conference',
                'start_date' => '2026-06-10',
                'end_date' => '2026-06-15',
                'status' => 'draft',
                'user_id' => $admin->id,
                'cover_image' => 'itinerary-covers/tech-summit.jpg',
            ],
            // Traveler itineraries
            [
                'title' => 'European Adventure 2024',
                'description' => 'A comprehensive tour through Europe covering France, Italy, and Spain',
                'start_date' => '2024-06-15',
                'end_date' => '2024-07-01',
                'status' => 'published',
                'user_id' => $traveler->id,
                'cover_image' => 'itinerary-covers/europe-adventure.jpg',
            ],
            [
                'title' => 'Asian Cultural Experience',
                'description' => 'Explore rich culture and history of Japan and Thailand',
                'start_date' => '2024-09-10',
                'end_date' => '2024-10-05',
                'status' => 'published',
                'user_id' => $traveler->id,
                'cover_image' => 'itinerary-covers/asian-culture.jpg',
            ],
            [
                'title' => 'Weekend Getaway to Bali',
                'description' => 'Relaxing beach vacation in Indonesia',
                'start_date' => '2024-12-20',
                'end_date' => '2024-12-25',
                'status' => 'draft',
                'user_id' => $traveler->id,
                'cover_image' => 'itinerary-covers/bali-weekend.jpg',
            ],
            [
                'title' => 'Road Trip Across America',
                'description' => 'Epic cross-country road trip from coast to coast',
                'start_date' => '2025-07-01',
                'end_date' => '2025-07-31',
                'status' => 'published',
                'user_id' => $traveler->id,
                'cover_image' => 'itinerary-covers/road-trip.jpg',
            ],
            [
                'title' => 'Safari Adventure in Kenya',
                'description' => 'Wildlife safari and cultural immersion in East Africa',
                'start_date' => '2025-09-15',
                'end_date' => '2025-09-30',
                'status' => 'published',
                'user_id' => $traveler->id,
                'cover_image' => 'itinerary-covers/safari.jpg',
            ],
            [
                'title' => 'Northern Lights Expedition',
                'description' => 'Chasing the aurora borealis in Iceland',
                'start_date' => '2026-01-10',
                'end_date' => '2026-01-20',
                'status' => 'published',
                'user_id' => $traveler->id,
                'cover_image' => 'itinerary-covers/northern-lights.jpg',
            ],
            [
                'title' => 'Mediterranean Cruise',
                'description' => 'Luxury cruise through Greek islands and Italian coast',
                'start_date' => '2025-08-05',
                'end_date' => '2025-08-15',
                'status' => 'draft',
                'user_id' => $traveler->id,
                'cover_image' => 'itinerary-covers/mediterranean.jpg',
            ],
        ];

        foreach ($itineraries as $itineraryData) {
            $itinerary = Itinerary::create($itineraryData);

            // Create destinations for each itinerary
            $this->createDestinations($itinerary, $itineraryData['title']);
        }
    }

    private function createDestinations(Itinerary $itinerary, string $itineraryTitle): void
    {
        $destinations = [];

        switch ($itineraryTitle) {
            case 'European Adventure 2024':
                $destinations = [
                    [
                        'location_name' => 'Paris',
                        'country' => 'France',
                        'arrival_date' => '2024-06-15',
                        'departure_date' => '2024-06-20',
                        'accommodation' => 'Hotel Le Marais',
                        'notes' => 'Visit Eiffel Tower, Louvre Museum, and enjoy French cuisine',
                        'order_index' => 1,
                    ],
                    [
                        'location_name' => 'Rome',
                        'country' => 'Italy',
                        'arrival_date' => '2024-06-21',
                        'departure_date' => '2024-06-25',
                        'accommodation' => 'Hotel Colosseum',
                        'notes' => 'Explore ancient ruins, Vatican City, and authentic Italian food',
                        'order_index' => 2,
                    ],
                    [
                        'location_name' => 'Barcelona',
                        'country' => 'Spain',
                        'arrival_date' => '2024-06-26',
                        'departure_date' => '2024-07-01',
                        'accommodation' => 'Beachfront Resort',
                        'notes' => 'Relax on the beach, visit Sagrada Familia, and try tapas',
                        'order_index' => 3,
                    ],
                ];
                break;

            case 'Asian Cultural Experience':
                $destinations = [
                    [
                        'location_name' => 'Tokyo',
                        'country' => 'Japan',
                        'arrival_date' => '2024-09-10',
                        'departure_date' => '2024-09-18',
                        'accommodation' => 'Shibuya Hotel',
                        'notes' => 'Experience modern Tokyo, visit temples, and enjoy sushi',
                        'order_index' => 1,
                    ],
                    [
                        'location_name' => 'Kyoto',
                        'country' => 'Japan',
                        'arrival_date' => '2024-09-19',
                        'departure_date' => '2024-09-25',
                        'accommodation' => 'Traditional Ryokan',
                        'notes' => 'Explore ancient temples, gardens, and traditional culture',
                        'order_index' => 2,
                    ],
                    [
                        'location_name' => 'Bangkok',
                        'country' => 'Thailand',
                        'arrival_date' => '2024-09-26',
                        'departure_date' => '2024-10-02',
                        'accommodation' => 'Riverside Hotel',
                        'notes' => 'Visit floating markets, temples, and enjoy street food',
                        'order_index' => 3,
                    ],
                    [
                        'location_name' => 'Phuket',
                        'country' => 'Thailand',
                        'arrival_date' => '2024-10-03',
                        'departure_date' => '2024-10-05',
                        'accommodation' => 'Beach Resort',
                        'notes' => 'Relax on beautiful beaches and enjoy island life',
                        'order_index' => 4,
                    ],
                ];
                break;

            case 'Weekend Getaway to Bali':
                $destinations = [
                    [
                        'location_name' => 'Ubud',
                        'country' => 'Indonesia',
                        'arrival_date' => '2024-12-20',
                        'departure_date' => '2024-12-22',
                        'accommodation' => 'Luxury Villa',
                        'notes' => 'Explore cultural sites, rice terraces, and monkey forest',
                        'order_index' => 1,
                    ],
                    [
                        'location_name' => 'Seminyak',
                        'country' => 'Indonesia',
                        'arrival_date' => '2024-12-23',
                        'departure_date' => '2024-12-25',
                        'accommodation' => 'Beachfront Bungalow',
                        'notes' => 'Relax on pristine beaches and enjoy sunset views',
                        'order_index' => 2,
                    ],
                ];
                break;
        }

        foreach ($destinations as $destinationData) {
            $destination = Destination::create([
                'itinerary_id' => $itinerary->id,
                'location_name' => $destinationData['location_name'],
                'country' => $destinationData['country'],
                'arrival_date' => $destinationData['arrival_date'],
                'departure_date' => $destinationData['departure_date'],
                'accommodation' => $destinationData['accommodation'],
                'notes' => $destinationData['notes'],
                'order_index' => $destinationData['order_index'],
            ]);

            // Create activities for each destination
            $this->createActivities($destination, $destinationData['location_name']);
        }
    }

    private function createActivities(Destination $destination, string $locationName): void
    {
        $activities = [];

        switch ($locationName) {
            case 'Paris':
                $activities = [
                    [
                        'title' => 'Eiffel Tower Visit',
                        'description' => 'Visit the iconic Eiffel Tower and enjoy panoramic views of Paris',
                        'scheduled_time' => '2024-06-15 09:00:00',
                        'duration_minutes' => 120,
                        'category' => 'sightseeing',
                        'cost' => 25.00,
                    ],
                    [
                        'title' => 'Louvre Museum Tour',
                        'description' => 'Explore one of the world\'s largest art museums',
                        'scheduled_time' => '2024-06-15 14:00:00',
                        'duration_minutes' => 180,
                        'category' => 'sightseeing',
                        'cost' => 15.00,
                    ],
                    [
                        'title' => 'Seine River Cruise',
                        'description' => 'Romantic evening cruise along the Seine River',
                        'scheduled_time' => '2024-06-15 19:00:00',
                        'duration_minutes' => 90,
                        'category' => 'leisure',
                        'cost' => 35.00,
                    ],
                    [
                        'title' => 'French Dinner Experience',
                        'description' => 'Enjoy authentic French cuisine at a local bistro',
                        'scheduled_time' => '2024-06-16 20:00:00',
                        'duration_minutes' => 90,
                        'category' => 'food',
                        'cost' => 45.00,
                    ],
                ];
                break;

            case 'Rome':
                $activities = [
                    [
                        'title' => 'Colosseum Tour',
                        'description' => 'Guided tour of the ancient amphitheater',
                        'scheduled_time' => '2024-06-21 09:00:00',
                        'duration_minutes' => 120,
                        'category' => 'sightseeing',
                        'cost' => 20.00,
                    ],
                    [
                        'title' => 'Vatican City Visit',
                        'description' => 'Explore St. Peter\'s Basilica and Vatican Museums',
                        'scheduled_time' => '2024-06-21 14:00:00',
                        'duration_minutes' => 150,
                        'category' => 'sightseeing',
                        'cost' => 25.00,
                    ],
                    [
                        'title' => 'Roman Food Tour',
                        'description' => 'Sample authentic Roman pasta, pizza, and gelato',
                        'scheduled_time' => '2024-06-22 19:00:00',
                        'duration_minutes' => 120,
                        'category' => 'food',
                        'cost' => 35.00,
                    ],
                ];
                break;

            case 'Tokyo':
                $activities = [
                    [
                        'title' => 'Senso-ji Temple Visit',
                        'description' => 'Visit the oldest temple in Tokyo with beautiful gardens',
                        'scheduled_time' => '2024-09-10 08:00:00',
                        'duration_minutes' => 90,
                        'category' => 'sightseeing',
                        'cost' => 0.00,
                    ],
                    [
                        'title' => 'Shibuya Crossing Experience',
                        'description' => 'Experience the famous scramble intersection and shopping',
                        'scheduled_time' => '2024-09-10 14:00:00',
                        'duration_minutes' => 120,
                        'category' => 'leisure',
                        'cost' => 30.00,
                    ],
                    [
                        'title' => 'Sushi Making Class',
                        'description' => 'Learn to make authentic sushi from a master chef',
                        'scheduled_time' => '2024-09-11 10:00:00',
                        'duration_minutes' => 150,
                        'category' => 'food',
                        'cost' => 60.00,
                    ],
                ];
                break;

            case 'Ubud':
                $activities = [
                    [
                        'title' => 'Tegallalang Rice Terrace Visit',
                        'description' => 'Explore the famous rice terraces and learn about traditional farming',
                        'scheduled_time' => '2024-12-20 09:00:00',
                        'duration_minutes' => 120,
                        'category' => 'sightseeing',
                        'cost' => 15.00,
                    ],
                    [
                        'title' => 'Monkey Forest Sanctuary',
                        'description' => 'Visit the sacred monkey forest and interact with long-tailed macaques',
                        'scheduled_time' => '2024-12-20 14:00:00',
                        'duration_minutes' => 90,
                        'category' => 'leisure',
                        'cost' => 10.00,
                    ],
                    [
                        'title' => 'Traditional Balinese Dance Show',
                        'description' => 'Enjoy cultural performance with traditional music and dance',
                        'scheduled_time' => '2024-12-21 19:00:00',
                        'duration_minutes' => 90,
                        'category' => 'leisure',
                        'cost' => 25.00,
                    ],
                ];
                break;
        }

        foreach ($activities as $activityData) {
            Activity::create([
                'destination_id' => $destination->id,
                'title' => $activityData['title'],
                'description' => $activityData['description'],
                'scheduled_time' => $activityData['scheduled_time'],
                'duration_minutes' => $activityData['duration_minutes'],
                'category' => $activityData['category'],
                'cost' => $activityData['cost'],
            ]);
        }
    }

    private function createSampleImages(): void
    {
        // Create sample images using simple base64 encoded images
        $images = [
            'europe-adventure.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'asian-culture.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'bali-weekend.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'team-bogart.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'nyc-business.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'tech-summit.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'road-trip.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'safari.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'northern-lights.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'mediterranean.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
        ];

        foreach ($images as $filename => $base64) {
            $path = storage_path('app/public/itinerary-covers/' . $filename);
            $directory = dirname($path);

            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            file_put_contents($path, base64_decode($base64));
        }
    }
}
