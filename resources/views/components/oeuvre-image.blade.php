@props(['oeuvre'])
{{-- Image d'une œuvre (ou image par défaut), voir Oeuvre::imageUrl() --}}
<img src="{{ $oeuvre->image_url }}" alt="{{ $oeuvre->titre }}"
     {{ $attributes->merge(['class' => 'aspect-[3/4] w-full rounded object-cover']) }}>
