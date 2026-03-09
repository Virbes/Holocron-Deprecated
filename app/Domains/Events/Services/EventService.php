<?php

namespace App\Domains\Events\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use App\Domains\Events\Models\Event;
use App\Domains\Events\Models\EventFile;
use App\Domains\Events\Models\EventRoute;
use App\Domains\Events\Models\EventPrize;
use App\Domains\Events\Models\EventSponsor;
use App\Domains\Events\Models\EventDistance;

final class EventService
{
    public function createEvent(array $data): Event
    {
        $data['slug'] = Event::generateSlug($data['name']);

        if (isset($data['start_date'])) {
            $data['event_id'] = Event::generateEventId(
                $data['name'],
                new \DateTime($data['start_date'])
            );
        }

        $event = Event::create($data);
        $event->updateCompletionStatus();

        return $event;
    }

    public function updateEventGeneralInfo(Event $event, array $data): Event
    {
        // Si cambia el nombre o la fecha, regenerar event_id
        if (isset($data['name']) && $data['name'] !== $event->name) {
            $date = isset($data['start_date']) ? new \DateTime($data['start_date']) : $event->start_date;
            $data['event_id'] = Event::generateEventId($data['name'], $date);
        }

        $event->update($data);
        $event->updateCompletionStatus();

        return $event;
    }

    public function updateEventFiles(Event $event, array $files): Event
    {
        foreach ($files as $fileType => $uploadedFiles) {
            if (!is_array($uploadedFiles)) {
                $uploadedFiles = [$uploadedFiles];
            }

            foreach ($uploadedFiles as $uploadedFile) {
                if ($uploadedFile instanceof UploadedFile) {
                    $this->storeEventFile($event, $fileType, $uploadedFile);
                }
            }
        }

        $event->updateCompletionStatus();
        return $event;
    }

    public function updateEventSponsors(Event $event, array $sponsorsData): Event
    {
        // Eliminar patrocinadores existentes
        $event->sponsors()->delete();

        foreach ($sponsorsData as $index => $sponsorData) {
            if (isset($sponsorData['logo']) && $sponsorData['logo'] instanceof UploadedFile) {
                $logoPath = $sponsorData['logo']->store('events/sponsors', 'public');
                $sponsorData['logo_path'] = $logoPath;
                unset($sponsorData['logo']);
            }

            $sponsorData['sort_order'] = $index;
            $event->sponsors()->create($sponsorData);
        }

        $event->updateCompletionStatus();
        return $event;
    }

    public function updateEventCategories(Event $event, array $categoriesData): Event
    {
        // Eliminar categorías existentes
        // $event->eventCategories()->delete(); // TODO: PREGUNTAR SI SE DEBE ELIMINAR

        foreach ($categoriesData as $categoryData) {
            $event->eventCategories()->create($categoryData);
        }

        $event->updateCompletionStatus();
        return $event;
    }

    public function updateEventRoutes(Event $event, array $routesData): Event
    {
        // Eliminar rutas existentes
        $event->routes()->delete();

        foreach ($routesData as $routeData) {
            if (isset($routeData['image']) && $routeData['image'] instanceof UploadedFile) {
                $imagePath = $routeData['image']->store('events/routes', 'public');
                $routeData['image_path'] = $imagePath;
                unset($routeData['image']);
            }

            $event->routes()->create($routeData);
        }

        $event->updateCompletionStatus();
        return $event;
    }

    public function updateEventPrizes(Event $event, array $prizesData): Event
    {
        // Eliminar premios existentes
        $event->prizes()->delete();

        foreach ($prizesData as $index => $prizeData) {
            $prizeData['sort_order'] = $index;
            $event->prizes()->create($prizeData);
        }

        $event->updateCompletionStatus();
        return $event;
    }

    private function storeEventFile(Event $event, string $fileType, UploadedFile $file, ?string $description = null): EventFile
    {
        $filePath = $file->store("events/{$fileType}", 'public');

        return $event->files()->create([
            'file_type' => $fileType,
            'file_path' => $filePath,
            'original_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'description' => $description,
        ]);
    }

    public function publishEvent(Event $event): bool
    {
        if ($event->completion_status->value !== 'ready_to_publish') {
            return false;
        }

        $event->update(['completion_status' => 'published']);
        return true;
    }

    public function deleteEventFile(EventFile $file): bool
    {
        if (Storage::disk('public')->exists($file->file_path)) {
            Storage::disk('public')->delete($file->file_path);
        }

        return $file->delete();
    }
}
