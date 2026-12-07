<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Sample Nairobi stops, routes, route stops, fares, schedules and services.
 * Re-runnable: rows are upserted by primary key. Uses the existing
 * operators (101–104) and buses (404, 405, 407) already in the database.
 */
class TransitSampleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->seedOperatorsAndBuses();
            $this->seedStops();
            $this->seedRoutes();
            $this->seedServices();
        });
    }

    /** Ensures the operators and buses the routes rely on exist; never overwrites existing rows. */
    private function seedOperatorsAndBuses(): void
    {
        DB::table('operators')->insertOrIgnore([
            ['OperatorID' => 101, 'OperatorName' => 'Express Shuttle'],
            ['OperatorID' => 102, 'OperatorName' => 'Coast Bus'],
            ['OperatorID' => 103, 'OperatorName' => 'Metro Transit'],
            ['OperatorID' => 104, 'OperatorName' => 'City Liner'],
        ]);

        DB::table('buses')->insertOrIgnore([
            ['BusID' => 404, 'OperatorID' => 101, 'PlateNumber' => 'KDX543C', 'Capacity' => 35, 'Status' => 'Active'],
            ['BusID' => 405, 'OperatorID' => 102, 'PlateNumber' => 'T 123 ABC', 'Capacity' => 45, 'Status' => 'Active'],
            ['BusID' => 406, 'OperatorID' => 103, 'PlateNumber' => 'T 456 XYZ', 'Capacity' => 30, 'Status' => 'Maintenance'],
            ['BusID' => 407, 'OperatorID' => 104, 'PlateNumber' => 'T 789 DEF', 'Capacity' => 50, 'Status' => 'Active'],
        ]);
    }

    private function seedStops(): void
    {
        $stops = [
            1 => ['Nairobi Central (Kencom)', 'Moi Avenue'],
            2 => ['Kenyatta Avenue', 'Kenyatta Avenue'],
            3 => ['University Way', 'University Way'],
            4 => ['Museum Hill', 'Museum Hill Road'],
            5 => ['Chiromo', 'Waiyaki Way'],
            6 => ['Westlands', 'Woodvale Grove'],
            7 => ['Haile Selassie Avenue', 'Haile Selassie Avenue'],
            8 => ['Nyayo Stadium', 'Langata Road'],
            9 => ['Langata', 'Langata Road'],
            10 => ['Bomas', 'Langata Road'],
            11 => ['Galleria', 'Langata Road'],
            12 => ['Rongai', 'Magadi Road'],
            13 => ['Railways', 'Haile Selassie Avenue'],
            14 => ['Industrial Area', 'Enterprise Road'],
            15 => ['Pipeline', 'Outer Ring Road'],
            16 => ['Embakasi', 'Airport North Road'],
            17 => ['Ngara', 'Ngara Road'],
            18 => ['Pangani', 'Thika Road'],
            19 => ['Roysambu', 'Thika Road'],
            20 => ['Ruiru', 'Thika Road'],
            21 => ['Juja', 'Thika Road'],
            22 => ['Thika', 'Garissa Road'],
            23 => ['ABC Place', 'Waiyaki Way'],
            24 => ['Kangemi', 'Waiyaki Way'],
            25 => ['Uthiru', 'Waiyaki Way'],
            26 => ['Kinoo', 'Waiyaki Way'],
            27 => ['Kikuyu', 'Kikuyu Road'],
            28 => ['Uhuru Highway', 'Uhuru Highway'],
            29 => ['South B', 'Mombasa Road'],
            30 => ['Cabanas', 'Mombasa Road'],
            31 => ['JKIA', 'Airport South Road'],
        ];

        DB::table('stops')->upsert(
            collect($stops)->map(fn ($s, $id) => ['StopID' => $id, 'StopName' => $s[0], 'Street' => $s[1]])->values()->all(),
            ['StopID'],
            ['StopName', 'Street']
        );
    }

    private function seedRoutes(): void
    {
        // id => [name, operator, status, minutes, off-peak fare, peak fare, days, departure times, stop ids in order]
        $routes = [
            1 => ['CBD – Westlands', 101, 'Operating', 25, 100, 120, 'Daily', ['06:00', '06:30', '07:15', '08:00', '12:00', '17:30'], [1, 2, 3, 4, 5, 6]],
            2 => ['CBD – Rongai', 103, 'Operating', 55, 150, 180, 'Mon-Sat', ['05:45', '06:30', '07:30', '16:30', '18:00'], [1, 7, 8, 9, 10, 11, 12]],
            3 => ['CBD – Embakasi', 103, 'Delayed', 40, 120, 140, 'Daily', ['06:15', '07:00', '09:30', '17:00'], [1, 13, 14, 15, 16]],
            4 => ['CBD – Thika', 104, 'Operating', 70, 200, 250, 'Mon-Fri', ['05:30', '06:15', '07:00', '17:15', '18:30'], [1, 17, 18, 19, 20, 21, 22]],
            5 => ['Westlands – Kikuyu', 101, 'Maintenance', 45, 130, 150, 'Daily', ['06:45', '08:15', '17:45'], [6, 23, 24, 25, 26, 27]],
            6 => ['CBD – JKIA', 102, 'Operating', 35, 180, 200, 'Daily', ['05:00', '07:00', '10:00', '14:00', '19:00'], [1, 28, 29, 30, 31]],
        ];

        $buses = [404, 405, 407];   // bus 406 is under maintenance
        $routeRows = $stopRows = $fareRows = $scheduleRows = [];
        $scheduleId = 0;

        foreach ($routes as $id => [$name, $operator, $status, $minutes, $offPeak, $peak, $days, $times, $stopIds]) {
            $routeRows[] = [
                'RouteID' => $id, 'OperatorID' => $operator, 'RouteName' => $name,
                'StartStopID' => $stopIds[0], 'EndStopID' => end($stopIds), 'Status' => $status,
            ];

            foreach ($stopIds as $order => $stopId) {
                $stopRows[] = ['RouteID' => $id, 'StopID' => $stopId, 'StopOrder' => $order + 1];
            }

            $fareRows[] = [
                'FareID' => $id, 'RouteID' => $id, 'FareType' => 'Standard',
                'PeakHours' => '06:00-09:00, 17:00-20:00', 'PeakFareAmount' => $peak,
                'OffPeakHours' => 'All other times', 'OffPeakFareAmount' => $offPeak,
            ];

            foreach ($times as $time) {
                $scheduleId++;
                $scheduleRows[] = [
                    'ScheduleID' => $scheduleId, 'RouteID' => $id,
                    'BusID' => $buses[$scheduleId % count($buses)],
                    'DepartureTime' => $time.':00',
                    'ArrivalTime' => date('H:i:s', strtotime($time) + $minutes * 60),
                    'DaysOfOperation' => $days,
                ];
            }
        }

        DB::table('routes')->upsert($routeRows, ['RouteID'], ['OperatorID', 'RouteName', 'StartStopID', 'EndStopID', 'Status']);

        DB::table('route_stops')->whereIn('RouteID', array_keys($routes))->delete();
        DB::table('route_stops')->insert($stopRows);

        DB::table('fares')->upsert($fareRows, ['FareID'], ['RouteID', 'FareType', 'PeakHours', 'PeakFareAmount', 'OffPeakHours', 'OffPeakFareAmount']);
        DB::table('schedules')->upsert($scheduleRows, ['ScheduleID'], ['RouteID', 'BusID', 'DepartureTime', 'ArrivalTime', 'DaysOfOperation']);
    }

    private function seedServices(): void
    {
        $services = [
            ['bus', 'Electric Bus Transport', 'Comfortable, quiet and emission-free passenger transport across the city.'],
            ['clock', 'Schedule Information', 'Check departure and expected arrival times before you leave home.'],
            ['accessible', 'Accessible Transport', 'Low-floor boarding and priority seating for passengers who need it.'],
            ['route', 'Multiple Routes', 'Routes connecting the CBD with key residential and business areas.'],
            ['wallet', 'Affordable Fares', 'Clear, fixed fares published for every route. No surprises.'],
            ['leaf', 'Clean Energy', 'Buses powered by electricity, cutting noise and air pollution.'],
        ];

        foreach ($services as $i => [$icon, $title, $text]) {
            DB::table('services')->updateOrInsert(
                ['Title' => $title],
                ['Icon' => $icon, 'Description' => $text, 'SortOrder' => $i + 1]
            );
        }
    }
}
