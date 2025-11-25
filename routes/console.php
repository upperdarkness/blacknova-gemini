<?php
use Illuminate\Support\Facades\Schedule;

Schedule::command('game:tick')->everyFiveMinutes();