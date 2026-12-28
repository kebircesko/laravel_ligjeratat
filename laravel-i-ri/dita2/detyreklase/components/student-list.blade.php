@props(['students'])

@forelse ($students as $student)
    {{-- Dy pikat bëjnë që Blade ta lexojë vlerën si shprehje PHP. --}}
    <x-detyreklase::student-card :name="$student['name']" :points="$student['points']" />
@empty
    <p>Ende s’ka nxënës në listë.</p>
@endforelse
