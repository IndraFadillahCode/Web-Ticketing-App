<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function show(Event $event)
    {
        // UBAH BARIS INI: Tambahkan 'lokasi' ke dalam array load()
        $event->load(['tikets', 'kategori', 'user', 'lokasi']);

        return view('events.show', compact('event'));
    }
}