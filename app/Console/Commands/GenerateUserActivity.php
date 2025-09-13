<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\UserActivity;
use Carbon\Carbon;

class GenerateUserActivity extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:generate-activity {--days=90 : Número de días hacia atrás para generar actividad} {--users=all : ID de usuario específico o "all" para todos}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Genera datos de actividad de ejemplo para los usuarios';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        $usersOption = $this->option('users');

        $this->info("Generando actividad de usuario para los últimos {$days} días...");

        // Obtener usuarios
        if ($usersOption === 'all') {
            $users = User::all();
            $this->info("Generando actividad para todos los usuarios ({$users->count()})");
        } else {
            $userId = (int) $usersOption;
            $user = User::find($userId);
            
            if (!$user) {
                $this->error("Usuario con ID {$userId} no encontrado");
                return 1;
            }
            
            $users = collect([$user]);
            $this->info("Generando actividad para usuario: {$user->firstname} {$user->lastname}");
        }

        $bar = $this->output->createProgressBar($users->count());
        $bar->start();

        $totalActivities = 0;

        foreach ($users as $user) {
            $activitiesCount = $this->generateUserActivity($user, $days);
            $totalActivities += $activitiesCount;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        $this->info("✅ Actividad generada exitosamente!");
        $this->info("📊 Total de actividades creadas: {$totalActivities}");
        $this->info("👥 Usuarios procesados: {$users->count()}");

        return 0;
    }

    private function generateUserActivity(User $user, int $days): int
    {
        $startDate = Carbon::now()->subDays($days);
        $endDate = Carbon::now();
        $activitiesCount = 0;

        // Generar logins regulares
        $activitiesCount += $this->generateLogins($user, $startDate, $endDate);

        // Generar otras actividades
        $activitiesCount += $this->generateOtherActivities($user, $startDate, $endDate);

        return $activitiesCount;
    }

    private function generateLogins(User $user, Carbon $startDate, Carbon $endDate): int
    {
        $currentDate = $startDate->copy();
        $count = 0;
        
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
                
                $count++;
            }
            
            $currentDate->addDay();
        }

        return $count;
    }

    private function generateOtherActivities(User $user, Carbon $startDate, Carbon $endDate): int
    {
        $currentDate = $startDate->copy();
        $count = 0;
        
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
                
                $count++;
            }
            
            $currentDate->addDay();
        }

        return $count;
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
