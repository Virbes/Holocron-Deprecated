<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\UserActivity;
use Carbon\Carbon;

class UserActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            // Generar actividad de los últimos 90 días
            $this->generateUserActivity($user);
        }
    }

    private function generateUserActivity(User $user): void
    {
        $startDate = Carbon::now()->subDays(90);
        $endDate = Carbon::now();

        // Generar logins regulares
        $this->generateLogins($user, $startDate, $endDate);

        // Generar otras actividades
        $this->generateOtherActivities($user, $startDate, $endDate);
    }

    private function generateLogins(User $user, Carbon $startDate, Carbon $endDate): void
    {
        $currentDate = $startDate->copy();
        
        while ($currentDate <= $endDate) {
            // 70% de probabilidad de login diario
            if (rand(1, 100) <= 70) {
                $loginTime = $currentDate->copy()->addHours(rand(6, 22))->addMinutes(rand(0, 59));
                
                UserActivity::create([
                    'user_id' => $user->id,
                    'activity_type' => UserActivity::TYPE_LOGIN,
                    'description' => 'Inicio de sesión exitoso',
                    'ip_address' => $this->generateRandomIP(),
                    'user_agent' => $this->generateRandomUserAgent(),
                    'created_at' => $loginTime,
                    'updated_at' => $loginTime,
                ]);
            }
            
            $currentDate->addDay();
        }
    }

    private function generateOtherActivities(User $user, Carbon $startDate, Carbon $endDate): void
    {
        $currentDate = $startDate->copy();
        
        while ($currentDate <= $endDate) {
            // Generar 1-3 actividades adicionales por día
            $activitiesCount = rand(1, 3);
            
            for ($i = 0; $i < $activitiesCount; $i++) {
                $activityTime = $currentDate->copy()->addHours(rand(0, 23))->addMinutes(rand(0, 59));
                
                $activityType = $this->getRandomActivityType();
                $description = $this->getActivityDescription($activityType);
                
                UserActivity::create([
                    'user_id' => $user->id,
                    'activity_type' => $activityType,
                    'description' => $description,
                    'ip_address' => $this->generateRandomIP(),
                    'user_agent' => $this->generateRandomUserAgent(),
                    'created_at' => $activityTime,
                    'updated_at' => $activityTime,
                ]);
            }
            
            $currentDate->addDay();
        }
    }

    private function getRandomActivityType(): string
    {
        $types = [
            UserActivity::TYPE_PROFILE_UPDATE,
            UserActivity::TYPE_EVENT_REGISTRATION,
            UserActivity::TYPE_PASSWORD_CHANGE,
            UserActivity::TYPE_EMAIL_VERIFICATION,
        ];
        
        return $types[array_rand($types)];
    }

    private function getActivityDescription(string $type): string
    {
        $descriptions = [
            UserActivity::TYPE_PROFILE_UPDATE => 'Actualización de información del perfil',
            UserActivity::TYPE_EVENT_REGISTRATION => 'Registro a evento deportivo',
            UserActivity::TYPE_PASSWORD_CHANGE => 'Cambio de contraseña de seguridad',
            UserActivity::TYPE_EMAIL_VERIFICATION => 'Verificación de dirección de email',
        ];
        
        return $descriptions[$type] ?? 'Actividad del usuario';
    }

    private function generateRandomIP(): string
    {
        $ips = [
            '192.168.1.' . rand(1, 255),
            '10.0.0.' . rand(1, 255),
            '172.16.' . rand(0, 31) . '.' . rand(1, 255),
            '203.0.113.' . rand(1, 255),
        ];
        
        return $ips[array_rand($ips)];
    }

    private function generateRandomUserAgent(): string
    {
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_1_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.1.2 Mobile/15E148 Safari/604.1',
            'Mozilla/5.0 (Android 14; Mobile; rv:120.0) Gecko/120.0 Firefox/120.0',
        ];
        
        return $userAgents[array_rand($userAgents)];
    }
}
