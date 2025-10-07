<?php

use App\Livewire\Clubes\Create as ClubesCreate;
use App\Livewire\Clubes\Edit as ClubesEdit;
use App\Livewire\Clubes\Index as ClubesIndex;
use App\Livewire\Pais\Create;
use App\Livewire\Pais\Edit;
use App\Livewire\Pais\Index;
use App\Livewire\Partidas\Create as PartidasCreate;
use App\Livewire\Partidas\Index as PartidasIndex;
use App\Livewire\Pote\Create as PoteCreate;
use App\Livewire\Pote\Edit as PoteEdit;
use App\Livewire\Pote\Index as IndexPote;

use Illuminate\Support\Facades\Route;

Route::prefix('paises')->group(function(){
    Route::get('/', Index::class)->name('pais.index');
    Route::get('/create', Create::class)->name('pais.create');
    Route::get('/{pais}/edit', Edit::class)->name('pais.edit');
});

Route::prefix('potes')->group(function(){
    Route::get('/', IndexPote::class)->name('pote.index');
    Route::get('/create', PoteCreate::class)->name('pote.create');
    Route::get('/{pote}/edit', PoteEdit::class)->name('pote.edit');
});

Route::prefix('clubes')->group(function(){
    Route::get('/', ClubesIndex::class)->name('clube.index');
    Route::get('/create', ClubesCreate::class)->name('clube.create');
    Route::get('/{clube}/edit', ClubesEdit::class)->name('clube.edit');
});

Route::prefix('partidas')->group(function(){
    Route::get('/', PartidasIndex::class)->name('partida.index');
    Route::get('/{clube}/create', PartidasCreate::class)->name('partida.create');
});



