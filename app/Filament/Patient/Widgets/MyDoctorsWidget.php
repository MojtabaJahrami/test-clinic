<?php

namespace App\Filament\Patient\Widgets;

use App\Filament\Concerns\ScopesToPatient;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Support\Jalali;
use Carbon\Carbon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

/**
 * پزشکانی که بیمار تا امروز با آن‌ها نوبت داشته است.
 */
class MyDoctorsWidget extends TableWidget
{
    use ScopesToPatient;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $patientProfileId = static::currentPatientProfileId();

        return $table
            ->heading('پزشکان من')
            ->query(
                DoctorProfile::query()
                    ->with(['user', 'specialty'])
                    ->when(
                        $patientProfileId !== null,
                        fn (Builder $query) => $query->whereHas(
                            'appointments',
                            fn (Builder $q) => $q->where('patient_profile_id', $patientProfileId),
                        ),
                        fn (Builder $query) => $query->whereRaw('1 = 0'),
                    )
            )
            ->emptyStateHeading('هنوز با پزشکی نوبت نداشته‌اید.')
            ->columns([
                TextColumn::make('user.name')->label('پزشک'),
                TextColumn::make('specialty.name')->label('تخصص')->badge()->placeholder('—'),
                TextColumn::make('last_visit')->label('آخرین نوبت')
                    ->getStateUsing(function (DoctorProfile $record) use ($patientProfileId) {
                        $date = Appointment::query()
                            ->where('doctor_profile_id', $record->getKey())
                            ->where('patient_profile_id', $patientProfileId)
                            ->max('appointment_date');

                        return $date ? Jalali::date(Carbon::parse($date)) : '—';
                    }),
                TextColumn::make('average_rating')->label('امتیاز')
                    ->badge()->color('warning')->placeholder('—')->toggleable(),
            ]);
    }
}
