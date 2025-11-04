@extends('artisan.layouts.app')

@section('title', 'Modifier mission #'.$mission->id.' — Espace Artisan')
@section('page_title', 'Modifier la mission')

@section('content')
<div class="max-w-3xl mx-auto p-4 md:p-6">
  <div class="bg-white rounded-2xl shadow-sm ring-1 ring-gray-100 p-6">
    <form action="{{ route('artisan.missions.update', $mission) }}" method="POST">
      @csrf @method('PUT')

      <div class="grid md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm text-gray-600 mb-1">Titre *</label>
          <input type="text" name="title" value="{{ old('title', $mission->title) }}" required
                 class="w-full rounded-xl border-gray-200">
          @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Client</label>
          <select name="client_id" class="w-full rounded-xl border-gray-200">
            <option value="">—</option>
            @foreach(($clients ?? []) as $c)
              <option value="{{ $c->id }}" @selected(old('client_id',$mission->client_id)==$c->id)>{{ $c->name }}</option>
            @endforeach
          </select>
          @error('client_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Service</label>
          <select name="service_id" class="w-full rounded-xl border-gray-200">
            <option value="">—</option>
            @foreach(($services ?? []) as $s)
              <option value="{{ $s->id }}" @selected(old('service_id',$mission->service_id)==$s->id)>{{ $s->title }}</option>
            @endforeach
          </select>
          @error('service_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Priorité</label>
          <select name="priority" class="w-full rounded-xl border-gray-200">
            @foreach(['low','normal','high','urgent'] as $p)
              <option value="{{ $p }}" @selected(old('priority',$mission->priority)==$p)>{{ $p }}</option>
            @endforeach
          </select>
          @error('priority') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Statut</label>
          <select name="status" class="w-full rounded-xl border-gray-200">
            @foreach(['pending','accepted','in_progress','paused','completed','cancelled'] as $s)
              <option value="{{ $s }}" @selected(old('status',$mission->status)==$s)>{{ $s }}</option>
            @endforeach
          </select>
          @error('status') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">RDV prévu</label>
          <input type="datetime-local" name="scheduled_at"
                 value="{{ old('scheduled_at', optional($mission->scheduled_at)->format('Y-m-d\TH:i')) }}"
                 class="w-full rounded-xl border-gray-200">
          @error('scheduled_at') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Échéance</label>
          <input type="datetime-local" name="due_at"
                 value="{{ old('due_at', optional($mission->due_at)->format('Y-m-d\TH:i')) }}"
                 class="w-full rounded-xl border-gray-200">
          @error('due_at') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Début réel</label>
          <input type="datetime-local" name="starts_at"
                 value="{{ old('starts_at', optional($mission->starts_at)->format('Y-m-d\TH:i')) }}"
                 class="w-full rounded-xl border-gray-200">
          @error('starts_at') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Fin réelle</label>
          <input type="datetime-local" name="completed_at"
                 value="{{ old('completed_at', optional($mission->completed_at)->format('Y-m-d\TH:i')) }}"
                 class="w-full rounded-xl border-gray-200">
          @error('completed_at') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Ville</label>
          <input type="text" name="city" value="{{ old('city', $mission->city) }}" class="w-full rounded-xl border-gray-200">
          @error('city') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm text-gray-600 mb-1">Adresse</label>
          <input type="text" name="address" value="{{ old('address', $mission->address) }}" class="w-full rounded-xl border-gray-200">
          @error('address') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Latitude</label>
          <input type="text" name="lat" value="{{ old('lat', $mission->lat) }}" class="w-full rounded-xl border-gray-200">
          @error('lat') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Longitude</label>
          <input type="text" name="lng" value="{{ old('lng', $mission->lng) }}" class="w-full rounded-xl border-gray-200">
          @error('lng') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Devis (MAD)</label>
          <input type="number" name="price_quote" min="0" step="1"
                 value="{{ old('price_quote', $mission->price_quote) }}"
                 class="w-full rounded-xl border-gray-200">
          @error('price_quote') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Prix final (MAD)</label>
          <input type="number" name="price_final" min="0" step="1"
                 value="{{ old('price_final', $mission->price_final) }}"
                 class="w-full rounded-xl border-gray-200">
          @error('price_final') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
          <label class="block text-sm text-gray-600 mb-1">Devise</label>
          <input type="text" name="currency" value="{{ old('currency', $mission->currency) }}" class="w-full rounded-xl border-gray-200">
          @error('currency') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
          <label class="block text-sm text-gray-600 mb-1">Description</label>
          <textarea name="description" rows="5" class="w-full rounded-xl border-gray-200">{{ old('description', $mission->description) }}</textarea>
          @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>
      </div>

      <div class="mt-6 flex items-center justify-between">
        <a href="{{ route('artisan.missions.show', $mission) }}" class="px-4 py-2 rounded-full border border-gray-200 text-sm">
          Annuler
        </a>
        <div class="flex items-center gap-3">
          <button type="submit"
                  class="px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
            Enregistrer
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection