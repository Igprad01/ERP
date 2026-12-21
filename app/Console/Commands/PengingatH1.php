<?php

namespace App\Console\Commands;

use App\Enums\Enums\Status;
use App\Models\Activity;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class PengingatH1 extends Command
{
    protected $signature = 'pengingat:h1';

    protected $description = 'Reminder Aktivitas dan Trip';

    public function handle(): int
    {
        $besok = Carbon::tomorrow();

        $trips = Trip::whereDate('tanggal_mulai', $besok->toDateString())
            ->where('status', '!=', Status::Batal->value)
            ->get()
            ->groupBy('user_id');

        $activities = Activity::with('trip')
            ->whereDate('tanggal', $besok->toDateString())
            ->whereNotIn('status', [Status::Batal->value, Status::Done->value])
            ->get()
            ->filter(fn(Activity $activity) => $activity->trip !== null)
            ->groupBy(fn(Activity $activity) => $activity->trip->user_id);

        $userIds = $trips->keys()->merge($activities->keys())->unique();

        if ($userIds->isEmpty()) {
            $this->info('Tidak ada trip atau aktivitas untuk besok.');

            return self::SUCCESS;
        }

        foreach ($userIds as $userId) {
            $user = User::find($userId);

            if (! $user || empty($user->email)) {
                continue;
            }

            $userTrips = $trips->get($userId, collect());
            $userActivities = $activities->get($userId, collect());

            Mail::raw($this->MessageEmail($user, $userTrips, $userActivities, $besok), function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Reminder: Tomorrows Trip & Activities');
            });

            $this->info("Pengingat dikirim ke {$user->email}");
        }

        return self::SUCCESS;
    }

    private function MessageEmail(User $user, $trips, $activities, Carbon $besok): string
    {
        $lines = [
            "Halo {$user->name},",
            '',
            'Berikut pengingat untuk besok (' . $besok->format('d-m-Y') . '):',
        ];

        if ($trips->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'TRIP:';
            foreach ($trips as $trip) {
                $mulai = $trip->tanggal_mulai?->format('d-m-Y') ?? '-';
                $akhir = $trip->tanggal_akhir?->format('d-m-Y') ?? '-';
                $lines[] = "- #{$trip->id} {$trip->lokasi} ({$mulai} s/d {$akhir})";
            }
        }

        if ($activities->isNotEmpty()) {
            $lines[] = '';
            $lines[] = 'AKTIVITAS:';
            foreach ($activities as $activity) {
                $lines[] = "- {$activity->nama_aktivitas} — {$activity->tanggal} {$activity->waktu} (Trip {$activity->trip->label()})";
            }
        }

        $lines[] = '';
        $lines[] = '— ' . config('app.name');

        return implode(PHP_EOL, $lines);
    }
}
