<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserTimezone
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $timezone = config('app.timezone');

        if (Auth::check() && Auth::user()->timezone) {
            $timezone = Auth::user()->timezone;
        }

        $this->setFilamentFieldTimezone($timezone);

        return $next($request);
    }

    private function setFilamentFieldTimezone(string $timezone): void
    {
        /*
         * configure field timezone only when displaying
         */
        DatePicker::configureUsing(function (DatePicker $datePicker) use ($timezone): void {
            if ($datePicker->isReadOnly()) {
                $datePicker->timezone($timezone);
            }
        });

        /*
         * configure field timezone only when displaying
         */
        DateTimePicker::configureUsing(function (DateTimePicker $dateTimePicker) use ($timezone): void {
            if ($dateTimePicker->isReadOnly()) {
                $dateTimePicker->timezone($timezone);
            }
        });

        // isDateTime atau isDate selalu false
        TextColumn::configureUsing(function (TextColumn $textColumn) use ($timezone): void {
            $textColumn->timezone($timezone);
        });
        TextEntry::configureUsing(function (TextEntry $textEntry) use ($timezone): void {
            $textEntry->timezone($timezone);
        });
    }
}
